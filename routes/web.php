<?php

use App\Http\Controllers\{
    BackupController,
    EquipmentController,
    LoginController,
    NotificationController,
    ScheduleController,
    UserController
};

use App\Http\Middleware\AdminOnly;
use App\Models\{Backup, Equipment, User, BackupHistory};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::redirect('/', '/dashboard');

       Route::get('/dashboard', function () {
        $mes = fn () => auth()->user()->isAdmin()
            ? Backup::query()
            : Backup::where('user_id', auth()->id());

        return view('dashboard.index', [
            'equipements' => Equipment::count(),
            'utilisateurs' => User::count(),
            'statuts' => $mes()->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'recentes' => $mes()->with('equipment')->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    // Gestion réservée à l'administrateur
    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('equipments', EquipmentController::class)
            ->except(['index', 'show']);
    });

    // Consultation des équipements
    Route::resource('equipments', EquipmentController::class)
        ->only(['index', 'show']);

    // Sauvegardes
    Route::post('/backups/{backup}/lancer', [BackupController::class, 'lancer'])
        ->name('backups.lancer');

    Route::post('/backups/{backup}/terminer', [BackupController::class, 'terminer'])
        ->name('backups.terminer');

    Route::resource('backups', BackupController::class);

    // Planifications
    Route::resource('schedules', ScheduleController::class);

    // Notifications
    Route::resource('notifications', NotificationController::class)
        ->only(['index', 'update', 'destroy']);

    // Historique : chaque utilisateur consulte ses propres opérations
    Route::get('/history', function () {
        $query = BackupHistory::with('backup', 'user');

        if (!auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        return view('history.index', [
            'lignes' => $query->latest('id')->get(),
        ]);
    })->name('history.index');

});
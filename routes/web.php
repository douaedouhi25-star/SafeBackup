<?php
use App\Http\Controllers\{BackupController, EquipmentController, LoginController, NotificationController, ScheduleController, UserController};
use App\Http\Middleware\AdminOnly;
use App\Models\{Backup, Equipment, User};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', fn () => view('dashboard.index', [
        'equipements' => Equipment::count(),
        'utilisateurs' => User::count(),
        'statuts' => Backup::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        'recentes' => Backup::with('equipment')->latest()->take(5)->get(),
    ]))->name('dashboard');

    // Les routes admin passent avant equipments/{equipment}
    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('equipments', EquipmentController::class)->except('index', 'show');
    });
    Route::resource('equipments', EquipmentController::class)->only('index', 'show');

    Route::post('/backups/{backup}/lancer', [BackupController::class, 'lancer'])->name('backups.lancer');
    Route::post('/backups/{backup}/terminer', [BackupController::class, 'terminer'])->name('backups.terminer');
    Route::resource('backups', BackupController::class);
        Route::resource('schedules', ScheduleController::class);
    Route::resource('notifications', NotificationController::class)->only('index', 'update', 'destroy');
    Route::get('/history', fn () => view('history.index', [
        'lignes' => \App\Models\BackupHistory::with('backup', 'user')->latest('id')->get(),
    ]))->name('history.index');
});

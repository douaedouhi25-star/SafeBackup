<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
\Illuminate\Support\Facades\Artisan::command('sauvegardes:planifiees', function () {
    $plans = \App\Models\Schedule::with('equipment')->where('is_active', true)->where('scheduled_at', '<=', now())->get();

    foreach ($plans as $plan) {
        $ok = $plan->equipment->status === 'active';
        $backup = \App\Models\Backup::create([
            'equipment_id' => $plan->equipment_id, 'user_id' => $plan->user_id,
            'name' => $plan->name, 'type' => 'full',
            'status' => $ok ? 'success' : 'failed',
            'started_at' => now(), 'finished_at' => now(),
        ]);
        $backup->histories()->create(['user_id' => $plan->user_id, 'action' => 'Lancement', 'details' => 'Exécution planifiée.']);
        $backup->histories()->create(['user_id' => $plan->user_id, 'action' => $ok ? 'Réussite' : 'Échec', 'details' => $ok ? 'Sauvegarde terminée.' : 'Équipement non actif.']);

        $next = $plan->scheduled_at->copy();
        do {
            match ($plan->frequency) {
                'daily' => $next->addDay(),
                'weekly' => $next->addWeek(),
                'monthly' => $next->addMonthNoOverflow(),
            };
        } while ($next->isPast());
        $plan->update(['scheduled_at' => $next]);
    }

    $this->info($plans->count().' sauvegarde(s) exécutée(s).');
});

\Illuminate\Support\Facades\Schedule::command('sauvegardes:planifiees')->everyMinute();
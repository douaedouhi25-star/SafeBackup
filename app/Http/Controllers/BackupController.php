<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Models\Equipment;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index()
    {
        $backups = Backup::with('equipment')->latest()->get();

        return view('backups.index', compact('backups'));
    }

    public function create()
    {
        $equipments = Equipment::orderBy('name')->get();

        return view('backups.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        $data = $this->valider($request);
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';

        Backup::create($data);

        return redirect()->route('backups.index')
            ->with('success', 'Sauvegarde ajoutée avec succès.');
    }

    public function show(Backup $backup)
    {
        return view('backups.show', compact('backup'));
    }

    public function edit(Backup $backup)
    {
        $equipments = Equipment::orderBy('name')->get();

        return view('backups.edit', compact('backup', 'equipments'));
    }

    public function update(Request $request, Backup $backup)
    {
        $backup->update($this->valider($request));

        return redirect()->route('backups.index')
            ->with('success', 'Sauvegarde modifiée avec succès.');
    }

    public function destroy(Backup $backup)
    {
        $backup->delete();

        return redirect()->route('backups.index')
            ->with('success', 'Sauvegarde supprimée avec succès.');
    }

    public function lancer(Backup $backup)
    {
        if ($backup->status !== 'running') {
            $backup->update([
                'status' => 'running',
                'started_at' => now(),
                'finished_at' => null,
            ]);

            $this->historiser($backup, 'Lancement', 'La sauvegarde a démarré.');
        }

        return redirect()->route('backups.show', $backup);
    }

    public function terminer(Backup $backup)
    {
        if ($backup->status === 'running') {
            $reussie = $backup->equipment->status === 'active';

            $backup->update([
                'status' => $reussie ? 'success' : 'failed',
                'finished_at' => now(),
            ]);

            $this->historiser(
                $backup,
                $reussie ? 'Réussite' : 'Échec',
                $reussie ? 'Sauvegarde terminée.' : 'Équipement non actif.'
            );
        }

        return redirect()->route('backups.show', $backup);
    }

    private function historiser(Backup $backup, string $action, string $details): void
    {
        $backup->histories()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'details' => $details,
        ]);
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:full,incremental',
            'notes' => 'nullable|string',
        ]);
    }
}
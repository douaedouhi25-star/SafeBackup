<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    private function schedulesAutorises()
    {
        return auth()->user()->isAdmin()
            ? Schedule::query()
            : Schedule::where('user_id', auth()->id());
    }

    private function autoriserSchedule(Schedule $schedule): void
    {
        abort_unless(
            auth()->user()->isAdmin() || $schedule->user_id === auth()->id(),
            403,
            'Accès interdit à cette planification.'
        );
    }

    public function index()
    {
        $schedules = $this->schedulesAutorises()
            ->with('equipment')
            ->orderBy('scheduled_at')
            ->get();

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        return $this->formulaire(new Schedule);
    }

    public function edit(Schedule $schedule)
    {
        $this->autoriserSchedule($schedule);

        return $this->formulaire($schedule);
    }

    public function show(Schedule $schedule)
    {
        $this->autoriserSchedule($schedule);

        return view('schedules.show', compact('schedule'));
    }

    public function store(Request $request)
    {
        Schedule::create(
            $this->valider($request) + ['user_id' => auth()->id()]
        );

        return redirect()->route('schedules.index')
            ->with('success', 'Planification ajoutée.');
    }

    public function update(Request $request, Schedule $schedule)
    {
        $this->autoriserSchedule($schedule);

        $schedule->update($this->valider($request));

        return redirect()->route('schedules.index')
            ->with('success', 'Planification modifiée.');
    }

    public function destroy(Schedule $schedule)
    {
        $this->autoriserSchedule($schedule);

        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Planification supprimée.');
    }

    private function formulaire(Schedule $schedule)
    {
        return view('schedules.form', [
            'schedule' => $schedule,
            'equipments' => Equipment::orderBy('name')->get(),
        ]);
    }

    private function valider(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'equipment_id' => 'required|exists:equipments,id',
            'frequency' => 'required|in:daily,weekly,monthly',
            'scheduled_at' => 'required|date',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
<?php
namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller {
    public function index() {
        return view('schedules.index', ['schedules' => Schedule::with('equipment')->orderBy('scheduled_at')->get()]);
    }
    public function create() { return $this->formulaire(new Schedule); }
    public function edit(Schedule $schedule) { return $this->formulaire($schedule); }
    public function show(Schedule $schedule) { return view('schedules.show', compact('schedule')); }

    public function store(Request $request) {
        Schedule::create($this->valider($request) + ['user_id' => auth()->id()]);
        return redirect()->route('schedules.index')->with('success', 'Planification ajoutée.');
    }
    public function update(Request $request, Schedule $schedule) {
        $schedule->update($this->valider($request));
        return redirect()->route('schedules.index')->with('success', 'Planification modifiée.');
    }
    public function destroy(Schedule $schedule) {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Planification supprimée.');
    }
    private function formulaire(Schedule $schedule) {
        return view('schedules.form', ['schedule' => $schedule, 'equipments' => Equipment::orderBy('name')->get()]);
    }
    private function valider(Request $request): array {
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
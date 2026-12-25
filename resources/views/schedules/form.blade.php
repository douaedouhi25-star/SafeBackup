@extends('layouts.app')
@section('title', 'Planification')
@section('content')
<h2 class="mb-4">{{ $schedule->exists ? 'Modifier' : 'Ajouter' }} une planification</h2>
@if($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
<form method="POST" action="{{ $schedule->exists ? route('schedules.update', $schedule) : route('schedules.store') }}" class="card p-3">
  @csrf
  @if($schedule->exists) @method('PUT') @endif
  <label class="form-label">Nom</label>
  <input name="name" class="form-control mb-3" value="{{ old('name', $schedule->name) }}" required>
  <label class="form-label">Équipement</label>
  <select name="equipment_id" class="form-select mb-3" required>
    @foreach($equipments as $e)
      <option value="{{ $e->id }}" @selected(old('equipment_id', $schedule->equipment_id) == $e->id)>{{ $e->name }}</option>
    @endforeach
  </select>
  <label class="form-label">Fréquence</label>
  <select name="frequency" class="form-select mb-3">
    @foreach(['daily' => 'Quotidienne', 'weekly' => 'Hebdomadaire', 'monthly' => 'Mensuelle'] as $v => $l)
      <option value="{{ $v }}" @selected(old('frequency', $schedule->frequency) === $v)>{{ $l }}</option>
    @endforeach
  </select>
  <label class="form-label">Date et heure</label>
  <input type="datetime-local" name="scheduled_at" class="form-control mb-3" value="{{ old('scheduled_at', $schedule->scheduled_at?->format('Y-m-d\TH:i')) }}" required>
  <label class="mb-3"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $schedule->is_active ?? true))> Active</label>
  <div><button class="btn btn-primary">Enregistrer</button> <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Annuler</a></div>
</form>
@endsection
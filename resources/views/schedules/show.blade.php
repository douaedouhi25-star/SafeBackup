@extends('layouts.app')
@section('title', 'Planification')
@section('content')
<h2 class="mb-4">{{ $schedule->name }}</h2>
<div class="card p-3">
  <p>Équipement : {{ $schedule->equipment->name }}</p>
  <p>Fréquence : {{ ['daily' => 'Quotidienne', 'weekly' => 'Hebdomadaire', 'monthly' => 'Mensuelle'][$schedule->frequency] }}</p>
  <p>Prochaine exécution : {{ $schedule->scheduled_at->format('d/m/Y H:i') }}</p>
  <p>État : {{ $schedule->is_active ? 'Active' : 'Inactive' }}</p>
  <div><a href="{{ route('schedules.index') }}" class="btn btn-secondary">Retour</a></div>
</div>
@endsection
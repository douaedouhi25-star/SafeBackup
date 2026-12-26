@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3 mb-4">
  @php
    $cartes = [
      ['Équipements', $equipements, '#2563eb'],
      ['Utilisateurs', $utilisateurs, '#7c3aed'],
    ];
    $couleurs = ['pending' => '#64748b', 'running' => '#0ea5e9', 'success' => '#16a34a', 'failed' => '#dc2626'];
    foreach (\App\Models\Backup::STATUTS as $cle => $s) $cartes[] = [$s[0], $statuts[$cle] ?? 0, $couleurs[$cle]];
  @endphp
  @foreach($cartes as [$titre, $total, $couleur])
    <div class="col-6 col-lg-4">
      <div class="card stat p-3" style="--couleur: {{ $couleur }}">
        <span class="text-secondary">{{ $titre }}</span>
        <strong class="fs-1">{{ $total }}</strong>
      </div>
    </div>
  @endforeach
</div>
<div class="card p-3 table-responsive">
  <h5>Dernières sauvegardes</h5>
  <table class="table table-hover align-middle">
    @forelse($recentes as $b)
      <tr><td><a href="{{ route('backups.show', $b) }}">{{ $b->name }}</a></td><td>{{ $b->equipment->name }}</td>
      <td><span class="badge {{ $b::STATUTS[$b->status][1] }}">{{ $b::STATUTS[$b->status][0] }}</span></td></tr>
    @empty
      <tr><td>Aucune sauvegarde.</td></tr>
    @endforelse
  </table>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3 mb-4">
  @php
    $cartes = ['Équipements' => $equipements, 'Utilisateurs' => $utilisateurs];
    foreach (\App\Models\Backup::STATUTS as $cle => $s) $cartes[$s[0]] = $statuts[$cle] ?? 0;
  @endphp
  @foreach($cartes as $titre => $total)
    <div class="col-6 col-lg-4"><div class="card p-3"><span>{{ $titre }}</span><strong class="fs-2">{{ $total }}</strong></div></div>
  @endforeach
</div>
<div class="card p-3 table-responsive">
  <h5>Dernières sauvegardes</h5>
  <table class="table">
    @forelse($recentes as $b)
      <tr><td><a href="{{ route('backups.show', $b) }}">{{ $b->name }}</a></td><td>{{ $b->equipment->name }}</td>
      <td><span class="badge {{ $b::STATUTS[$b->status][1] }}">{{ $b::STATUTS[$b->status][0] }}</span></td></tr>
    @empty
      <tr><td>Aucune sauvegarde.</td></tr>
    @endforelse
  </table>
</div>
@endsection

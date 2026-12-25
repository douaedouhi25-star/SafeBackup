@extends('layouts.app')
@section('title', 'Historique')
@section('content')
<h2 class="mb-4">Historique des opérations</h2>
<div class="card p-3 table-responsive">
  <table class="table">
    <tr><th>Date</th><th>Sauvegarde</th><th>Action</th><th>Utilisateur</th><th>Détails</th></tr>
    @forelse($lignes as $l)
      <tr><td>{{ $l->created_at->format('d/m/Y H:i') }}</td><td>{{ $l->backup->name }}</td><td>{{ $l->action }}</td><td>{{ $l->user?->name ?? '-' }}</td><td>{{ $l->details }}</td></tr>
    @empty
      <tr><td colspan="5">Aucune opération.</td></tr>
    @endforelse
  </table>
</div>
@endsection
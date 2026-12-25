@extends('layouts.app')
@section('title', 'Planifications')
@section('content')
<div class="d-flex justify-content-between mb-3"><h2>Planifications</h2><a href="{{ route('schedules.create') }}" class="btn btn-primary">Ajouter</a></div>
<input type="search" class="form-control mb-3" placeholder="Rechercher..." oninput="document.querySelectorAll('.ligne').forEach(l => l.hidden = !l.textContent.toLowerCase().includes(this.value.toLowerCase()))">
<div class="card p-3 table-responsive">
  <table class="table align-middle">
    <tr><th>Nom</th><th>Équipement</th><th>Prochaine exécution</th><th>État</th><th>Actions</th></tr>
    @forelse($schedules as $s)
      <tr class="ligne"><td>{{ $s->name }}</td><td>{{ $s->equipment->name }}</td><td>{{ $s->scheduled_at->format('d/m/Y H:i') }}</td>
      <td><span class="badge {{ $s->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span></td>
      <td class="text-nowrap">
        <a href="{{ route('schedules.show', $s) }}" class="btn btn-info btn-sm">Consulter</a>
        <a href="{{ route('schedules.edit', $s) }}" class="btn btn-warning btn-sm">Modifier</a>
        <form method="POST" action="{{ route('schedules.destroy', $s) }}" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?')">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm">Supprimer</button>
        </form>
      </td></tr>
    @empty
      <tr><td colspan="5">Aucune planification.</td></tr>
    @endforelse
  </table>
</div>
@endsection
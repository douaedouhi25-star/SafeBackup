@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('content')
<div class="d-flex justify-content-between mb-3"><h2>Utilisateurs</h2><a href="{{ route('users.create') }}" class="btn btn-primary">Ajouter</a></div>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<input type="search" class="form-control mb-3" placeholder="Rechercher..." oninput="document.querySelectorAll('.ligne').forEach(l => l.hidden = !l.textContent.toLowerCase().includes(this.value.toLowerCase()))">
<div class="card p-3 table-responsive">
  <table class="table align-middle">
    <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Actions</th></tr>
    @foreach($users as $u)
      <tr class="ligne"><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->isAdmin() ? 'Administrateur' : 'Utilisateur' }}</td>
      <td class="text-nowrap">
        <a href="{{ route('users.show', $u) }}" class="btn btn-info btn-sm">Consulter</a>
        <a href="{{ route('users.edit', $u) }}" class="btn btn-warning btn-sm">Modifier</a>
        <form method="POST" action="{{ route('users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?')">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm">Supprimer</button>
        </form>
      </td></tr>
    @endforeach
  </table>
</div>
@endsection

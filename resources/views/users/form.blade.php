@extends('layouts.app')
@section('title', 'Utilisateur')
@section('content')
<h2 class="mb-4">{{ $user->exists ? 'Modifier' : 'Ajouter' }} un utilisateur</h2>
@if($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card p-3">
  @csrf
  @if($user->exists) @method('PUT') @endif
  <label class="form-label">Nom</label><input name="name" class="form-control mb-3" value="{{ old('name', $user->name) }}" required>
  <label class="form-label">Email</label><input type="email" name="email" class="form-control mb-3" value="{{ old('email', $user->email) }}" required>
  <label class="form-label">Mot de passe (8 caractères minimum)</label><input type="password" name="password" class="form-control mb-3" @required(! $user->exists)>
  <label class="form-label">Rôle</label>
  <select name="role" class="form-select mb-3">
    <option value="user" @selected(old('role', $user->role) === 'user')>Utilisateur</option>
    <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrateur</option>
  </select>
  <div><button class="btn btn-primary">Enregistrer</button> <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a></div>
</form>
@endsection

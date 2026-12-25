@extends('layouts.app')
@section('title', 'Utilisateur')
@section('content')
<h2 class="mb-4">{{ $user->name }}</h2>
<div class="card p-3">
  <p>Email : {{ $user->email }}</p>
  <p>Rôle : {{ $user->isAdmin() ? 'Administrateur' : 'Utilisateur' }}</p>
  <div><a href="{{ route('users.index') }}" class="btn btn-secondary">Retour</a></div>
</div>
@endsection

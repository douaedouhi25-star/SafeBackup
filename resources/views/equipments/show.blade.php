@extends('layouts.app')

@section('title', 'Détails équipement')

@section('content')
<h2 class="mb-4">{{ $equipment->name }}</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <p><strong>Type :</strong> {{ $equipment->type }}</p>
        <p><strong>Adresse IP :</strong> {{ $equipment->ip_address ?? '-' }}</p>
        <p><strong>Localisation :</strong> {{ $equipment->location ?? '-' }}</p>
        <p><strong>Description :</strong> {{ $equipment->description ?? '-' }}</p>
        <p><strong>Statut :</strong> {{ ucfirst($equipment->status) }}</p>

        @if(auth()->user()->isAdmin())
<a href="{{ route('equipments.edit', $equipment) }}" class="btn btn-warning">Modifier</a>
@endif
        <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>
@endsection
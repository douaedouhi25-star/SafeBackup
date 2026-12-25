@extends('layouts.app')

@section('title', 'Modifier un équipement')

@section('content')
<h2 class="mb-4">Modifier l'équipement</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('equipments.update', $equipment) }}" method="POST">
            @csrf
            @method('PUT')
            @include('equipments._form')
            <button class="btn btn-primary">Enregistrer les modifications</button>
            <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>
@endsection
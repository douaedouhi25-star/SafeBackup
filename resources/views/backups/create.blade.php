@extends('layouts.app')

@section('title', 'Ajouter une sauvegarde')

@section('content')
<h2 class="mb-4">Ajouter une sauvegarde</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('backups.store') }}" method="POST">
            @csrf
            @include('backups._form')
            <button class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('backups.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>
@endsection
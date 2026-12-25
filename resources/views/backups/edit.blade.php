@extends('layouts.app')

@section('title', 'Modifier une sauvegarde')

@section('content')
<h2 class="mb-4">Modifier la sauvegarde</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('backups.update', $backup) }}" method="POST">
            @csrf
            @method('PUT')
            @include('backups._form')
            <button class="btn btn-primary">Enregistrer les modifications</button>
            <a href="{{ route('backups.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Détails sauvegarde')

@section('content')
<h2 class="mb-4">{{ $backup->name }}</h2>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <p><strong>Équipement :</strong> {{ $backup->equipment->name }}</p>
        <p><strong>Type :</strong> {{ \App\Models\Backup::TYPES[$backup->type] }}</p>
        <p><strong>Statut :</strong>
            <span class="badge {{ \App\Models\Backup::STATUTS[$backup->status][1] }}">
                {{ \App\Models\Backup::STATUTS[$backup->status][0] }}
            </span>
        </p>
        <p><strong>Début :</strong> {{ $backup->started_at?->format('d/m/Y H:i:s') ?? '-' }}</p>
        <p><strong>Fin :</strong> {{ $backup->finished_at?->format('d/m/Y H:i:s') ?? '-' }}</p>
        <p><strong>Notes :</strong> {{ $backup->notes ?? '-' }}</p>

        @if($backup->status === 'running')
            <div class="progress mb-3">
                <div class="progress-bar progress-bar-striped progress-bar-animated w-100">Sauvegarde en cours...</div>
            </div>
            <form id="terminer" action="{{ route('backups.terminer', $backup) }}" method="POST">
                @csrf
            </form>
        @else
            <form action="{{ route('backups.lancer', $backup) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-success">Lancer la simulation</button>
            </form>
        @endif

        <a href="{{ route('backups.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <h5>Historique</h5>
        <table class="table">
            <thead>
                <tr><th>Date</th><th>Action</th><th>Détails</th></tr>
            </thead>
            <tbody>
                @forelse($backup->histories()->latest('id')->get() as $ligne)
                    <tr>
                        <td>{{ $ligne->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $ligne->action }}</td>
                        <td>{{ $ligne->details }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Aucune opération.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const formulaire = document.getElementById('terminer');

    if (formulaire) {
        setTimeout(() => formulaire.submit(), 3000);
    }
</script>
@endpush
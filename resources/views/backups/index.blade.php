@extends('layouts.app')

@section('title', 'Sauvegardes')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
    <h2>Gestion des sauvegardes</h2>
    <a href="{{ route('backups.create') }}" class="btn btn-primary">+ Ajouter une sauvegarde</a>
</div>

<input type="search" id="recherche" class="form-control mb-3" placeholder="Rechercher...">

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Équipement</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($backups as $backup)
                <tr class="ligne">
                    <td>{{ $backup->name }}</td>
                    <td>{{ $backup->equipment->name }}</td>
                    <td>{{ \App\Models\Backup::TYPES[$backup->type] }}</td>
                    <td>
                        <span class="badge {{ \App\Models\Backup::STATUTS[$backup->status][1] }}">
                            {{ \App\Models\Backup::STATUTS[$backup->status][0] }}
                        </span>
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('backups.show', $backup) }}" class="btn btn-info btn-sm">Consulter</a>
                        <a href="{{ route('backups.edit', $backup) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('backups.destroy', $backup) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Aucune sauvegarde enregistrée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('recherche').addEventListener('input', function () {
        const texte = this.value.toLowerCase();

        document.querySelectorAll('.ligne').forEach(function (ligne) {
            ligne.hidden = !ligne.textContent.toLowerCase().includes(texte);
        });
    });
</script>
@endpush
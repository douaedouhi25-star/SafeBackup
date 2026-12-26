@extends('layouts.app')

@section('title', 'Équipements')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
    <h2>Gestion des équipements</h2>
    @if(auth()->user()->isAdmin())
<a href="{{ route('equipments.create') }}" class="btn btn-primary">+ Ajouter un équipement</a>
@endif
</div>

<input type="search" id="recherche" class="form-control mb-3" placeholder="Rechercher un équipement...">

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Adresse IP</th>
                    <th>Localisation</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipments as $equipment)
                <tr class="ligne">
                    <td>{{ $equipment->id }}</td>
                    <td>{{ $equipment->name }}</td>
                    <td>{{ $equipment->type }}</td>
                    <td>{{ $equipment->ip_address ?? '-' }}</td>
                    <td>{{ $equipment->location ?? '-' }}</td>
                    <td>
                        <span class="badge {{ ['active' => 'text-bg-success', 'inactive' => 'text-bg-secondary', 'maintenance' => 'text-bg-warning'][$equipment->status] }}">
                            {{ ucfirst($equipment->status) }}
                        </span>
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('equipments.show', $equipment) }}" class="btn btn-info btn-sm">Consulter</a>
                        @if(auth()->user()->isAdmin())
<a href="{{ route('equipments.edit', $equipment) }}" class="btn btn-warning btn-sm">Modifier</a>

                        <form action="{{ route('equipments.destroy', $equipment) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Confirmer la suppression ?')">
                                Supprimer
                            </button>
                        </form>
@endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Aucun équipement enregistré.</td>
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
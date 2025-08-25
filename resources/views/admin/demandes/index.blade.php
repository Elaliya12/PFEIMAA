@extends('layouts.admin')

@section('content')
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestion des Demandes de Stage</h1>
        @if(request()->has('filter'))
            <a href="{{ route('admin.demandes.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-lg me-1"></i> Effacer les filtres
            </a>
        @endif
    </div>

    <!-- Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Table Container -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Étudiant</th>
                            <th>Entreprise</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th>Encadrant</th>
                            <th>Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($demandes as $demande)
                            <tr>
                                <td>{{ $demande->id }}</td>
                                <td>
                                    {{ $demande->etudiant ? ($demande->etudiant->nomEt . ' ' . $demande->etudiant->prenomEt) : 'N/A' }}
                                </td>
                                <td>
                                    {{ $demande->stage ? ($demande->stage->entreprise ?? 'N/A') : 'N/A' }}
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $demande->typeProjet ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $status = $demande->stage ? str_replace('_', ' ', $demande->stage->status ?? 'N/A') : 'N/A';
                                        $statusClasses = [
                                            'en attente' => 'bg-warning text-dark',
                                            'validé' => 'bg-success',
                                            'refusé' => 'bg-danger',
                                            'N/A' => 'bg-secondary'
                                        ];
                                        $class = $statusClasses[strtolower($status)] ?? $statusClasses['N/A'];
                                    @endphp
                                    <span class="badge {{ $class }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($demande->etudiant && $demande->etudiant->encadrant)
                                        {{ $demande->etudiant->encadrant->nomEnc }} {{ $demande->etudiant->encadrant->prenomEnc }}
                                    @elseif ($demande->stage && $demande->stage->encadrant)
                                        <span class="text-primary">
                                            <i class="bi bi-person-badge me-1"></i>
                                            {{ $demande->stage->encadrant->nomEnc }} {{ $demande->stage->encadrant->prenomEnc }}
                                        </span>
                                    @else
                                        <span class="text-muted">Non attribué</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $demande->dateSoumission ?? ($demande->created_at ? $demande->created_at->format('d/m/Y') : 'N/A') }}
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.demandes.show', $demande->id) }}" 
                                           class="btn btn-sm btn-outline-primary"
                                           title="Voir détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.demandes.edit', $demande->id) }}" 
                                           class="btn btn-sm btn-outline-success"
                                           title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                        <p class="text-muted mt-2">Aucune demande de stage disponible</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted">
            Affichage de {{ $demandes->firstItem() }} à {{ $demandes->lastItem() }} sur {{ $demandes->total() }} demandes
        </div>
        <div>
            {{ $demandes->links() }}
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .pagination {
        margin: 0;
    }
    .page-item.active .page-link {
        background-color: #3b82f6;
        border-color: #3b82f6;
    }
    .page-link {
        color: #1e293b;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endpush
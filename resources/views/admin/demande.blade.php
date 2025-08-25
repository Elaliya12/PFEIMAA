@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion des demandes</h1>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Type Projet</th>
                    <th>Statut</th>
                    <th>Fichier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($demandes as $demande)
                <tr>
                    <td>{{ $demande->etudiant->nomEt ?? 'N/A' }}</td>
                    <td>{{ $demande->typeProjet }}</td>
                    <td>
                        <span class="badge 
                            @if($demande->status == 'approuve') bg-success 
                            @elseif($demande->status == 'refuse') bg-danger 
                            @else bg-warning text-dark @endif">
                            {{ $demande->status }}
                        </span>
                    </td>
                    <td>
                        @if($demande->demande_fichier)
                            <a href="{{ Storage::url($demande->demande_fichier) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                            <a href="{{ Storage::url($demande->demande_fichier) }}" 
                               download 
                               class="btn btn-sm btn-secondary">
                                <i class="fas fa-download"></i> Télécharger
                            </a>
                        @else
                            <span class="text-muted">Aucun fichier</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.demandes.edit', $demande->id) }}" 
                           class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Valider
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $demandes->links() }}
    </div>
@endsection
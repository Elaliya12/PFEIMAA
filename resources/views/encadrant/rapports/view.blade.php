@extends('layouts.encadrant')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Visualisation du Rapport</h4>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <h5>{{ $rapport->titre }}</h5>
            <p class="text-muted">
                Déposé par {{ $rapport->etudiant->prenomEt }} {{ $rapport->etudiant->nomEt }} le {{ $rapport->date_depot->format('d/m/Y') }}
            </p>
            <p><strong>Statut :</strong> {{ $rapport->statut }}</p>
            @if($rapport->commentaire_encadrant)
                <p><strong>Commentaire de l'encadrant :</strong> {{ $rapport->commentaire_encadrant }}</p>
            @endif

            <div class="mb-3">
                <a href="{{ route('encadrant.rapports.download', $rapport->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-download"></i> Télécharger
                </a>
                <a href="{{ route('encadrant.rapports') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <!-- Display comments from commentaires table -->
            @if($rapport->commentaires->isNotEmpty())
                <div class="mt-4">
                    <h6>Commentaires précédents :</h6>
                    <ul class="list-group">
                        @foreach($rapport->commentaires as $commentaire)
                            <li class="list-group-item">
                                <strong>{{ $commentaire->encadrant->nomEnc }} {{ $commentaire->encadrant->prenomEnc }}</strong> ({{ $commentaire->created_at->format('d/m/Y H:i') }})
                                <p>{{ $commentaire->contenu }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="embed-responsive" style="height: 600px;">
                <iframe src="{{ asset('storage/' . $rapport->fichier_rapport) }}" width="100%" height="100%" style="border: none;"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin') {{-- Corrigé la faute de frappe 'appp' en 'app' --}}

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Détails de la demande de stage</h1>
        <div class="flex space-x-3">
            <a href="{{ route('admin.demandes.edit', $demande->id) }}" class="btn-primary">
                <i class="fas fa-edit mr-2"></i>Modifier
            </a>
            <a href="{{ route('admin.demandes.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

    <!-- Messages d'alerte -->
    @if (session('success'))
        <div class="alert-success mb-6">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error mb-6">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle mr-2 mt-1"></i>
                <div>
                    <p class="font-bold">Erreurs dans le formulaire :</p>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Carte principale des détails -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
        <div class="p-6">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Informations générales</h2>
                <span class="status-badge status-{{ str_replace('_', '-', $demande->stage->status ?? 'inconnu') }}">
                    {{ ucfirst(str_replace('_', ' ', $demande->stage->status ?? 'N/A')) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Étudiant</h3>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $demande->etudiant->nomEt ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Entreprise</h3>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $demande->stage->entreprise ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Type de projet</h3>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $demande->typeProjet ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Période de stage</h3>
                        <p class="mt-1 text-lg font-medium text-gray-900">
                            {{ $demande->stage->date_debut ?? 'N/A' }} au {{ $demande->stage->date_fin ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Encadrant académique</h3>
                        <p class="mt-1 text-lg font-medium text-gray-900">
                            {{ $demande->etudiant->encadrant ? ($demande->etudiant->encadrant->nomEnc . ' ' . $demande->etudiant->encadrant->prenomEnc) : 'Non attribué' }}
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Date de soumission</h3>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $demande->dateSoumission ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Commentaires admin -->
            @if($demande->commentAdmin)
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="text-sm font-medium text-gray-500">Commentaires administrateur</h3>
                    <div class="mt-2 p-4 bg-gray-50 rounded-lg">
                        <p class="text-gray-700">{{ $demande->commentAdmin }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Section du fichier de demande -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
        <div class="p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Fichier de demande</h2>
            @if($demande->demande_fichier)
                <iframe src="{{ Storage::url($demande->demande_fichier) }}" 
                        style="width:100%; height:600px; border:none;"></iframe>
                <div class="mt-3 flex space-x-3">
                    <a href="{{ Storage::url($demande->demande_fichier) }}" 
                       target="_blank" 
                       class="btn btn-primary">
                       <i class="bi bi-box-arrow-up-right me-1"></i> Ouvrir dans un nouvel onglet
                    </a>
                    <a href="{{ route('admin.demandes.download', $demande->id) }}" 
                       class="btn btn-secondary">
                       <i class="bi bi-download me-1"></i> Télécharger
                    </a>
                </div>
            @else
                <div class="alert alert-warning">Aucun fichier joint à cette demande</div>
            @endif
        </div>
    </div>
</div>
@endsection
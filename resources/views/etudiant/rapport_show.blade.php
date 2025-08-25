@extends('layouts.app')

@section('content')
<div class="py-6 px-4 max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">{{ $rapport->titre }}</h2>
            <span class="px-3 py-1 text-sm font-semibold rounded-full 
                {{ $rapport->statut === 'validé' ? 'bg-green-100 text-green-800' : 
                   ($rapport->statut === 'refusé' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                {{ ucfirst($rapport->statut) }}
            </span>
        </div>
<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Titre du rapport -->
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ $rapport->titre }}</h3>

                    <!-- Informations du rapport -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Date de dépôt</p>
                            <p class="text-sm text-gray-700">{{ $rapport->date_depot->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Statut</p>
                            <p class="text-sm text-gray-700">{{ ucfirst($rapport->statut) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Encadrant</p>
                            <p class="text-sm text-gray-700">{{ $rapport->encadrant->prenomEnc }} {{ $rapport->encadrant->nomEnc }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Fichier</p>
                            <a href="{{ asset('storage/' . $rapport->fichier_rapport) }}" class="text-sm text-blue-600 hover:underline" target="_blank">Télécharger</a>
                        </div>
                    </div>

                    <!-- Commentaire de l'encadrant -->
                    <div class="border-t border-gray-200 pt-4">
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Commentaire de l'encadrant</h4>
                        <p class="text-sm text-gray-700">
                            @if ($rapport->commentaire_encadrant)
                                {{ $rapport->commentaire_encadrant }}
                            @else
                                Aucun commentaire
                            @endif
                        </p>
                        <!-- Débogage -->
                        <pre class="mt-2 text-xs text-gray-500">
Rapport ID: {{ $rapport->id }}
Commentaire: {{ print_r($rapport->commentaire_encadrant, true) }}
                        </pre>
                    </div>

                    <!-- Bouton de retour -->
                    <div class="mt-6">
                        <a href="{{ route('etudiant.rapports') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
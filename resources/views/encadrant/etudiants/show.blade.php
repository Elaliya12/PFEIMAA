@extends('layouts.encadrant')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header with back button -->
    <div class="mb-6 flex items-center">
        <a href="{{ route('encadrant.etudiants') }}" class="mr-4 text-gray-500 hover:text-gray-700">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Profil de l'Étudiant</h1>
            <p class="text-sm text-gray-500">Détails complets et informations académiques</p>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Student Profile Header -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-16 w-16 rounded-full bg-white flex items-center justify-center text-indigo-700 font-bold text-xl shadow-md">
                    {{ substr($etudiant->prenomEt, 0, 1) }}{{ substr($etudiant->nomEt, 0, 1) }}
                </div>
                <div class="ml-4">
                    <h2 class="text-xl font-bold text-white">{{ $etudiant->prenomEt }} {{ $etudiant->nomEt }}</h2>
                    <p class="text-indigo-100">{{ $etudiant->filaire }} - Niveau {{ $etudiant->niveau }}</p>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('encadrant.contacter', $etudiant->id) }}" class="bg-white text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex items-center hover:bg-indigo-50 transition-colors">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Contacter
                </a>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
            <!-- Personal Information -->
            <div class="md:col-span-1">
                <div class="bg-gray-50 rounded-lg p-5 h-full">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informations Personnelles</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Email</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $etudiant->emailEt }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Téléphone</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $etudiant->telephoneEt ?? 'Non renseigné' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Date de Naissance</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $etudiant->dateNaissance ? $etudiant->dateNaissance->format('d/m/Y') : 'Non renseignée' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Adresse</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $etudiant->adresseEt ?? 'Non renseignée' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="md:col-span-1">
                <div class="bg-gray-50 rounded-lg p-5 h-full">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informations Académiques</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Filière</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $etudiant->filaire }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Niveau</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $etudiant->niveau }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Année d'inscription</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $etudiant->anneeInscription ?? 'Non renseignée' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Statut de stage</p>
                            <p class="mt-1">
                                @if($etudiant->stage)
                                    <span class="px-2 py-1 inline-flex text-xs leading-4 font-semibold rounded-full bg-green-100 text-green-800">
                                        <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        Stage actif
                                    </span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-4 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-gray-400" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        Non attribué
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Internship & Documents -->
            <div class="md:col-span-1">
                <div class="bg-gray-50 rounded-lg p-5 h-full">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Stage & Documents</h3>
                    <div class="space-y-4">
                        @if($etudiant->stage)
                            <div>
                                <p class="text-sm font-medium text-gray-500">Entreprise de stage</p>
                                <p class="text-sm text-gray-900 mt-1">{{ $etudiant->stage->entreprise->nomEntreprise ?? 'Non renseignée' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Sujet de stage</p>
                                <p class="text-sm text-gray-900 mt-1">{{ $etudiant->stage->sujetStage ?? 'Non renseigné' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Période</p>
                                <p class="text-sm text-gray-900 mt-1">
                                    {{ $etudiant->stage->dateDebut ? $etudiant->stage->dateDebut->format('d/m/Y') : '?' }} 
                                    - 
                                    {{ $etudiant->stage->dateFin ? $etudiant->stage->dateFin->format('d/m/Y') : '?' }}
                                </p>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-medium text-gray-500">Documents déposés</p>
                            <div class="mt-2 space-y-2">
                                @forelse($etudiant->rapports as $rapport)
                                    <div class="flex items-center justify-between bg-white p-2 rounded border border-gray-200">
                                        <div class="flex items-center">
                                            <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ $rapport->titre }}</span>
                                        </div>
                                        <a href="{{ asset('storage/'.$rapport->fichier) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium" download>
                                            Télécharger
                                        </a>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500">Aucun document déposé</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline Section -->
        <div class="px-6 pb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Activité Récente</h3>
            <div class="bg-gray-50 rounded-lg p-5">
                <div class="flow-root">
                    <ul class="-mb-8">
                        <!-- Sample timeline items - you would replace with actual student activity -->
                        <li>
                            <div class="relative pb-8">
                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                            <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-sm text-gray-500">A soumis un rapport <span class="font-medium text-gray-900">Rapport intermédiaire</span></p>
                                        </div>
                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                            <time datetime="2023-01-27">27 Janv. 2023</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="relative pb-8">
                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center">
                                            <svg class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-sm text-gray-500">Stage validé par <span class="font-medium text-gray-900">M. Dupont</span></p>
                                        </div>
                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                            <time datetime="2023-01-17">17 Janv. 2023</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="relative pb-8">
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                            <svg class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-sm text-gray-500">Stage commencé chez <span class="font-medium text-gray-900">{{ $etudiant->stage->entreprise->nomEntreprise ?? 'Entreprise' }}</span></p>
                                        </div>
                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                            <time datetime="2023-01-05">5 Janv. 2023</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
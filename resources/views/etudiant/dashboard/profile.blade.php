@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="container mx-auto px-4 py-8">
        <!-- Header avec bouton de retour -->
        <div class="flex items-center mb-6">
            <a href="{{ route('etudiant.dashboard') }}" class="mr-4 p-2 rounded-full bg-white shadow-md text-indigo-600 hover:bg-indigo-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Mon Profil Étudiant</h1>
        </div>

        <!-- Carte principale -->
        <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Section photo de profil et infos basiques -->
            <div class="relative">
                <!-- Bannière -->
                <div class="h-32 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                
                <!-- Photo de profil -->
                <div class="absolute -bottom-16 left-8">
                    <div class="h-32 w-32 rounded-full border-4 border-white bg-white shadow-lg overflow-hidden">
                        @if($etudiant->hasValidPhoto())
                            <img src="{{ Storage::url($etudiant->photo) }}" alt="Photo de profil" class="h-full w-full object-cover">
                        @else
                            <div class="h-full w-full bg-gray-200 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Bouton modifier -->
                <div class="absolute top-4 right-4">
                    <a href="{{ route('etudiant.infos') }}" class="flex items-center px-4 py-2 bg-white rounded-lg text-indigo-600 font-medium hover:bg-indigo-50 transition-all shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        Modifier
                    </a>
                </div>
            </div>

            <!-- Section info header -->
            <div class="pt-20 px-8 pb-6">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">{{ $etudiant->prenomEt }} {{ $etudiant->nomEt }}</h2>
                    <div class="flex items-center mt-2">
                        <span class="inline-block px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 text-sm font-medium">
                            {{ $etudiant->filaire }}
                        </span>
                        <span class="ml-2 inline-block px-3 py-1 rounded-full bg-purple-100 text-purple-800 text-sm font-medium">
                            {{ $etudiant->niveau }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="px-8 pb-8">
                <!-- Grid d'informations -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Colonne 1 -->
                    <div class="space-y-6">
                        <!-- Carte Informations personnelles -->
                        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-indigo-50 text-indigo-600 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Informations personnelles</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between border-b border-gray-100 pb-3">
                                    <span class="text-sm font-medium text-gray-500">Nom complet</span>
                                    <span class="text-gray-800">{{ $etudiant->prenomEt }} {{ $etudiant->nomEt }}</span>
                                </div>
                                <div class="flex justify-between border-b border-gray-100 pb-3">
                                    <span class="text-sm font-medium text-gray-500">CNE</span>
                                    <span class="text-gray-800 font-mono">{{ $etudiant->cne }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Date de naissance</span>
                                    <span class="text-gray-800">{{ $etudiant->dateNaiss ?? 'Non spécifié' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Carte Contact -->
                        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-blue-50 text-blue-600 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Contact</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between border-b border-gray-100 pb-3">
                                    <span class="text-sm font-medium text-gray-500">Email</span>
                                    <span class="text-gray-800">{{ $etudiant->emailEt }}</span>
                                </div>
                                <div class="flex justify-between border-b border-gray-100 pb-3">
                                    <span class="text-sm font-medium text-gray-500">Téléphone</span>
                                    <span class="text-gray-800">{{ $etudiant->telephone ?? 'Non spécifié' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Adresse</span>
                                    <span class="text-gray-800 text-right">{{ $etudiant->adresse ?? 'Non spécifié' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne 2 -->
                    <div class="space-y-6">
                        <!-- Carte Informations académiques -->
                        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-purple-50 text-purple-600 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Informations académiques</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between border-b border-gray-100 pb-3">
                                    <span class="text-sm font-medium text-gray-500">Filière</span>
                                    <span class="text-gray-800">{{ $etudiant->filaire }}</span>
                                </div>
                                <div class="flex justify-between border-b border-gray-100 pb-3">
                                    <span class="text-sm font-medium text-gray-500">Niveau</span>
                                    <span class="text-gray-800">{{ $etudiant->niveau }}</span>
                                </div>
                                <div class="flex justify-between border-b border-gray-100 pb-3">
                                    <span class="text-sm font-medium text-gray-500">Groupe</span>
                                    <span class="text-gray-800">{{ $etudiant->groupe ?? 'Non spécifié' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Année d'inscription</span>
                                    <span class="text-gray-800">{{ $etudiant->anneeInscription ?? 'Non spécifié' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Carte Autres informations -->
                        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-green-50 text-green-600 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Autres informations</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between border-b border-gray-100 pb-3">
                                    <span class="text-sm font-medium text-gray-500">Statut</span>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Actif
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Dernière connexion</span>
                                    <span class="text-gray-800">{{ now()->subDays(2)->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Actions -->
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="#" class="flex-1 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium text-center transition-colors shadow-md">
                        Télécharger mon attestation
                    </a>
                    <a href="#" class="flex-1 px-6 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-lg font-medium text-center transition-colors shadow-md">
                        Voir mon emploi du temps
                    </a>
                    <a href="#" class="flex-1 px-6 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-lg font-medium text-center transition-colors shadow-md">
                        Mes notes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
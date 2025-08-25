@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Nouveau Header avec badge de statut -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
            <div class="mb-6 md:mb-0">
                <div class="flex items-center">
                    <h1 class="text-3xl font-bold text-gray-900 mr-3">{{ $etudiant->prenomEt }} {{ $etudiant->nomEt }}</h1>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                        {{ strtoupper($etudiant->filaire) }}
                    </span>
                </div>
                <p class="text-gray-600 mt-2">Tableau de bord de stage - Suivi académique</p>
            </div>
            
            <!-- Nouveau bloc d'information condensé -->
            <div class="bg-white p-5 rounded-xl shadow-xs border border-gray-200 w-full md:w-auto">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">CNE</p>
                        <p class="font-semibold">{{ $etudiant->cne }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Promotion</p>
                        <p class="font-semibold">{{ date('Y') }}</p>
                    </div>
                </div>
            </div>
        </div>


</script>
        <!-- Nouvelle disposition des cartes en 2-1 -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <!-- Carte Stage - Version améliorée -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                            <span class="bg-blue-100 p-2 rounded-lg mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            Détails du Stage
                        </h3>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            {{ $stage->status === 'validé' ? 'bg-green-100 text-green-800' : 
                               ($stage->status === 'refusé' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($stage->status ?? 'en attente') }}
                        </span>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="mb-4">
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Entreprise d'accueil</h4>
                        <p class="text-lg font-semibold text-gray-800">{{ $stage->entreprise ?? 'Non attribué' }}</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Période</h4>
                            <p class="font-medium text-gray-700">
                               {{ $stage && $stage->date_debut ? \Carbon\Carbon::parse($stage->date_debut)->format('d/m/Y') : '--' }}
au
{{ $stage && $stage->date_fin ? \Carbon\Carbon::parse($stage->date_fin)->format('d/m/Y') : '--' }}
                            </p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Tuteur entreprise</h4>
                            <p class="font-medium text-gray-700">{{ $stage->tuteur ?? 'Non désigné' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte Progression - Nouveau design -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                        <span class="bg-purple-100 p-2 rounded-lg mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </span>
                        Progression
                    </h3>
                </div>
                <div class="px-6 py-4">
                    <div class="space-y-4">
                        <!-- Barre de progression améliorée -->
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-medium text-gray-700">Documents rendus</span>
                                <span class="font-semibold">{{ $rapports->count() }}/3</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-purple-600 h-2.5 rounded-full" 
                                     style="width: {{ $rapports->count() ? ($rapports->count() / 3 * 100) : 0 }}%"></div>
                            </div>
                        </div>
                        
                        <!-- Nouveau indicateur de jours restants -->
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-sm font-medium text-gray-700">
                                    @if($stage && $stage->date_fin)
                                        {{ now()->diffInDays($stage->date_fin) }} jours restants
                                    @else
                                        Durée indéterminée
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nouvelle section Encadrement -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <!-- Carte Encadrant - Version améliorée -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                        <span class="bg-teal-100 p-2 rounded-lg mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </span>
                        Encadrement
                    </h3>
                </div>
                <div class="px-6 py-4">
                    @if($encadrant)
                    <div class="flex items-start mb-4">
                        <div class="bg-gray-100 p-3 rounded-lg mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ $encadrant->prenomEnc }} {{ $encadrant->nomEnc }}</h4>
                            <p class="text-sm text-gray-600">Encadrant pédagogique</p>
                        </div>
                    </div>
                    <div class="space-y-3 pl-16">
                        <div class="flex items-center text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:{{ $encadrant->emailEnc }}" class="text-blue-600 hover:underline">{{ $encadrant->emailEnc }}</a>
                        </div>
                        @if($encadrant->numEnc)
                        <div class="flex items-center text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ $encadrant->numEnc }}</span>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="text-center py-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <p class="mt-3 text-gray-500 font-medium">Aucun encadrant n'a été attribué</p>
                        <p class="text-sm text-gray-400 mt-1">Vous serez notifié lors de la désignation</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Nouvelle carte Documents -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                            <span class="bg-amber-100 p-2 rounded-lg mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                            Documents de stage
                        </h3>
                        <a href="{{ route('etudiant.rapport') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Nouveau document
                        </a>
                    </div>
                </div>
                <div class="px-6 py-4">
                    @if($rapports->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date dépôt</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                    <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($rapports as $rapport)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $rapport->titre }}</div>
                                                <div class="text-sm text-gray-500">{{ $rapport->type }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $rapport->date_depot->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $rapport->statut === 'validé' ? 'bg-green-100 text-green-800' : 
                                               ($rapport->statut === 'refusé' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($rapport->statut) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
    <a href="" class="text-blue-600 hover:text-blue-900 mr-3">Voir</a>
    <a href="{{ route('etudiant.rapport.download', $rapport->id) }}" class="text-gray-600 hover:text-gray-900">Télécharger</a>
</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun document déposé</h3>
                        <p class="mt-1 text-sm text-gray-500">Commencez par déposer votre premier rapport de stage.</p>
                        <div class="mt-6">
                            <a href="{{ route('etudiant.rapport') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Déposer un document
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Nouvelle section Timeline améliorée -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200 mb-10">
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-xl font-semibold text-gray-800">Progression du stage</h3>
            </div>
            <div class="px-6 py-4">
                <ol class="relative border-l border-gray-200">
                    <!-- Étape 1 -->
                    <li class="mb-10 ml-6">
                        <div class="absolute w-3 h-3 bg-green-500 rounded-full mt-1.5 -left-1.5 border border-white"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">Étape 1</time>
                        <h4 class="text-lg font-semibold text-gray-900">Demande de stage validée</h4>
                        <p class="mb-4 text-base font-normal text-gray-500">
                            Votre demande a été approuvée par le département.
                        </p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
{{ $etudiant->demandes->first() ? \Carbon\Carbon::parse($etudiant->demandes->first()->dateSoumission)->format('d/m/Y') : 'Date inconnue' }}                        </div>
                    </li>
                    
                    <!-- Étape 2 -->
                    <li class="mb-10 ml-6">
                        <div class="absolute w-3 h-3 {{ $encadrant ? 'bg-green-500' : 'bg-yellow-400' }} rounded-full mt-1.5 -left-1.5 border border-white"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">Étape 2</time>
                        <h4 class="text-lg font-semibold text-gray-900">Désignation de l'encadrant</h4>
                        @if($encadrant)
                        <p class="mb-4 text-base font-normal text-gray-500">
                            {{ $encadrant->prenomEnc }} {{ $encadrant->nomEnc }} a été désigné comme votre encadrant pédagogique.
                        </p>
                        @else
                        <p class="mb-4 text-base font-normal text-gray-500">
                            En attente de la désignation de votre encadrant pédagogique.
                        </p>
                        @endif
                    </li>
                    
                    <!-- Étape 3 -->
                    <li class="mb-10 ml-6">
                        <div class="absolute w-3 h-3 {{ $rapports->count() ? 'bg-green-500' : 'bg-gray-300' }} rounded-full mt-1.5 -left-1.5 border border-white"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">Étape 3</time>
                        <h4 class="text-lg font-semibold text-gray-900">Rapport intermédiaire</h4>
                        @if($rapports->count())
                        <p class="mb-4 text-base font-normal text-gray-500">
                            Votre rapport a été déposé le {{ $rapports->first()->date_depot->format('d/m/Y') }}.
                        </p>
                        @else
                        <p class="mb-4 text-base font-normal text-gray-500">
                            À faire : dépôt du rapport intermédiaire avant le [date limite].
                        </p>
                        <a href="{{ route('etudiant.rapport') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none">
                            Déposer maintenant
                        </a>
                        @endif
                    </li>
<!-- Étape 4 -->

                    <li class="mb-10 ml-6">
    <div class="absolute w-3 h-3 {{ $soutenance && $soutenance->statut === 'validé' ? 'bg-green-500' : ($soutenance ? 'bg-yellow-400' : 'bg-gray-300') }} rounded-full mt-1.5 -left-1.5 border border-white"></div>
    <time class="mb-1 text-sm font-normal leading-none text-gray-400">Étape 4</time>
    <h4 class="text-lg font-semibold text-gray-900">Soutenance finale</h4>
    
    @if($soutenance)
        <p class="mb-4 text-base font-normal text-gray-500">
            Votre soutenance a été programmée pour le {{ \Carbon\Carbon::parse($soutenance->date_soutenance)->format('d/m/Y') }}.
        </p>
        
        <div class="flex items-center mb-2">
            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                {{ $soutenance->statut === 'validé' ? 'bg-green-100 text-green-800' : 
                   ($soutenance->statut === 'refusé' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                {{ ucfirst($soutenance->statut) }}
            </span>
        </div>
        
        @if($soutenance->jury)
            <div class="bg-gray-50 p-3 rounded-lg mt-2">
                <p class="text-sm font-medium text-gray-700 mb-1">Membres du jury :</p>
                <p class="text-sm text-gray-600">{{ $soutenance->jury }}</p>
            </div>
        @endif
        
    @endif
</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
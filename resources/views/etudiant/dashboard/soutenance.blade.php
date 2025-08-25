@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header avec titre et description -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Mes Soutenances</h1>
            <p class="text-lg text-gray-600">Gérez et consultez le détail de vos soutenances</p>
        </div>

        <!-- Carte principale -->
        <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            <!-- En-tête avec indicateur du nombre de soutenances -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-white">Planning des Soutenances</h2>
                <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm font-medium text-black">
                    {{ $soutenances->count() }} {{ Str::plural('soutenance', $soutenances->count()) }}
                </span>
            </div>

            <!-- Contenu -->
            <div class="p-6">
                @if($soutenances->isEmpty())
                    <div class="text-center py-12">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Aucune soutenance programmée</h3>
                        <p class="mt-1 text-gray-500">Vous serez informé dès qu'une soutenance sera planifiée pour vous.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($soutenances as $soutenance)
                        <div class="border border-gray-200 rounded-lg p-5 hover:shadow-md transition-shadow duration-300">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <!-- Informations principales -->
                                <div class="flex items-start space-x-4 flex-1">
                                    <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-semibold text-gray-900 truncate">
                                            Soutenance {{ $loop->iteration }} - {{ $soutenance->stage->demande->typeProjet ?? 'Projet' }}
                                        </h3>
                                        <div class="mt-1 grid grid-cols-2 gap-x-4 gap-y-2 text-sm text-gray-600">
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span>{{ $soutenance->date_soutenance ? \Carbon\Carbon::parse($soutenance->date_soutenance)->isoFormat('LL') : 'Date non définie' }}</span>
                                            </div>
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>{{ $soutenance->heure ?? 'Heure non définie' }}</span>
                                            </div>
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                                <span> salle {{ $soutenance->sale ?? 'Salle non définie' }}</span>
                                            </div>
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                <span>{{ $soutenance->jury ?? 'Jury non défini' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Encadrant et statut -->
                                <div class="flex flex-col sm:flex-row md:flex-col lg:flex-row items-start md:items-end lg:items-center gap-4">
                                    <div class="bg-gray-50 px-3 py-2 rounded-lg">
                                        <p class="text-sm font-medium text-gray-500">Encadrant</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">
                                            {{ $soutenance->encadrant ? ($soutenance->encadrant->prenomEnc . ' ' . $soutenance->encadrant->nomEnc) : 'Non défini' }}
                                        </p>
                                    </div>
                                    
                                    <div class="flex flex-col items-center bg-gray-50 px-3 py-2 rounded-lg">
                                        <p class="text-sm font-medium text-gray-500">Note</p>
                                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $soutenance->note ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $soutenance->note ? 'Noté (' . $soutenance->note . ')' : 'En attente' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Détails supplémentaires -->
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <h4 class="text-sm font-medium text-gray-500">Informations complémentaires</h4>
                                        <ul class="text-sm text-gray-700 space-y-1">
                                            <li class="flex">
                                                <span class="font-medium w-32 flex-shrink-0">Type de projet:</span>
                                                <span>{{ $soutenance->stage->demande->typeProjet ?? 'Non spécifié' }}</span>
                                            </li>
                                            <li class="flex">
                                                <span class="font-medium w-32 flex-shrink-0">Entreprise:</span>
                                                <span>{{ $soutenance->stage->entreprise ?? 'Non spécifiée' }}</span>
                                            </li>
                                          
                                        </ul>
                                    </div>
                                    
                                    
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
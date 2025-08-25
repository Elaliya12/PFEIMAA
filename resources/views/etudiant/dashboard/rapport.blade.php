@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- En-tête améliorée -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div class="space-y-2">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Mes Rapports de Stage</h1>
                <p class="text-gray-600 text-sm md:text-base">Gestion et suivi de vos rapports académiques</p>
            </div>
            <a href="{{ route('etudiant.rapport.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-900 to-cyan-600 border border-transparent rounded-lg font-bold text-white hover:from-blue-500 hover:to-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-2 transition-all shadow-lg transform hover:-translate-y-0.5 hover:shadow-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Nouveau Rapport
            </a>
        </div>

        <!-- Cartes avec dégradés de bleu brillants et effets modernes -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
            <!-- Carte "Validés" -->
            <div class="relative bg-gradient-to-br from-blue-600 via-blue-500 to-cyan-400 shadow-xl rounded-xl p-5 hover:shadow-2xl transition-all transform hover:-translate-y-1 text-white overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-3 rounded-xl bg-white/20 backdrop-blur-sm text-white mr-4 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white/90">Validés</p>
                        <p class="text-2xl font-bold text-white drop-shadow-md">{{ $rapports->where('statut', 'valide')->count() }}</p>
                        <div class="mt-1 flex items-center text-xs text-white/80">
                            <span class="mr-1">+2 ce mois</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Carte "En vérification" -->
            <div class="relative bg-gradient-to-br from-blue-700 via-blue-600 to-blue-400 shadow-xl rounded-xl p-5 hover:shadow-2xl transition-all transform hover:-translate-y-1 text-white overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-3 rounded-xl bg-white/20 backdrop-blur-sm text-white mr-4 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white/90">En vérification</p>
                        <p class="text-2xl font-bold text-white drop-shadow-md">{{ $rapports->where('statut', 'en_cours_de_verification')->count() }}</p>
                        <div class="mt-1 flex items-center text-xs text-white/80">
                            <span class="mr-1">Délai moyen: 3 jours</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Carte "En attente" -->
            <div class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600 shadow-xl rounded-xl p-5 hover:shadow-2xl transition-all transform hover:-translate-y-1 text-white overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-3 rounded-xl bg-white/20 backdrop-blur-sm text-white mr-4 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white/90">En attente</p>
                        <p class="text-2xl font-bold text-white drop-shadow-md">{{ $rapports->where('statut', 'en_attente')->count() }}</p>
                        <div class="mt-1 flex items-center text-xs text-white/80">
                            <span class="mr-1">Action requise</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="bg-white shadow-md rounded-xl border border-gray-100 overflow-hidden">
            @if($rapports->isEmpty())
                <!-- État vide -->
                <div class="text-center py-12 px-4">
                    <div class="mx-auto h-24 w-24 text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-full" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-700">Aucun rapport enregistré</h3>
                    <p class="mt-1 text-sm text-gray-500 max-w-md mx-auto">Vous n'avez pas encore déposé de rapport de stage. Commencez par créer votre premier rapport.</p>
                    <div class="mt-6">
                        <a href="{{ route('etudiant.rapport.create') }}" 
                           class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-500 border border-transparent rounded-lg font-medium text-white hover:from-blue-700 hover:to-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Déposer un rapport
                        </a>
                    </div>
                </div>
            @else
                <!-- Dernier rapport mis en avant -->
                <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-5">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Dernier rapport</h3>
                            <p class="text-sm text-gray-500 mt-1">Votre dépôt le plus récent</p>
                        </div>
                        <div class="mt-3 md:mt-0">
                            <a href="{{ route('etudiant.rapport.comments', ['rapport_id' => $rapports->first()->id]) }}" 
                               class="text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors flex items-center">
                                Voir les commentaires
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    @php $lastRapport = $rapports->first(); @endphp
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                            <p class="text-xs font-medium text-gray-500">Titre</p>
                            <p class="text-sm font-semibold text-gray-900 truncate mt-1">{{ $lastRapport->titre }}</p>
                        </div>
                        <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                            <p class="text-xs font-medium text-gray-500">Statut</p>
                            <div class="mt-1">
                                <span class="text-xs font-semibold px-2 py-1 rounded-full 
                                    {{ $lastRapport->statut === 'valide' ? 'bg-green-100 text-green-800' : 
                                       ($lastRapport->statut === 'en_cours_de_verification' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ $lastRapport->statut === 'en_cours_de_verification' ? 'En vérification' : ucfirst($lastRapport->statut) }}
                                </span>
                            </div>
                        </div>
                        <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                            <p class="text-xs font-medium text-gray-500">Date de dépôt</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">
                                @if($lastRapport->date_depot)
                                    {{ \Carbon\Carbon::parse($lastRapport->date_depot)->format('d/m/Y') }}
                                @else
                                    Non spécifiée
                                @endif
                            </p>
                        </div>
                        <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                            <p class="text-xs font-medium text-gray-500">Encadrant</p>
                            <p class="text-sm font-semibold text-gray-900 truncate mt-1">
                                {{ $lastRapport->encadrant ? ($lastRapport->encadrant->prenomEnc . ' ' . $lastRapport->encadrant->nomEnc) : 'Non attribué' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Liste des rapports -->
                <div class="px-6 py-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-3">
                        <h3 class="text-lg font-semibold text-gray-800">Historique des rapports</h3>
                        <div class="relative">
                            <input type="text" placeholder="Rechercher un rapport..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-blue-600 to-blue-500">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Titre</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Encadrant</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Statut</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($rapports as $rapport)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 truncate max-w-xs">{{ $rapport->titre }}</div>
                                                <div class="text-xs text-gray-500">Version {{ $rapport->version ?? '1.0' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $rapport->encadrant ? ($rapport->encadrant->prenomEnc . ' ' . $rapport->encadrant->nomEnc) : 'Non attribué' }}</div>
                                        <div class="text-xs text-gray-500">{{ $rapport->encadrant ? $rapport->encadrant->email : '' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            @if($rapport->date_depot)
                                                {{ \Carbon\Carbon::parse($rapport->date_depot)->format('d/m/Y') }}
                                            @else
                                                Non spécifiée
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            @if($rapport->date_depot)
                                                {{ \Carbon\Carbon::parse($rapport->date_depot)->diffForHumans() }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded-full 
                                            {{ $rapport->statut === 'valide' ? 'bg-green-100 text-green-800' : 
                                               ($rapport->statut === 'en_cours_de_verification' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ $rapport->statut === 'en_cours_de_verification' ? 'En vérification' : ucfirst($rapport->statut) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <a href="" class="text-indigo-600 hover:text-indigo-900" title="Voir détails">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('etudiant.rapport.comments', ['rapport_id' => $rapport->id]) }}" class="text-indigo-600 hover:text-indigo-900" title="Voir commentaires">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                </svg>
                                            </a>
                                            @if($rapport->statut === 'en_attente')
                                            <a href="{{ route('etudiant.rapport.edit', $rapport->id) }}" class="text-indigo-600 hover:text-indigo-900" title="Modifier">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="bg-white px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between">
                        <div class="text-sm text-gray-500 mb-2 sm:mb-0">
                            Affichage de <span class="font-medium">{{ $rapports->firstItem() }}</span> à <span class="font-medium">{{ $rapports->lastItem() }}</span> sur <span class="font-medium">{{ $rapports->total() }}</span> rapports
                        </div>
                        <div class="flex space-x-1">
                            {{ $rapports->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
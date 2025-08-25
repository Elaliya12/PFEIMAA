@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div class="mb-4 md:mb-0">
                <h1 class="text-2xl font-bold text-gray-900">Gestion des Demandes de Stage</h1>
                <p class="text-gray-600 mt-2">Suivi et gestion de vos demandes de stage académique</p>
            </div>
            
            <div class="flex space-x-3">
                <a href="{{ route('etudiant.demande.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 border border-transparent rounded-lg shadow-sm text-white font-medium hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Nouvelle Demande
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Requests Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-blue-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total des Demandes</h3>
                        <p class="text-2xl font-semibold text-gray-900">{{ $demandes->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Approved Requests Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-green-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Approuvées</h3>
                        <p class="text-2xl font-semibold text-gray-900">{{ $demandes->where('stage.status', 'approuve')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Pending Requests Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-yellow-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">En Attente</h3>
                        <p class="text-2xl font-semibold text-gray-900">{{ $demandes->where('stage.status', 'en_attente')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @if($demandes->isEmpty())
                <!-- Empty State -->
                <div class="text-center py-16 px-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-5 text-xl font-medium text-gray-700">Aucune demande trouvée</h3>
                    <p class="mt-2 text-gray-500">Commencez par soumettre votre première demande de stage.</p>
                    <div class="mt-6">
                        <a href="{{ route('etudiant.demande.create') }}" 
                           class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 border border-transparent rounded-lg shadow-sm text-white font-medium hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-150">
                            Créer une demande
                        </a>
                    </div>
                </div>
            @else
                <!-- Table Section -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entreprise</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Période</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Soumission</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($demandes as $demande)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $demande->typeProjet }}</div>
                                                <div class="text-sm text-gray-500">{{ $demande->stage->type ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $demande->stage->entreprise ?? 'Non spécifié' }}</div>
                                        <div class="text-sm text-gray-500">{{ $demande->stage->ville ?? '' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($demande->stage->date_debut)->format('d/m/Y') }} - 
                                            {{ \Carbon\Carbon::parse($demande->stage->date_fin)->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $demande->stage->status == 'approuve' ? 'bg-green-100 text-green-800' : 
                                               ($demande->stage->status == 'refuse' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $demande->stage->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($demande->dateSoumission)->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-3">
                                            <a href="" 
                                               class="text-blue-600 hover:text-blue-900" 
                                               title="Voir les détails">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            @if($demande->stage->status == 'refuse' || $demande->stage->status == 'en_attente')
                                           
                                            @endif
                                            <a href="#" 
                                               class="text-gray-400 hover:text-gray-600" 
                                               title="Télécharger PDF">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        Affichage de <span class="font-medium">{{ $demandes->firstItem() }}</span> à <span class="font-medium">{{ $demandes->lastItem() }}</span> sur <span class="font-medium">{{ $demandes->total() }}</span> demandes
                    </div>
                    <div class="flex space-x-2">
                        {{ $demandes->links() }}
                    </div>
                </div>

                <!-- Admin Comments Section -->
                <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-lg font-medium text-gray-900">Commentaires Administrateurs</h3>
                    </div>
                    <div class="px-6 py-5">
                        <div class="space-y-4">
                            @foreach($demandes->whereNotNull('commentAdmin') as $demande)
                            <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ $demande->typeProjet }} - {{ $demande->stage->entreprise ?? 'Non spécifié' }}
                                        </p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Soumis le {{ $demande->dateSoumission->format('d/m/Y') }}
                                        </p>
                                        <div class="mt-2 bg-blue-50 p-3 rounded-lg">
                                            <p class="text-sm text-gray-700">{{ $demande->commentAdmin }}</p>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex-shrink-0">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $demande->stage->status == 'approuve' ? 'bg-green-100 text-green-800' : 
                                               ($demande->stage->status == 'refuse' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $demande->stage->status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            
                            @if($demandes->whereNotNull('commentAdmin')->isEmpty())
                            <div class="text-center py-8">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                                <h3 class="mt-3 text-sm font-medium text-gray-700">Aucun commentaire administrateur</h3>
                                <p class="mt-1 text-sm text-gray-500">Les commentaires apparaîtront ici lorsque l'administrateur en ajoutera.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Latest Request Card -->
        @if($demandes->isNotEmpty())
        @php $latest = $demandes->sortByDesc('created_at')->first(); @endphp
        <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-medium text-gray-900">Dernière demande soumise</h3>
            </div>
            <div class="px-6 py-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Type de projet</h4>
                            <p class="text-base font-medium text-gray-900">{{ $latest->typeProjet }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Entreprise</h4>
                            <p class="text-base font-medium text-gray-900">{{ $latest->stage->entreprise ?? 'Non spécifié' }}</p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Période de stage</h4>
                            <p class="text-base font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($latest->stage->date_debut)->format('d/m/Y') }} - 
                                {{ \Carbon\Carbon::parse($latest->stage->date_fin)->format('d/m/Y') }}
                            </p>
                        </div>
                    </div>
                    
                    <div>
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Statut</h4>
                            <p class="text-base font-medium 
                                @if($latest->stage->status == 'approuve') text-green-600
                                @elseif($latest->stage->status == 'refuse') text-red-600
                                @else text-yellow-600 @endif">
                                @if($latest->stage->status == 'approuve') Approuvée
                                @elseif($latest->stage->status == 'refuse') Refusée
                                @else En attente
                                @endif
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Date soumission</h4>
                            <p class="text-base font-medium text-gray-900">
                                {{ $latest->dateSoumission->format('d/m/Y') }}
                            </p>
                        </div>
                        
                        @if($latest->commentAdmin)
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Commentaire de l'administrateur</h4>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-sm text-gray-700">{{ $latest->commentAdmin }}</p>
                                <div class="text-xs text-gray-500 mt-1 text-right">
                                    {{ $latest->updated_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 text-right">
                <a href="" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Voir les détails
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
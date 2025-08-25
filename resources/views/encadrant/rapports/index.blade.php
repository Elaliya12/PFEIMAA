@extends('layouts.encadrant')

@section('content')
<div class="min-h-screen bg-gray-50 p-4 sm:p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header Card -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl shadow-lg overflow-hidden mb-6">
            <div class="px-6 py-4 flex flex-col sm:flex-row justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-white">Gestion des Rapports</h1>
                    <p class="mt-1 text-blue-100">Suivi et validation des rapports de stage</p>
                </div>
                <div class="mt-4 sm:mt-0 flex items-center space-x-3">
                    <span class="px-3 py-1 bg-blue-500 bg-opacity-30 rounded-full text-white text-sm font-medium">
                        {{ $rapports->total() }} {{ $rapports->total() > 1 ? 'rapports' : 'rapport' }}
                    </span>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-1 px-3 py-1.5 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg text-white text-sm transition-all duration-200">
                            <span>Filtrer</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                            <a href="?statut=en_attente" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">En attente</a>
                            <a href="?statut=valide" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Validés</a>
                            <a href="?statut=en_cours_de_verification" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">En cours de vérification</a>
                            <div class="border-t border-gray-200 my-1"></div>
                            <a href="{{ route('encadrant.rapports') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Tous les rapports</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
                <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg p-1.5 hover:bg-green-100 inline-flex items-center justify-center h-8 w-8">
                    <span class="sr-only">Fermer</span>
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
                <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg p-1.5 hover:bg-red-100 inline-flex items-center justify-center h-8 w-8">
                    <span class="sr-only">Fermer</span>
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>
        @endif

        <!-- Content -->
        @if($rapports->isEmpty())
        <div class="bg-white rounded-xl shadow-md overflow-hidden p-8 text-center">
            <div class="flex flex-col items-center justify-center">
                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Aucun rapport à afficher</h3>
                <p class="mt-1 text-sm text-gray-500">Aucun rapport n'a été déposé par vos étudiants pour le moment.</p>
            </div>
        </div>
        @else
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date dépôt</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($rapports as $rapport)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <!-- Student Column -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <span class="text-indigo-600 font-medium">
                                            {{ substr($rapport->etudiant->prenomEt, 0, 1) }}{{ substr($rapport->etudiant->nomEt, 0, 1) }}
                                        </span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $rapport->etudiant->prenomEt }} {{ $rapport->etudiant->nomEt }}</div>
                                        <div class="text-sm text-gray-500">{{ $rapport->etudiant->filaire }}</div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Title Column -->
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 font-medium">{{ Str::limit($rapport->titre, 40) }}</div>
                            </td>
                            
                            <!-- Date Column -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $rapport->date_depot->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $rapport->date_depot->diffForHumans() }}</div>
                            </td>
                            
                            <!-- Status Column -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'valide' => 'bg-green-100 text-green-800',
                                        'en_cours_de_verification' => 'bg-blue-100 text-blue-800',
                                        'en_attente' => 'bg-yellow-100 text-yellow-800'
                                    ];
                                    $statusLabels = [
                                        'valide' => 'Validé',
                                        'en_cours_de_verification' => 'En cours de vérification',
                                        'en_attente' => 'En attente'
                                    ];
                                    $class = $statusClasses[$rapport->statut] ?? 'bg-gray-100 text-gray-800';
                                    $label = $statusLabels[$rapport->statut] ?? 'Inconnu';
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $class }}">
                                    {{ $label }}
                                </span>
                            </td>
                            
                            <!-- Actions Column -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-2">
                                    <!-- Download Button -->
                                    <a href="{{ route('encadrant.rapports.download', $rapport->id) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 p-1.5 rounded-full hover:bg-indigo-50"
                                       title="Télécharger">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                    </a>
                                    
                                    <!-- View Button -->
                                    <a href="{{ route('encadrant.rapports.view', $rapport->id) }}" 
                                       class="text-blue-600 hover:text-blue-900 p-1.5 rounded-full hover:bg-blue-50"
                                       title="Visualiser">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    
                                    <!-- View Comments Button -->
                                    <a href="{{ route('encadrant.rapport.comments', ['rapport_id' => $rapport->id]) }}" 
                                       class="text-teal-600 hover:text-teal-900 p-1.5 rounded-full hover:bg-teal-50"
                                       title="Voir les commentaires">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 4V7a2 2 0 012-2z"></path>
                                        </svg>
                                    </a>
                                    
                                    <!-- Comment Button -->
                                    <button class="text-purple-600 hover:text-purple-900 p-1.5 rounded-full hover:bg-purple-50"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#commentModal{{ $rapport->id }}"
                                            title="Commenter">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                        </svg>
                                    </button>
                                    
                                    @if($rapport->statut == 'en_attente')
                                    <!-- Validate Button -->
                                    <form action="{{ route('encadrant.rapports.valider', $rapport->id) }}" method="POST">
                                        @csrf
                                        @method('POST')
                                        <input type="hidden" name="statut" value="valide">
                                        <button type="submit" 
                                                class="text-green-600 hover:text-green-900 p-1.5 rounded-full hover:bg-green-50"
                                                title="Valider">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    
                                    <!-- Verification Button -->
                                    <form action="{{ route('encadrant.rapports.valider', $rapport->id) }}" method="POST">
                                        @csrf
                                        @method('POST')
                                        <input type="hidden" name="statut" value="en_cours_de_verification">
                                        <button type="submit" 
                                                class="text-blue-600 hover:text-blue-900 p-1.5 rounded-full hover:bg-blue-50"
                                                title="En cours de vérification">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- Comment Modal -->
                        <div class="modal fade" id="commentModal{{ $rapport->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-gradient-to-r from-purple-600 to-indigo-600 text-white">
                                        <h5 class="modal-title">Ajouter un commentaire</h5>
                                        <button type="button" class="text-white" data-bs-dismiss="modal" aria-label="Close">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <form action="{{ route('encadrant.rapport.storeComment') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="rapport_id" value="{{ $rapport->id }}">
                                        <div class="modal-body">
                                            <div class="mb-4">
                                                <label class="block text-gray-700 text-sm font-medium mb-2">Commentaire</label>
                                                <textarea name="comment" rows="5" class="form-textarea block w-full rounded-md border-gray-300 shadow-sm" placeholder="Votre commentaire..." required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                Enregistrer
                                            </button>
                                            <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" data-bs-dismiss="modal">
                                                Annuler
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $rapports->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
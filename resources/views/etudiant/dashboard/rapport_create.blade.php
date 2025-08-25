@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-6xl">
        <!-- En-tête avec logo et titre -->
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full flex items-center justify-center shadow-lg">
                <svg class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h2 class="mt-6 text-3xl font-extrabold text-gray-800">
                Déposer un nouveau rapport
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Remplissez les champs ci-dessous pour soumettre votre rapport de stage
            </p>
        </div>

        <!-- Carte du formulaire avec disposition horizontale -->
        <div class="bg-white shadow-xl rounded-lg overflow-hidden border border-blue-100">
            <form action="{{ route('etudiant.rapport.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Colonne de gauche -->
                    <div class="space-y-6">
                        <!-- Titre du rapport -->
                        <div>
                            <label for="titre" class="block text-sm font-medium text-gray-700 mb-2">
                                Titre du rapport
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-purple-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                    </svg>
                                </div>
                                <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required
                                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150 ease-in-out sm:text-sm"
                                    placeholder="Titre explicite de votre rapport">
                            </div>
                            @error('titre')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date de dépôt -->
                        <div>
                            <label for="date_depot" class="block text-sm font-medium text-gray-700 mb-2">
                                Date de dépôt
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="date" name="date_depot" id="date_depot" value="{{ old('date_depot', now()->format('Y-m-d')) }}" required
                                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out sm:text-sm">
                            </div>
                            @error('date_depot')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Commentaire encadrant -->
                        <div>
                            <label for="commentaire_Encadrant" class="block text-sm font-medium text-gray-700 mb-2">
                                Notes complémentaires
                            </label>
                            <textarea name="commentaire_Encadrant" id="commentaire_Encadrant" rows="6"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm"
                                placeholder="Ajoutez des informations complémentaires pour votre encadrant...">{{ old('commentaire_Encadrant') }}</textarea>
                        </div>
                    </div>

                    <!-- Colonne de droite - Zone de dépôt de fichier -->
                    <div class="flex flex-col">
                        <label for="fichier_rapport" class="block text-sm font-medium text-gray-700 mb-2">
                            Fichier du rapport (PDF)
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="flex-1 flex flex-col items-center justify-center p-6 border-2 border-dashed border-blue-200 rounded-lg h-full bg-blue-50 hover:bg-blue-100 transition-colors duration-200">
                            <div class="text-center space-y-4">
                                <div class="mx-auto h-16 w-16 bg-gradient-to-r from-indigo-500 to-blue-600 rounded-full flex items-center justify-center shadow-md">
                                    <svg class="h-10 w-10 text-white" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="flex flex-col items-center text-sm text-gray-600">
                                    <label for="fichier_rapport" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                        <span>Téléverser un fichier</span>
                                        <input id="fichier_rapport" name="fichier_rapport" type="file" class="sr-only" accept=".pdf,.doc,.docx" required>
                                    </label>
                                    <p class="mt-1">ou glisser-déposer</p>
                                </div>
                                <p class="text-xs text-gray-500">
                                    Formats acceptés: PDF, DOC, DOCX (max 10MB)
                                </p>
                                <div class="mt-4 bg-white p-4 rounded-lg border border-blue-100">
                                    <h4 class="text-sm font-medium text-gray-700 mb-2">Conseils pour votre rapport:</h4>
                                    <ul class="text-xs text-gray-600 space-y-1">
                                        <li class="flex items-start">
                                            <span class="text-indigo-500 mr-1">•</span> Vérifiez l'orthographe et la grammaire
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-indigo-500 mr-1">•</span> Numérotez les pages
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-indigo-500 mr-1">•</span> Ajoutez une table des matières
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-indigo-500 mr-1">•</span> Signez les pages nécessaires
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @error('fichier_rapport')
                            <p class="mt-2 text-sm text-red-600 text-center">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Actions du formulaire -->
                <div class="mt-8 pt-5 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('etudiant.rapport') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        Soumettre le rapport
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
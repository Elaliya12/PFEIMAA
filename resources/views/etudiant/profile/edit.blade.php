@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">
    <div class="container mx-auto px-4 py-12">
        <!-- Header avec bouton de retour -->
        <div class="flex items-center mb-8">
            <a href="" class="mr-4 text-gray-600 hover:text-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Modifier mon profil</h1>
        </div>

        <!-- Notifications -->
        @if (session('success'))
        <div class="mb-8 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Carte principale -->
        <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Formulaire -->
            <form method="POST" action="{{ route('etudiant.infos.update') }}">
                @csrf
                @method('PUT')

                <!-- Section Photo (affichage seulement) -->
                <div class="bg-gray-50 px-8 py-6 border-b border-gray-200">
                    <div class="flex flex-col md:flex-row items-center">
                        <div class="mb-4 md:mb-0 md:mr-8">
                            @if($etudiant->photo)
                            <div class="h-32 w-32 rounded-full border-4 border-white shadow-lg overflow-hidden">
                                <img src="{{ asset($etudiant->photo) }}" alt="Photo de profil" class="h-full w-full object-cover">
                            </div>
                            @else
                            <div class="h-32 w-32 rounded-full border-4 border-white shadow-lg bg-gray-200 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            @endif
                        </div>
                        <div class="flex-1 w-full">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Photo de profil</label>
                            <p class="text-sm text-gray-500">La modification de la photo de profil n'est pas autorisée. Contactez l'administration pour toute modification.</p>
                        </div>
                    </div>
                </div>

                <!-- Contenu principal -->
                <div class="px-8 py-6">
                    <div class="space-y-6">
                        <!-- Section Informations personnelles -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informations personnelles</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Prénom -->
                                <div>
                                    <label for="prenomEt" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                                    <input type="text" name="prenomEt" id="prenomEt" value="{{ old('prenomEt', $etudiant->prenomEt) }}" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 ease-in-out">
                                    @error('prenomEt')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Nom -->
                                <div>
                                    <label for="nomEt" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                                    <input type="text" name="nomEt" id="nomEt" value="{{ old('nomEt', $etudiant->nomEt) }}" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 ease-in-out">
                                    @error('nomEt')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- CNE -->
                                <div>
                                    <label for="cne" class="block text-sm font-medium text-gray-700 mb-1">CNE</label>
                                    <input type="text" name="cne" id="cne" value="{{ old('cne', $etudiant->cne) }}" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 ease-in-out" readonly>
                                    @error('cne')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="emailEt" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" name="emailEt" id="emailEt" value="{{ old('emailEt', $etudiant->emailEt) }}" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 ease-in-out">
                                    @error('emailEt')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section Informations académiques -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informations académiques</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Filière -->
                                <div>
                                    <label for="filaire" class="block text-sm font-medium text-gray-700 mb-1">Filière</label>
                                    <select name="filaire" id="filaire" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 ease-in-out">
                                        <option value="informatique" {{ old('filaire', $etudiant->filaire) == 'informatique' ? 'selected' : '' }}>Informatique</option>
                                        <option value="gestion" {{ old('filaire', $etudiant->filaire) == 'gestion' ? 'selected' : '' }}>Gestion</option>
                                        <option value="marketing" {{ old('filaire', $etudiant->filaire) == 'marketing' ? 'selected' : '' }}>Marketing</option>
                                        <option value="comptabilite" {{ old('filaire', $etudiant->filaire) == 'comptabilite' ? 'selected' : '' }}>Comptabilité</option>
                                    </select>
                                    @error('filaire')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Niveau -->
                                <div>
                                    <label for="niveau" class="block text-sm font-medium text-gray-700 mb-1">Niveau</label>
                                    <select name="niveau" id="niveau" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 ease-in-out">
                                        <option value="deus" {{ old('niveau', $etudiant->niveau) == 'deus' ? 'selected' : '' }}>DEUS</option>
                                        <option value="licence" {{ old('niveau', $etudiant->niveau) == 'licence' ? 'selected' : '' }}>Licence</option>
                                        <option value="master" {{ old('niveau', $etudiant->niveau) == 'master' ? 'selected' : '' }}>Master</option>
                                        <option value="doctorat" {{ old('niveau', $etudiant->niveau) == 'doctorat' ? 'selected' : '' }}>Doctorat</option>
                                    </select>
                                    @error('niveau')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end space-x-4">
                        <a href="" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Annuler
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Enregistrer les modifications
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
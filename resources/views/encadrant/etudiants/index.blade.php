@extends('layouts.encadrant')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-800 px-6 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white">Liste des Étudiants Encadrés</h2>
                <p class="text-primary-100 mt-1">Gérez vos étudiants et leurs travaux</p>
            </div>
            <span class="bg-white text-primary-700 px-3 py-1 rounded-full text-sm font-semibold">
                {{ $etudiants->total() }} étudiant(s)
            </span>
        </div>
        
        <!-- Content -->
        <div class="p-6">
            @if($etudiants->isEmpty())
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                Aucun étudiant n'est actuellement encadré.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Étudiant
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Filière
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Stage
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Rapports
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($etudiants as $etudiant)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-medium">
                                            {{ substr($etudiant->prenomEt, 0, 1) }}{{ substr($etudiant->nomEt, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $etudiant->prenomEt }} {{ $etudiant->nomEt }}</div>
                                            <div class="text-sm text-gray-500">{{ $etudiant->emailEt }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $etudiant->filaire }}</div>
                                    <div class="text-sm text-gray-500">Niveau {{ $etudiant->niveau }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($etudiant->stage)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Stage actif
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            <i class="fas fa-times-circle mr-1"></i> Non attribué
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-4 w-4 rounded-full bg-primary-500 mr-2"></div>
                                        <span class="text-sm font-medium text-gray-900">{{ $etudiant->rapports->count() }}</span>
                                        <span class="ml-1 text-sm text-gray-500">rapports</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                
                                   <a href="{{ route('encadrant.contacter', $etudiant->id) }}" class="text-blue-600 hover:text-blue-900">
    <i class="fas fa-envelope mr-1"></i> Contacter
</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="mt-6 flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        Affichage de <span class="font-medium">{{ $etudiants->firstItem() }}</span> à <span class="font-medium">{{ $etudiants->lastItem() }}</span> sur <span class="font-medium">{{ $etudiants->total() }}</span> étudiants
                    </div>
                 
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
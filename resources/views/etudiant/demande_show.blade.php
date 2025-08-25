@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 bg-white flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">
                    Détails de la demande
                </h3>
                <span class="px-3 py-1 text-sm font-medium rounded-full 
                    {{ $demande->stage->status == 'approuve' ? 'bg-green-100 text-green-800' : 
                       ($demande->stage->status == 'refuse' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                    {{ ucfirst(str_replace('_', ' ', $demande->stage->status)) }}
                </span>
            </div>
            
            <div class="px-6 py-4 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Type de projet</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $demande->typeProjet }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Entreprise</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $demande->stage->entreprise }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Date de début</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $demande->stage->date_debut->format('d/m/Y') }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Date de fin</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $demande->stage->date_fin->format('d/m/Y') }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Date de soumission</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $demande->dateSoumission->format('d/m/Y') }}</p>
                    </div>
                    
                    @if($demande->administrateur)
                    <div>
                        <p class="text-sm text-gray-500">Traité par</p>
                        <p class="mt-1 text-sm text-gray-900">
                            {{ $demande->administrateur->nom }} {{ $demande->administrateur->prenom }}
                        </p>
                    </div>
                    @endif
                </div>
                
                @if($demande->commentAdmin)
                <div class="pt-4 border-t border-gray-200">
                    <p class="text-sm text-gray-500">Commentaires de l'administration</p>
                    <p class="mt-1 text-sm text-gray-700 whitespace-pre-line">{{ $demande->commentAdmin }}</p>
                </div>
                @endif
            </div>
            
            <div class="px-6 py-4 bg-gray-50 text-right">
                <a href="{{ route('etudiant.demande') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
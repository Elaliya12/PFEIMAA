@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Commentaires sur le rapport #{{ $rapport->id }}</h2>
        <div class="text-sm text-gray-500">
            {{ $comments->count() }} commentaire(s) reçu(s)
        </div>
    </div>

    @forelse($comments as $comment)
    <div class="mb-8 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <!-- En-tête -->
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div class="flex items-center">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $rapport->titre }}</h3>
                    <span class="ml-3 px-2.5 py-0.5 text-xs font-medium rounded-full {{ $rapport->statut === 'valide' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($rapport->statut) }}
                    </span>
                </div>
                <div class="flex items-center text-sm text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 0 00-2 2v12a2 0 002 2z" />
                    </svg>
                    {{ $comment->created_at->format('d/m/Y à H:i') }}
                </div>
            </div>
        </div>

        <!-- Corps -->
        <div class="p-6">
            <div class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                </svg>
                <div class="flex-1">
                    <p class="text-gray-700 whitespace-pre-line">{{ $comment->content }}</p>
                    @if($comment->encadrant)
                    <div class="mt-4 flex items-center text-sm text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="font-medium">Commentaire de {{ $comment->encadrant->prenomEnc }} {{ $comment->encadrant->nomEnc }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
            <div class="text-sm text-gray-500">
                Rapport #{{ $rapport->id }}
            </div>
            <div class="flex space-x-3">
               
               
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-16 bg-white rounded-lg shadow-sm border border-gray-200">
        <svg class="h-20 w-20 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <h3 class="mt-6 text-xl font-medium text-gray-700">Aucun commentaire disponible</h3>
        <p class="mt-2 text-gray-500 mb-6">Vous n'avez reçu aucun commentaire sur ce rapport pour le moment.</p>
        <a href="{{ route('etudiant.rapport.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Créer un nouveau rapport
        </a>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($comments->hasPages())
    <div class="mt-8">
        {{ $comments->links() }}
    </div>
    @endif
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Notifications -->
        <div class="mb-12">
            <!-- ... (votre code existant pour les notifications) ... -->
        </div>

        <!-- Nouvelle Section Commentaires -->
        <!-- Section Commentaires -->
<div class="mt-8 bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4 text-gray-800">Commentaires sur mes rapports</h2>
    
    @forelse($rapports as $rapport)
        <div class="mb-6 last:mb-0 p-4 border border-gray-100 rounded-lg">
            <div class="flex justify-between items-start mb-2">
                <h3 class="font-medium text-gray-900">
                    {{ $rapport->titre }}
                    <span class="ml-2 text-sm font-normal {{ $rapport->statut === 'valide' ? 'text-green-600' : 'text-red-600' }}">
                        ({{ ucfirst($rapport->statut) }})
                    </span>
                </h3>
                <span class="text-xs text-gray-500">
                    {{ $rapport->commented_at?->format('d/m/Y H:i') ?? 'Date inconnue' }}
                </span>
            </div>
            
            <div class="bg-blue-50 p-4 rounded">
                <div class="flex items-start">
                    <div class="flex-1">
                        <p class="text-gray-800 whitespace-pre-line">{{ $rapport->commentaire_encadrant }}</p>
                    </div>
                </div>
                @if($rapport->encadrant)
                    <p class="text-xs text-gray-500 mt-2">
                        - Par {{ $rapport->encadrant->prenomEnc }} {{ $rapport->encadrant->nomEnc }}
                    </p>
                @endif
            </div>
        </div>
    @empty
        <div class="text-center py-8">
            <svg class="h-12 w-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-700">Aucun commentaire</h3>
            <p class="mt-1 text-sm text-gray-500">Vous n'avez reçu aucun commentaire sur vos rapports.</p>
        </div>
    @endforelse
</div>
    </div>
</div>
@endsection
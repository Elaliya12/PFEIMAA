@extends('layouts.encadrant')

@section('content')
<div class="min-h-screen bg-gray-50 p-4 sm:p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-700 rounded-xl shadow-lg overflow-hidden mb-6">
            <div class="px-6 py-4">
                <h1 class="text-2xl font-bold text-white">Commentaires pour le rapport #{{ $rapportId }}</h1>
                <p class="mt-1 text-purple-100">Ajoutez ou consultez les commentaires</p>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg">
            <p class="text-sm text-green-700">{{ session('success') }}</p>
        </div>
        @endif
        @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
            <p class="text-sm text-red-700">{{ $errors->first() }}</p>
        </div>
        @endif

        <!-- Comment Form -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <form action="{{ route('encadrant.rapport.storeComment') }}" method="POST">
                @csrf
                <input type="hidden" name="rapport_id" value="{{ $rapportId }}">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Ajouter un commentaire</label>
                    <textarea name="comment" rows="4" class="form-textarea block w-full rounded-md border-gray-300 shadow-sm" placeholder="Votre commentaire..." required></textarea>
                </div>
                <button type="submit" class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700">
                    Envoyer
                </button>
            </form>
        </div>

        <!-- Comments List -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Commentaires</h2>
                @forelse($comments as $comment)
                <div class="border-b border-gray-200 py-4 last:border-b-0">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                            <span class="text-purple-600 font-medium">
                                {{ substr($comment->encadrant->prenomEnc, 0, 1) }}{{ substr($comment->encadrant->nomEnc, 0, 1) }}
                            </span>
                        </div>
                        <div class="ml-4 flex-1">
                            <div class="flex justify-between">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $comment->encadrant->prenomEnc }} {{ $comment->encadrant->nomEnc }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                            <p class="mt-1 text-sm text-gray-700">{{ $comment->content }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500">Aucun commentaire pour ce rapport.</p>
                @endforelse
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $comments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
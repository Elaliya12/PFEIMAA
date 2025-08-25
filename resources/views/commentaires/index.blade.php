@extends('layouts.appp')

@section('content')
    <header class="bg-blue-600 text-white p-4 rounded-lg mb-6">
        <h1 class="text-2xl font-bold">Commentaires du Rapport : {{ $rapport->titre }}</h1>
        <a href="{{ Auth::guard('encadrant')->check() ? route('encadrant.dashboard') : route('etudiant.rapport') }}" class="text-white underline">Retour</a>
    </header>

    <section class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold mb-4">Historique des Commentaires</h2>
        @forelse ($rapport->commentaires as $commentaire)
            <div class="border-b py-2">
                <p><strong>{{ $commentaire->encadrant->nomEnc }} {{ $commentaire->encadrant->prenomEnc }}</strong> - {{ $commentaire->created_at->format('d/m/Y H:i') }}</p>
                <p>{{ $commentaire->commentaire }}</p>
                @if (Auth::guard('encadrant')->check() && $commentaire->encadrant_id === Auth::guard('encadrant')->id())
                    <div class="flex space-x-2 mt-2">
                        <form action="{{ route('commentaires.update', $commentaire->id) }}" method="POST" class="flex space-x-2">
                            @csrf
                            @method('PUT')
                            <input type="text" name="commentaire" value="{{ $commentaire->commentaire }}" class="border rounded px-2 py-1" required>
                            <button type="submit" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Modifier</button>
                        </form>
                        <form action="{{ route('commentaires.destroy', $commentaire->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Supprimer</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p>Aucun commentaire pour ce rapport.</p>
        @endforelse

        @if (Auth::guard('encadrant')->check())
            <h3 class="text-lg font-semibold mt-6">Ajouter un commentaire</h3>
            <form action="{{ route('commentaires.store', $rapport->id) }}" method="POST" class="mt-4 flex space-x-2">
                @csrf
                <textarea name="commentaire" class="border rounded px-2 py-1 w-full" placeholder="Votre commentaire" required></textarea>
                <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Envoyer</button>
            </form>
        @endif
    </section>
@endsection
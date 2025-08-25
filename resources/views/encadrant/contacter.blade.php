@extends('layouts.encadrant')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-2xl font-bold">Contacter {{ $etudiant->prenomEt }} {{ $etudiant->nomEt }}</h2>
    <form action="{{ route('encadrant.envoyer-message') }}" method="POST">
        @csrf
        <input type="hidden" name="etudiant_id" value="{{ $etudiant->id }}">
        <div class="mb-4">
            <label for="sujet" class="block text-sm font-medium text-gray-700">Sujet</label>
            <input type="text" name="sujet" class="mt-1 block w-full rounded-md border-gray-300">
        </div>
        <div class="mb-4">
            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
            <textarea name="message" rows="5" class="mt-1 block w-full rounded-md border-gray-300"></textarea>
        </div>
        <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md">Envoyer</button>
    </form>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">Modifier la Convention</h1>

    <form action="{{ route('admin.conventions.update', $convention->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="stage_id" class="block text-sm font-medium text-gray-700">Étudiant/Stage</label>
            <select name="stage_id" id="stage_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @foreach($stages as $stage)
                    <option value="{{ $stage->id }}" {{ $stage->id == $convention->stage_id ? 'selected' : '' }}>
                        {{ $stage->etudiant->prenomEt }} {{ $stage->etudiant->nomEt }} - Stage ID: {{ $stage->id }}
                    </option>
                @endforeach
            </select>
            @error('stage_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="fichier" class="block text-sm font-medium text-gray-700">Fichier (PDF)</label>
            <input type="file" name="fichier" id="fichier" class="mt-1 block w-full">
            <p class="text-sm text-gray-500">Fichier actuel : {{ $convention->nom_fichier }}</p>
            @error('fichier')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ $convention->description }}</textarea>
            @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Mettre à jour</button>
    </form>
</div>
@endsection
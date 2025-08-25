@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">Gestion des Conventions de Stages</h1>

    <div class="mb-4">
        <a href="{{ route('admin.conventions.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Ajouter une convention</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($conventions->isEmpty())
        <p class="text-gray-500">Aucune convention disponible.</p>
    @else
        <div class="bg-white shadow-sm rounded-lg p-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Étudiant</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Fichier</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Description</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Ajouté par</th>
                        <th class="px-6 py-3 text-right text-sm font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($conventions as $convention)
                        <tr>
                            <td class="px-6 py-4">{{ $convention->stage->etudiant->prenomEt }} {{ $convention->stage->etudiant->nomEt }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.conventions.download', $convention->id) }}" class="text-blue-600 hover:underline">{{ $convention->nom_fichier }}</a>
                            </td>
                            <td class="px-6 py-4">{{ $convention->description ?: 'Aucune' }}</td>
                            <td class="px-6 py-4">{{ $convention->administrateur ? $convention->administrateur->name : 'N/A' }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.conventions.edit', $convention->id) }}" class="text-indigo-600 hover:text-indigo-900">Modifier</a>
                                <form action="{{ route('admin.conventions.destroy', $convention->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 ml-3" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-6">
                {{ $conventions->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
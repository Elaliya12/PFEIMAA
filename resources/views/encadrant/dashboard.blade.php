@extends('layouts.encadrant')

@section('content')
<div class="space-y-6">
    <!-- Welcome banner -->
    <div class="bg-gradient-to-r from-primary-600 to-secondary-600 rounded-xl shadow-md overflow-hidden">
        <div class="p-6 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div class="mb-4 md:mb-0">
                <h1 class="text-2xl font-bold text-white">Bonjour Monsieur {{ auth('encadrant')->user()->prenomEnc }} {{ auth('encadrant')->user()->nomEnc }} !</h1>
                <p class="text-primary-100 mt-1">Voici un aperçu de vos activités d'encadrement</p>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg px-4 py-2">
                <p class="text-white font-medium">
                    <i class="fas fa-user-graduate mr-2"></i>
                    {{ auth('encadrant')->user()->etudiants()->count() }} étudiant(s) encadré(s)
                </p>
            </div>
        </div>
    </div>

    <!-- Stats cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Étudiants encadrés -->
        <div class="card-animate bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 transform transition-all duration-300 hover:shadow-lg hover:border-primary-300 opacity-0 translate-y-4">
            <div class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Étudiants encadrés</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ auth('encadrant')->user()->etudiants()->count() }}</p>
                    </div>
                    <div class="p-3 rounded-full bg-primary-50 text-primary-500">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                </div>
                <a href="{{ route('encadrant.etudiants.index') }}" class="inline-flex items-center mt-4 text-sm font-medium text-primary-600 hover:text-primary-800 group transition">
                    Voir la liste
                    <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>

        <!-- Rapports à valider -->
        <div class="card-animate bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 transform transition-all duration-300 hover:shadow-lg hover:border-amber-300 opacity-0 translate-y-4">
            <div class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Rapports à valider</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ auth('encadrant')->user()->rapports()->where('statut', 'en_attente')->count() }}</p>
                    </div>
                    <div class="p-3 rounded-full bg-amber-50 text-amber-500">
                        <i class="fas fa-file-alt text-xl"></i>
                    </div>
                </div>
                <a href="{{ route('encadrant.rapports') }}" class="inline-flex items-center mt-4 text-sm font-medium text-amber-600 hover:text-amber-800 group transition">
                    Traiter les rapports
                    <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>

        <!-- Soutenances à venir -->
        <div class="card-animate bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 transform transition-all duration-300 hover:shadow-lg hover:border-emerald-300 opacity-0 translate-y-4">
            <div class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Soutenances à venir</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ auth('encadrant')->user()->soutenances()->where('date_soutenance', '>', now())->count() }}</p>
                    </div>
                    <div class="p-3 rounded-full bg-emerald-50 text-emerald-500">
                        <i class="fas fa-calendar-check text-xl"></i>
                    </div>
                </div>
                <a href="{{ route('encadrant.soutenances') }}" class="inline-flex items-center mt-4 text-sm font-medium text-emerald-600 hover:text-emerald-800 group transition">
                    Voir calendrier
                    <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>

        <!-- Feedback à donner -->
        <div class="card-animate bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 transform transition-all duration-300 hover:shadow-lg hover:border-indigo-300 opacity-0 translate-y-4">
            <div class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Feedback à donner</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ auth('encadrant')->user()->rapports()->whereNull('commentaire_Encadrant')->count() }}</p>
                    </div>
                    <div class="p-3 rounded-full bg-indigo-50 text-indigo-500">
                        <i class="fas fa-comment-dots text-xl"></i>
                    </div>
                </div>
                <a href="{{ route('encadrant.rapports') }}" class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 hover:text-indigo-800 group transition">
                    Donner feedback
                    <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Two main columns -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Derniers rapports -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
            <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
                <h3 class="font-semibold text-lg text-gray-800">
                    <i class="fas fa-file-contract text-primary-500 mr-2"></i>Derniers rapports déposés
                </h3>
                <a href="{{ route('encadrant.rapports') }}" class="text-sm font-medium text-primary-600 hover:text-primary-800 transition flex items-center">
                    Voir tout <i class="fas fa-chevron-right ml-1 text-xs"></i>
                </a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse(auth('encadrant')->user()->rapports()->latest()->take(5)->get() as $rapport)
                <div class="p-5 hover:bg-gray-50 transition">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center">
                                <h4 class="font-semibold text-gray-800">{{ $rapport->titre }}</h4>
                                @php
                                    $statusClasses = [
                                        'valide' => 'bg-green-100 text-green-800',
                                        'en_cours_de_verification' => 'bg-blue-100 text-blue-800',
                                        'en_attente' => 'bg-amber-100 text-amber-800'
                                    ];
                                    $statusLabels = [
                                        'valide' => 'Validé',
                                        'en_cours_de_verification' => 'En cours de vérification',
                                        'en_attente' => 'En attente'
                                    ];
                                    $defaultClass = 'bg-gray-100 text-gray-800';
                                    $defaultLabel = 'Inconnu';
                                @endphp
                                <span class="ml-2 px-2 py-0.5 rounded-full text-xs font-medium {{ isset($statusClasses[$rapport->statut]) ? $statusClasses[$rapport->statut] : $defaultClass }}">
                                    {{ isset($statusLabels[$rapport->statut]) ? $statusLabels[$rapport->statut] : $defaultLabel }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-user-graduate mr-1"></i>
                                {{ $rapport->etudiant->prenomEt }} {{ $rapport->etudiant->nomEt }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                <i class="far fa-clock mr-1"></i>
                                {{ $rapport->date_depot->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-ellipsis-v text-gray-400 hover:text-gray-600 cursor-pointer"></i>
                        </div>
                    </div>
                    @if($rapport->statut == 'en_attente')
                    <div class="flex space-x-2 mt-3">
                        <form action="{{ route('encadrant.rapports.valider', $rapport->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="statut" value="valide">
                            <button type="submit" class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-sm rounded-md transition flex items-center">
                                <i class="fas fa-check mr-1.5"></i> Valider
                            </button>
                        </form>
                        <form action="{{ route('encadrant.rapports.valider', $rapport->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="statut" value="en_cours_de_verification">
                            <button type="submit" class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded-md transition flex items-center">
                                <i class="fas fa-clock mr-1.5"></i> Vérifier
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
                @empty
                <div class="p-8 text-center">
                    <div class="mx-auto h-24 w-24 text-gray-200">
                        <i class="fas fa-file-alt text-5xl"></i>
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-500">Aucun rapport déposé</h3>
                    <p class="mt-1 text-sm text-gray-400">Les rapports de vos étudiants apparaîtront ici.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Prochaines soutenances -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
            <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
                <h3 class="font-semibold text-lg text-gray-800">
                    <i class="fas fa-calendar-day text-primary-500 mr-2"></i>Prochaines soutenances
                </h3>
                <a href="{{ route('encadrant.soutenances.calendrier') }}" class="text-sm font-medium text-primary-600 hover:text-primary-800 transition flex items-center">
                    Voir calendrier <i class="fas fa-chevron-right ml-1 text-xs"></i>
                </a>
            </div>
            <div class="overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salle</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse(auth('encadrant')->user()->soutenances()->where('date_soutenance', '>', now())->orderBy('date_soutenance')->take(5)->get() as $soutenance)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-medium mr-3">
                                            {{ substr($soutenance->stage->etudiant->prenomEt, 0, 1) }}{{ substr($soutenance->stage->etudiant->nomEt, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $soutenance->stage->etudiant->prenomEt }} {{ $soutenance->stage->etudiant->nomEt }}</div>
                                            <div class="text-gray-500 text-xs">{{ $soutenance->stage->etudiant->filaire }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-gray-900">{{ $soutenance->date_soutenance->format('d/m/Y') }}</div>
                                    <div class="text-gray-500 text-sm">{{ $soutenance->heure }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">{{ $soutenance->sale }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('encadrant.etudiants.show', $soutenance->stage->etudiant->id) }}" 
                                       class="text-primary-600 hover:text-primary-900 mr-3" title="Détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="#" class="text-gray-500 hover:text-gray-700" title="Rappel">
                                        <i class="fas fa-bell"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center">
                                    <div class="mx-auto h-24 w-24 text-gray-200">
                                        <i class="fas fa-calendar-times text-5xl"></i>
                                    </div>
                                    <h3 class="mt-2 text-sm font-medium text-gray-500">Aucune soutenance prévue</h3>
                                    <p class="mt-1 text-sm text-gray-400">Les prochaines soutenances apparaîtront ici.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Vos étudiants -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
            <h3 class="font-semibold text-lg text-gray-800">
                <i class="fas fa-user-graduate text-primary-500 mr-2"></i>Vos étudiants récents
            </h3>
            <a href="{{ route('encadrant.etudiants.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-800 transition flex items-center">
                Voir tout <i class="fas fa-chevron-right ml-1 text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-6">
            @forelse(auth('encadrant')->user()->etudiants()->latest()->take(4)->get() as $etudiant)
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition overflow-hidden group">
                <div class="p-5 text-center">
                    <div class="mx-auto mb-4 h-20 w-20 rounded-full avatar-initials flex items-center justify-center text-white text-2xl font-bold">
                        {{ substr($etudiant->prenomEt, 0, 1) }}{{ substr($etudiant->nomEt, 0, 1) }}
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1 group-hover:text-primary-600 transition">{{ $etudiant->prenomEt }} {{ $etudiant->nomEt }}</h4>
                    <p class="text-sm text-gray-500 mb-3">{{ $etudiant->filaire }}</p>
                    
                    <div class="flex justify-center space-x-2 mb-4">
                        <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">
                            <i class="fas fa-file mr-1"></i> {{ $etudiant->rapports->count() }}
                        </span>
                        @if($etudiant->stage)
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                            <i class="fas fa-briefcase mr-1"></i> Stage
                        </span>
                        @endif
                    </div>
                    
                    <a href="{{ route('encadrant.etudiants.show', $etudiant->id) }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition">
                        <i class="fas fa-eye mr-2"></i> Détails
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-8 text-center">
                <div class="mx-auto h-24 w-24 text-gray-200">
                    <i class="fas fa-user-slash text-5xl"></i>
                </div>
                <h3 class="mt-2 text-sm font-medium text-gray-500">Aucun étudiant encadré</h3>
                <p class="mt-1 text-sm text-gray-400">Vos étudiants apparaîtront ici.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
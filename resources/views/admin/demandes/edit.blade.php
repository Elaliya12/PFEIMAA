@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-cyan-50 animate-gradient-x">
    <!-- Animated Background Elements -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden z-0">
        <div class="absolute top-20 left-10 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-80 right-20 w-64 h-64 bg-cyan-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-20 left-1/2 w-64 h-64 bg-teal-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <div class="relative z-10 flex items-center justify-center min-h-screen px-4 py-12 sm:px-6 lg:px-8">
        <div class="w-full max-w-4xl">
            <!-- Card Container -->
            <div class="bg-white/90 backdrop-blur-lg rounded-2xl shadow-xl overflow-hidden border border-white/20 transition-all duration-500 hover:shadow-2xl">
                <!-- Card Header with Gradient -->
                <div class="px-8 py-6 bg-gradient-to-r from-blue-600 to-cyan-500">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-2xl font-bold text-white">Gestion de la demande</h1>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    #{{ $demande->id }}
                                </span>
                            </div>
                            <nav class="flex items-center text-sm text-blue-100">
                                <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-blue-100 transition-colors">Tableau de bord</a>
                                <svg class="mx-2 h-3 w-3 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                                <a href="{{ route('admin.demandes.index') }}" class="text-white hover:text-blue-100 transition-colors">Demandes</a>
                                <svg class="mx-2 h-3 w-3 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                                <span class="text-blue-100">Modification</span>
                            </nav>
                        </div>
                        <a href="{{ route('admin.demandes.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all hover:shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                            </svg>
                            Retour à la liste
                        </a>
                    </div>
                </div>

                <!-- Alerts Section -->
                <div class="px-8 pt-6 space-y-4">
                    @if (session('success'))
                        <div class="rounded-xl bg-emerald-50/90 p-4 border border-emerald-200 backdrop-blur-sm animate-fade-in">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="rounded-xl bg-rose-50/90 p-4 border border-rose-200 backdrop-blur-sm animate-fade-in">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-rose-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-rose-800">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any()))
                        <div class="rounded-xl bg-amber-50/90 p-4 border border-amber-200 backdrop-blur-sm animate-fade-in">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-amber-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-amber-800 mb-2">Erreurs dans le formulaire :</h3>
                                    <ul class="list-disc pl-5 text-sm text-amber-700 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Form Container -->
                <form action="{{ route('admin.demandes.update', $demande->id) }}" method="POST" id="demandeForm" class="px-8 py-6">
                    @csrf
                    @method('PUT')

                    <!-- Status Field -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-2">
                            <label for="status" class="block text-sm font-medium text-gray-700">Statut de la demande</label>
                            <span class="text-xs text-rose-500">* Obligatoire</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-3">Sélectionnez le nouveau statut pour cette demande de stage.</p>
                        <div class="relative">
                            <select name="status" id="status" required class="appearance-none block w-full pl-4 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg shadow-sm border transition-all bg-white/80 backdrop-blur-sm">
                                <option value="">Sélectionnez un statut</option>
                                <option value="en_attente" {{ old('status', $demande->stage->status) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="approuve" {{ old('status', $demande->stage->status) == 'approuve' ? 'selected' : '' }}>Approuvé</option>
                                <option value="refuse" {{ old('status', $demande->stage->status) == 'refuse' ? 'selected' : '' }}>Refusé</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Supervisor Field (conditional) -->
                    <div id="encadrant_section" class="{{ old('status', $demande->stage->status) != 'approuve' ? 'hidden' : '' }} mb-8 transition-all duration-300 ease-in-out">
                        <div class="flex items-center justify-between mb-2">
                            <label for="encadrant_id" class="block text-sm font-medium text-gray-700">Attribuer un encadrant</label>
                            <span class="text-xs text-rose-500">* Obligatoire</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-3">Sélectionnez un encadrant académique pour ce stage.</p>
                        <div class="relative">
                            <select name="encadrant_id" id="encadrant_id" class="appearance-none block w-full pl-4 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg shadow-sm border transition-all bg-white/80 backdrop-blur-sm {{ old('status', $demande->stage->status) == 'approuve' ? 'required' : '' }}">
                                <option value="">Sélectionnez un encadrant</option>
                                @foreach($encadrants as $encadrant)
                                    <option value="{{ $encadrant->id }}" {{ old('encadrant_id', $demande->etudiant->encadrant_id) == $encadrant->id ? 'selected' : '' }}>
                                        {{ $encadrant->nomEnc }} {{ $encadrant->prenomEnc }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Comments Field -->
                    <div class="mb-8">
                        <label for="commentAdmin" class="block text-sm font-medium text-gray-700 mb-2">Commentaires administratifs</label>
                        <p class="text-xs text-gray-500 mb-3">Notes internes pour l'équipe administrative.</p>
                        <textarea name="commentAdmin" id="commentAdmin" rows="4" class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all bg-white/80 backdrop-blur-sm">{{ old('commentAdmin', $demande->commentAdmin) }}</textarea>
                    </div>

                    <!-- Form Footer -->
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200/50">
                        <button type="reset" class="inline-flex items-center px-4 py-2.5 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all hover:shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                            </svg>
                            Réinitialiser
                        </button>
                        <button type="submit" class="inline-flex items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all hover:shadow-md transform hover:-translate-y-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .animate-gradient-x {
        background-size: 300% 300%;
        animation: gradient 15s ease infinite;
    }
    
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    .animation-delay-4000 {
        animation-delay: 4s;
    }
    
    .animate-fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const encadrantSection = document.getElementById('encadrant_section');
    const encadrantSelect = document.getElementById('encadrant_id');
    const form = document.getElementById('demandeForm');

    // Toggle supervisor field based on status
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            if (this.value === 'approuve') {
                encadrantSection.classList.remove('hidden');
                encadrantSelect.required = true;
                setTimeout(() => {
                    encadrantSection.classList.add('opacity-100');
                }, 10);
            } else {
                encadrantSection.classList.add('hidden');
                encadrantSelect.required = false;
            }
        });

        // Trigger initial state
        statusSelect.dispatchEvent(new Event('change'));
    }

    // Form validation
    if (form) {
        form.addEventListener('submit', function(e) {
            if (statusSelect.value === 'approuve' && !encadrantSelect.value) {
                e.preventDefault();
                
                // Create error alert
                const errorDiv = document.createElement('div');
                errorDiv.className = 'rounded-xl bg-rose-50/90 p-4 border border-rose-200 backdrop-blur-sm mb-6 animate-fade-in';
                errorDiv.innerHTML = `
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-rose-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-rose-800">Veuillez sélectionner un encadrant pour approuver la demande.</p>
                        </div>
                    </div>
                `;
                
                // Insert error message before the form
                const alertsContainer = document.querySelector('.px-8.pt-6');
                if (alertsContainer) {
                    alertsContainer.appendChild(errorDiv);
                    
                    // Scroll to error
                    errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    
                    // Remove error after 5 seconds
                    setTimeout(() => {
                        errorDiv.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                        setTimeout(() => errorDiv.remove(), 300);
                    }, 5000);
                }
            }
        });
    }
});
</script>
@endpush
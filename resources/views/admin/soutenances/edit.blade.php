@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-calendar-plus me-2"></i>Modifier une soutenance
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.soutenances.index') }}">Soutenances</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Modifier</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0">
                <i class="bi bi-card-checklist me-2"></i>Informations de la soutenance
            </h5>
        </div>
        
        <div class="card-body">
            <form action="{{ route('admin.soutenances.update', $soutenance->id) }}" method="POST" class="needs-validation" novalidate>
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <!-- Stage -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="stage_id" id="stage_id" class="form-select @error('stage_id') is-invalid @enderror" required>
                                <option value="" disabled>Sélectionner un stage</option>
                                @foreach($stages as $stage)
                                    <option value="{{ $stage->id }}" data-encadrant-id="{{ $stage->encadrant_id ?? '' }}" {{ old('stage_id', $soutenance->stage_id) == $stage->id ? 'selected' : '' }}>
                                        {{ $stage->etudiant->nomEt ?? 'N/A' }} {{ $stage->etudiant->prenomEt ?? 'N/A' }} - {{ $stage->entreprise }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="stage_id">Stage <span class="text-danger">*</span></label>
                            @error('stage_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($stages->isEmpty())
                                <div class="alert alert-warning mt-2">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Aucun stage disponible.
                                </div>
                            @endif
                        </div>
                    </div>
<!-- Encadrant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" 
                                   id="encadrant_display" 
                                   class="form-control @error('encadrant_id') is-invalid @enderror" 
                                   readonly 
                                   value="{{ old('encadrant_id', $soutenance->encadrant_id) ? ($encadrants->find(old('encadrant_id', $soutenance->encadrant_id)) ? $encadrants->find(old('encadrant_id', $soutenance->encadrant_id))->nomEnc . ' ' . $encadrants->find(old('encadrant_id', $soutenance->encadrant_id))->prenomEnc : 'Aucun encadrant') : 'Aucun encadrant' }}"
                                   placeholder="Aucun encadrant sélectionné">
                            <input type="hidden" 
                                   name="encadrant_id" 
                                   id="encadrant_id" 
                                   value="{{ old('encadrant_id', $soutenance->encadrant_id) }}">
                            <label for="encadrant_display">Encadrant <span class="text-danger">*</span></label>
                            @error('encadrant_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($encadrants->isEmpty())
                                <div class="alert alert-warning mt-2">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Aucun encadrant disponible.
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- Jury -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" 
                                   name="jury" 
                                   id="jury" 
                                   value="{{ old('jury', $soutenance->jury) }}" 
                                   class="form-control @error('jury') is-invalid @enderror" 
                                   placeholder="Entrez les membres du jury">
                            <label for="jury">Jury</label>
                            @error('jury')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de Soutenance -->
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="date" 
                                   name="date_soutenance" 
                                   id="date_soutenance" 
                                   class="form-control @error('date_soutenance') is-invalid @enderror" 
                                   value="{{ old('date_soutenance', $soutenance->date_soutenance) }}" 
                                   required>
                            <label for="date_soutenance">Date de soutenance <span class="text-danger">*</span></label>
                            @error('date_soutenance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Heure -->
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="time" 
                                   name="heure" 
                                   id="heure" 
                                   class="form-control @error('heure') is-invalid @enderror" 
                                   value="{{ old('heure', $soutenance->heure) }}" 
                                   required>
                            <label for="heure">Heure <span class="text-danger">*</span></label>
                            @error('heure')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Salle -->
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" 
                                   name="sale" 
                                   id="sale" 
                                   class="form-control @error('sale') is-invalid @enderror" 
                                   value="{{ old('sale', $soutenance->sale) }}" 
                                   required>
                            <label for="salle">Salle <span class="text-danger">*</span></label>
                            @error('sale')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 gap-2">
                    <a href="{{ route('admin.soutenances.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-calendar-check me-1"></i> Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('stage_id').addEventListener('change', function() {
    const stageId = this.value;
    const encadrantSelect = document.getElementById('encadrant_id');
    const encadrantOptions = document.querySelectorAll('.encadrant-option');

    // Réinitialiser la liste déroulante
    encadrantSelect.value = '';
    encadrantOptions.forEach(option => {
        option.style.display = 'none';
        option.disabled = true;
    });

    if (stageId) {
        const selectedOption = this.options[this.selectedIndex];
        const encadrantId = selectedOption.getAttribute('data-encadrant-id');

        if (encadrantId) {
            // Afficher uniquement l'encadrant assigné
            const matchingOption = Array.from(encadrantOptions).find(opt => opt.value == encadrantId);
            if (matchingOption) {
                matchingOption.style.display = 'block';
                matchingOption.disabled = false;
                encadrantSelect.value = encadrantId;
            } else {
                encadrantSelect.innerHTML = '<option value="" selected>Encadrant non disponible</option>';
            }
        } else {
            encadrantSelect.innerHTML = '<option value="" selected>Aucun encadrant assigné</option>';
        }
    }
});

// Pré-sélectionner l'encadrant au chargement
document.addEventListener('DOMContentLoaded', function() {
    const stageSelect = document.getElementById('stage_id');
    const stageId = stageSelect.value;
    const encadrantSelect = document.getElementById('encadrant_id');
    const encadrantOptions = document.querySelectorAll('.encadrant-option');

    if (stageId) {
        const selectedOption = stageSelect.options[stageSelect.selectedIndex];
        const encadrantId = selectedOption.getAttribute('data-encadrant-id');

        encadrantOptions.forEach(option => {
            option.style.display = 'none';
            option.disabled = true;
        });

        if (encadrantId) {
            const matchingOption = Array.from(encadrantOptions).find(opt => opt.value == encadrantId);
            if (matchingOption) {
                matchingOption.style.display = 'block';
                matchingOption.disabled = false;
                if (!encadrantSelect.value) {
                    encadrantSelect.value = encadrantId;
                }
            }
        }
    }
});
</script>
<script>
    (function () {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
@endpush

@push('styles')
<style>
    .form-floating { margin-bottom: 1rem; }
    .form-floating > label { padding: 1rem 1.25rem; }
    .card-header { padding: 1rem 1.5rem; }
    .alert { padding: 0.75rem 1.25rem; }
</style>
@endpush
@endsection
@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="fw-bold mb-4">
        <i class="bi bi-calendar-event me-2"></i>Gestion des soutenances
    </h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Formulaire de planification -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0">
                <i class="bi bi-calendar-plus me-2"></i>Planifier une soutenance
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.planifierSoutenance') }}" class="needs-validation" novalidate>
                @csrf
                <div class="row g-3">
                    <!-- Stage -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="stage_id" id="stage_id" class="form-select @error('stage_id') is-invalid @enderror" required>
                                <option value="" disabled selected>Sélectionner un stage</option>
                                @foreach($stages as $stage)
                                    <option value="{{ $stage->id }}" data-encadrant-id="{{ $stage->encadrant_id ?? '' }}" @selected(old('stage_id') == $stage->id)>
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
                            <select name="encadrant_id" id="encadrant_id" class="form-select @error('encadrant_id') is-invalid @enderror" required>
                                <option value="" disabled selected>Sélectionner un encadrant</option>
                                @foreach($encadrants as $encadrant)
                                    <option value="{{ $encadrant->id }}" class="encadrant-option" data-encadrant-id="{{ $encadrant->id }}">
                                        {{ $encadrant->nomEnc ?? 'N/A' }} {{ $encadrant->prenomEnc ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="encadrant_id">Encadrant <span class="text-danger">*</span></label>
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
                                   value="{{ old('jury') }}" 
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
                                   value="{{ old('date_soutenance') }}" 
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
                                   value="{{ old('heure') }}" 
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
                                   value="{{ old('sale') }}" 
                                   required>
                            <label for="sale">Salle <span class="text-danger">*</span></label>
                            @error('sale')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-calendar-check me-1"></i> Planifier
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des soutenances -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0">
                <i class="bi bi-list-ul me-2"></i>Liste des soutenances
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Étudiant</th>
                            <th>Encadrant</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Salle</th>
                            <th>Jury</th>
                            <th>Note</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($soutenances as $soutenance)
                            <tr>
                                <td>{{ $soutenance->stage->etudiant->nomEt ?? 'N/A' }} {{ $soutenance->stage->etudiant->prenomEt ?? 'N/A' }}</td>
                                <td>{{ $soutenance->encadrant->nomEnc ?? 'N/A' }} {{ $soutenance->encadrant->prenomEnc ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($soutenance->date_soutenance)->format('d/m/Y') }}</td>
                                <td>{{ $soutenance->heure }}</td>
                                <td>{{ $soutenance->salle }}</td>
                                <td>{{ $soutenance->jury ?? 'Non spécifié' }}</td>
                                <td>{{ $soutenance->note ?? 'En attente' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.soutenances.edit', $soutenance->id) }}" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.soutenances.destroy', $soutenance->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Confirmer la suppression ?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">Aucune soutenance disponible</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Affichage de {{ $soutenances->firstItem() }} à {{ $soutenances->lastItem() }} sur {{ $soutenances->total() }} soutenances
                </div>
                <div>
                    {{ $soutenances->links() }}
                </div>
            </div>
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
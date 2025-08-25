@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-calendar2-event me-2"></i>Planification des Soutenances
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Soutenances</li>
                </ol>
            </nav>
        </div>
       <a href="{{ route('admin.soutenances.create') }}" 
   class="btn btn-primary position-relative overflow-hidden px-4 py-2"
   style="
       background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
       border: none;
       border-radius: 8px;
       font-weight: 500;
       box-shadow: 0 4px 6px rgba(29, 78, 216, 0.2);
       transition: all 0.3s ease;
   "
   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(29, 78, 216, 0.3)'"
   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(29, 78, 216, 0.2)'">
   
   <i class="bi bi-plus-circle me-2"></i>
   Ajouter Soutenance
   
   <!-- Effet de lumière au survol -->
   <span class="position-absolute top-0 left-0 w-full h-full bg-white opacity-0" 
         style="
             transition: all 0.4s ease;
             transform: translateX(-100%) skewX(-20deg);
         "
         onmouseover="this.style.opacity='0.2'; this.style.transform='translateX(100%) skewX(-20deg)'"
         onmouseout="this.style.opacity='0'; this.style.transform='translateX(-100%) skewX(-20deg)'">
   </span>
</a>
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

    <!-- Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Liste des soutenances programmées</h5>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-funnel me-1"></i>Filtrer
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="?filter=today">Aujourd'hui</a></li>
                    <li><a class="dropdown-item" href="?filter=week">Cette semaine</a></li>
                    <li><a class="dropdown-item" href="?filter=month">Ce mois</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="?filter=all">Toutes</a></li>
                </ul>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Étudiant</th>
                            <th>Entreprise</th>
                            <th>Encadrant</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Salle</th>
                            <th>Statut</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($soutenances as $soutenance)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3">
                                        <span class="avatar-title bg-primary rounded-circle">
                                            {{ substr($soutenance->stage->etudiant->nomEt ?? 'N', 0, 1) }}{{ substr($soutenance->stage->etudiant->prenomEt ?? 'A', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $soutenance->stage->etudiant->nomEt ?? 'N/A' }}</h6>
                                        <small class="text-muted">{{ $soutenance->stage->etudiant->filaire ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $soutenance->stage->entreprise ?? 'N/A' }}</td>
                            <td>{{ $soutenance->encadrant->nomEnc ?? 'N/A' }} {{ $soutenance->encadrant->prenomEnc ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($soutenance->date_soutenance)->translatedFormat('d M Y') }}</td>
                            <td><span class="badge bg-light text-dark">{{ $soutenance->heure }}</span></td>
                            <td><span class="badge bg-info">{{ $soutenance->sale }}</span></td>
                            <td>
                                @php
                                    $today = \Carbon\Carbon::today();
                                    $soutenanceDate = \Carbon\Carbon::parse($soutenance->date_soutenance);
                                @endphp
                                @if($soutenanceDate->isPast())
                                    <span class="badge bg-secondary">Terminée</span>
                                @elseif($soutenanceDate->isToday())
                                    <span class="badge bg-success">Aujourd'hui</span>
                                @else
                                    <span class="badge bg-primary">Planifiée</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.soutenances.edit', $soutenance->id) }}" 
                                       class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.soutenances.destroy', $soutenance->id) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" data-bs-toggle="tooltip" title="Supprimer"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette soutenance?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" 
                                            data-bs-target="#noteModal{{ $soutenance->id }}" data-bs-tooltip="tooltip" title="Noter">
                                        <i class="bi bi-journal-check"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Note Modal -->
                        <div class="modal fade" id="noteModal{{ $soutenance->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.soutenances.note', $soutenance->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Noter la soutenance</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="note" class="form-label">Note (sur 20)</label>
                                                <input type="number" name="note" id="note" class="form-control" 
                                                       min="0" max="20" step="0.1" value="{{ $soutenance->note ?? '' }}" 
                                                       placeholder="Entrez la note">
                                            </div>
                                            <div class="mb-3">
                                                <label for="commentaire" class="form-label">Commentaire</label>
                                                <textarea name="commentaire" id="commentaire" class="form-control" 
                                                          rows="3" placeholder="Commentaire facultatif">{{ $soutenance->commentaire ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                                <h5 class="mt-3">Aucune soutenance programmée</h5>
                                <p class="text-muted">Commencez par ajouter une nouvelle soutenance</p>
                                <a href="{{ route('admin.soutenances.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i> Ajouter une soutenance
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($soutenances->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $soutenances->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Activer les tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    })
</script>
@endpush

@push('styles')
<style>
    .avatar-sm {
        width: 36px;
        height: 36px;
        font-size: 0.875rem;
    }
    .avatar-title {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        color: white;
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    .card-header {
        padding: 1rem 1.5rem;
    }
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
    }
</style>
@endpush
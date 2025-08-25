@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-people-fill me-2"></i>Gestion des utilisateurs
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Utilisateurs</li>
                </ol>
            </nav>
        </div>
        <div class="btn-group">
  <button type="button" class="btn btn-primary-gradient dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-plus-circle me-1"></i> Ajouter
  </button>
  <ul class="dropdown-menu dropdown-menu-end shadow-lg">
    <li><a class="dropdown-item hover-effect" href="{{ route('admin.users.create', ['type' => 'etudiant']) }}">
      <i class="bi bi-person-video2 me-2 text-primary"></i>Étudiant
    </a></li>
    <li><a class="dropdown-item hover-effect" href="{{ route('admin.users.create', ['type' => 'encadrant']) }}">
      <i class="bi bi-person-badge me-2 text-primary"></i>Encadrant
    </a></li>
    <li><a class="dropdown-item hover-effect" href="{{ route('admin.users.create', ['type' => 'administrateur']) }}">
      <i class="bi bi-person-gear me-2 text-primary"></i>Administrateur
    </a></li>
  </ul>
</div>

<style>
  .btn-primary-gradient {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 50%, #0a58ca 100%);
    border: none;
    color: white;
    font-weight: 500;
    text-shadow: 0 1px 1px rgba(0,0,0,0.2);
    box-shadow: 0 2px 5px rgba(13, 110, 253, 0.3);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  
  .btn-primary-gradient:hover {
    background: linear-gradient(135deg, #0b5ed7 0%, #0a58ca 50%, #0950be 100%);
    box-shadow: 0 4px 10px rgba(13, 110, 253, 0.4);
    transform: translateY(-1px);
  }
  
  .btn-primary-gradient:active {
    transform: translateY(1px);
  }
  
  .btn-primary-gradient::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: rgba(255,255,255,0.1);
    transform: rotate(30deg);
    transition: all 0.3s ease;
  }
  
  .btn-primary-gradient:hover::after {
    left: 100%;
  }
  
  .dropdown-menu {
    border: none;
    border-radius: 8px;
  }
  
  .hover-effect {
    transition: all 0.2s ease;
    border-radius: 6px;
    margin: 2px 5px;
  }
  
  .hover-effect:hover {
    background-color: #e9f2ff !important;
    transform: translateX(3px);
  }
  
  .shadow-lg {
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
  }
</style>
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

    <!-- Tabs -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom">
            <ul class="nav nav-tabs card-header-tabs" id="userTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="etudiants-tab" data-bs-toggle="tab" data-bs-target="#etudiants" type="button" role="tab">
                        <i class="bi bi-person-video2 me-1"></i>Étudiants
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="encadrants-tab" data-bs-toggle="tab" data-bs-target="#encadrants" type="button" role="tab">
                        <i class="bi bi-person-badge me-1"></i>Encadrants
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="administrateurs-tab" data-bs-toggle="tab" data-bs-target="#administrateurs" type="button" role="tab">
                        <i class="bi bi-person-gear me-1"></i>Administrateurs
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-0">
            <div class="tab-content" id="userTabsContent">
                <!-- Étudiants Tab -->
                <div class="tab-pane fade show active" id="etudiants" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nom & Prénom</th>
                                    <th>Email</th>
                                    <th>CNE</th>
                                    <th>Filière</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($etudiants as $etudiant)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <span class="avatar-title bg-primary rounded-circle">
                                                    {{ substr($etudiant->prenomEt, 0, 1) }}{{ substr($etudiant->nomEt, 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $etudiant->prenomEt }} {{ $etudiant->nomEt }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $etudiant->emailEt }}</td>
                                    <td><span class="badge bg-secondary">{{ $etudiant->cne }}</span></td>
                                    <td><span class="badge bg-info">{{ $etudiant->filaire }}</span></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.users.edit', ['type' => 'etudiant', 'id' => $etudiant->id]) }}" 
                                               class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.users.destroy', ['type' => 'etudiant', 'id' => $etudiant->id]) }}">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" data-bs-toggle="tooltip" title="Supprimer"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white border-top">
                        {{ $etudiants->links() }}
                    </div>
                </div>

                <!-- Encadrants Tab -->
                <div class="tab-pane fade" id="encadrants" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nom & Prénom</th>
                                    <th>Email</th>
                                    <th>Département</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($encadrants as $encadrant)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <span class="avatar-title bg-warning rounded-circle">
                                                    {{ substr($encadrant->prenomEnc, 0, 1) }}{{ substr($encadrant->nomEnc, 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $encadrant->prenomEnc }} {{ $encadrant->nomEnc }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $encadrant->emailEnc }}</td>
                                    <td><span class="badge bg-primary">{{ $encadrant->departement }}</span></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.users.edit', ['type' => 'encadrant', 'id' => $encadrant->id]) }}" 
                                               class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.users.destroy', ['type' => 'encadrant', 'id' => $encadrant->id]) }}">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" data-bs-toggle="tooltip" title="Supprimer"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet encadrant?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white border-top">
                        {{ $encadrants->links() }}
                    </div>
                </div>

                <!-- Administrateurs Tab -->
                <div class="tab-pane fade" id="administrateurs" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nom & Prénom</th>
                                    <th>Email</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($administrateurs as $administrateur)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <span class="avatar-title bg-danger rounded-circle">
                                                    {{ substr($administrateur->prenomAd, 0, 1) }}{{ substr($administrateur->nomAd, 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $administrateur->prenomAd }} {{ $administrateur->nomAd }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $administrateur->emailA }}</td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.users.edit', ['type' => 'administrateur', 'id' => $administrateur->id]) }}" 
                                               class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.users.destroy', ['type' => 'administrateur', 'id' => $administrateur->id]) }}">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" data-bs-toggle="tooltip" title="Supprimer"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet administrateur?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white border-top">
                        {{ $administrateurs->links() }}
                    </div>
                </div>
            </div>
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
    .card-header-tabs .nav-link {
        border-bottom: none;
        padding: 1rem 1.5rem;
    }
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
</style>
@endpush
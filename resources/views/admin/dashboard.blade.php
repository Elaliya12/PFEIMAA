@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4 py-4">
        <!-- En-tête amélioré avec indicateurs -->
        <div class="d-flex justify-content-between align-items-center mb-5 p-4 rounded-3 admin-header">
            <div>
                <h1 class="fw-bold mb-1">
                    Tableau de bord Administrateur
                </h1>
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary-light text-primary me-2">
                        <i class="fas fa-shield-alt me-1"></i> Niveau Admin
                    </span>
                    <p class="text-muted mb-0 fs-5">Dernière connexion: {{ Auth::user()->last_login_at ? Auth::user()->last_login_at->diffForHumans() : 'Première connexion' }}</p>
                </div>
            </div>
            <div class="admin-profile">
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-medium">{{ Auth::user()->nomEnc }}</span>
                <div class="profile-badge">ADMIN</div>
            </div>
        </div>

      <div class="row g-4 mb-4 justify-content-center"> <!-- Changement à justify-content-center -->
    <div class="col-xl-3 col-md-6"> <!-- Retour aux classes de colonnes Bootstrap standards -->
        <div class="stat-card bg-primary">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['utilisateurs_actifs'] }}</h3>
                <p>Utilisateurs actifs</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-warning">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['demandes_en_attente'] }}</h3>
                <p>Demandes en attente</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-success">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['soutenances_semaine'] }}</h3>
                <p>Soutenances cette semaine</p>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        color: white;
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        height: 100%; /* Assure une hauteur uniforme */
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        font-size: 2rem;
        margin-right: 1.5rem;
        opacity: 0.8;
    }
    
    .stat-content h3 {
        font-size: 1.75rem;
        margin-bottom: 0.25rem;
        font-weight: 700;
    }
    
    .stat-content p {
        margin-bottom: 0;
        opacity: 0.9;
        font-size: 0.9rem;
    }

    /* Centrage amélioré */
    .row.justify-content-center {
        margin-left: auto;
        margin-right: auto;
        max-width: 1200px; /* Limite la largeur pour un meilleur centrage */
    }
</style>

<!-- Cartes de fonctionnalités améliorées -->
<div class="row g-4">
    <!-- Carte Utilisateurs -->
    <div class="col-xl-4 col-md-6">
        <div class="feature-card feature-card-primary">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h5>Gestion des Utilisateurs</h5>
                        <span class="badge bg-primary-light text-primary">{{ $nouvelles_inscriptions }} nouvelle{{ $nouvelles_inscriptions > 1 ? 's' : '' }} inscription{{ $nouvelles_inscriptions > 1 ? 's' : '' }}</span>
                    </div>
                </div>
                <p class="text-muted mb-4">Administrez les comptes des administrateurs, étudiants et encadrants avec des permissions granulaires.</p>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-primary-ghost stretched-link">
                        Accéder <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <div class="text-end">
                        <small class="text-muted">Dernière activité: 10 min</small> <!-- Peut être dynamisé si nécessaire -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Carte Demandes -->
    <div class="col-xl-4 col-md-6">
        <div class="feature-card feature-card-info">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div>
                        <h5>Demandes de Stage</h5>
                        <span class="badge bg-info-light text-info">{{ $stats['demandes_en_attente'] }} en attente</span>
                    </div>
                </div>
                <p class="text-muted mb-4">Consultez, validez ou rejetez les demandes soumises par les étudiants avec suivi complet.</p>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.demandes.index') }}" class="btn btn-info-ghost stretched-link">
                        Accéder <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <div class="text-end">
                        <small class="text-muted">{{ $demandes_aujourd_hui }} nouvelle{{ $demandes_aujourd_hui > 1 ? 's' : '' }} aujourd'hui</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Carte Soutenances -->
    <div class="col-xl-4 col-md-6">
        <div class="feature-card feature-card-success">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <h5>Soutenances</h5>
                        <span class="badge bg-success-light text-success">{{ $soutenances_programmees }} programmée{{ $soutenances_programmees > 1 ? 's' : '' }}</span>
                    </div>
                </div>
                <p class="text-muted mb-4">Planifiez les sessions, assignez les jurys et gérez les évaluations des soutenances.</p>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.soutenances.index') }}" class="btn btn-success-ghost stretched-link">
                        Accéder <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <div class="text-end">
                        <small class="text-muted">Prochaine: {{ $prochaine_soutenance ? $prochaine_soutenance->date_soutenance->format('d/m/Y H:i') : 'Aucune' }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

            
        </div>
    </div>
@endsection

@section('styles')
<style>
    :root {
        --primary: #4f46e5;
        --primary-light: #e0e7ff;
        --primary-dark: #1e3a8a;
        --secondary: #6b7280;
        --secondary-light: #f3f4f6;
        --success: #10b981;
        --success-light: #d1fae5;
        --info: #0ea5e9;
        --info-light: #e0f2fe;
        --warning: #f59e0b;
        --warning-light: #fef3c7;
        --danger: #ef4444;
        --danger-light: #fee2e2;
        --dark: #1f2937;
    }
    
    /* En-tête admin */
    .admin-header {
        background: linear-gradient(135deg, #f0f4ff 0%, #d6e4ff 100%);
        box-shadow: 0 4px 20px -5px rgba(79, 70, 229, 0.15);
        border-left: 4px solid var(--primary);
    }
    
    .admin-profile {
        background: white;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        position: relative;
    }
    
    .profile-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: var(--primary);
        color: white;
        font-size: 0.65rem;
        padding: 2px 8px;
        border-radius: 10px;
        font-weight: bold;
    }
    
    /* Cartes de statistiques */
 
    
    /* Cartes de fonctionnalités */
    .feature-card {
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        height: 100%;
        position: relative;
        background: white;
    }
    
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .feature-card-primary:hover {
        border-top: 3px solid var(--primary);
    }
    
    .feature-card-info:hover {
        border-top: 3px solid var(--info);
    }
    
    .feature-card-success:hover {
        border-top: 3px solid var(--success);
    }
    
    .feature-card-danger:hover {
        border-top: 3px solid var(--danger);
    }
    
    .feature-card-secondary:hover {
        border-top: 3px solid var(--secondary);
    }
    
    .feature-card-warning:hover {
        border-top: 3px solid var(--warning);
    }
    
    .feature-icon {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin-right: 1rem;
        flex-shrink: 0;
    }
    
    .feature-card-primary .feature-icon {
        background: linear-gradient(135deg, var(--primary) 0%, #6366f1 100%);
    }
    
    .feature-card-info .feature-icon {
        background: linear-gradient(135deg, var(--info) 0%, #38bdf8 100%);
    }
    
    .feature-card-success .feature-icon {
        background: linear-gradient(135deg, var(--success) 0%, #34d399 100%);
    }
    
    .feature-card-danger .feature-icon {
        background: linear-gradient(135deg, var(--danger) 0%, #f87171 100%);
    }
    
    .feature-card-secondary .feature-icon {
        background: linear-gradient(135deg, var(--secondary) 0%, #9ca3af 100%);
    }
    
    .feature-card-warning .feature-icon {
        background: linear-gradient(135deg, var(--warning) 0%, #fbbf24 100%);
    }
    
    /* Boutons fantômes */
    .btn-primary-ghost {
        background-color: var(--primary-light);
        color: var(--primary);
        border: none;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        transition: all 0.2s;
        border-radius: 8px;
    }
    
    .btn-primary-ghost:hover {
        background-color: var(--primary);
        color: white;
    }
    
    .btn-info-ghost {
        background-color: var(--info-light);
        color: var(--info);
        border: none;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        transition: all 0.2s;
        border-radius: 8px;
    }
    
    .btn-info-ghost:hover {
        background-color: var(--info);
        color: white;
    }
    
    .btn-success-ghost {
        background-color: var(--success-light);
        color: var(--success);
        border: none;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        transition: all 0.2s;
        border-radius: 8px;
    }
    
    .btn-success-ghost:hover {
        background-color: var(--success);
        color: white;
    }
    
    .btn-danger-ghost {
        background-color: var(--danger-light);
        color: var(--danger);
        border: none;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        transition: all 0.2s;
        border-radius: 8px;
    }
    
    .btn-danger-ghost:hover {
        background-color: var(--danger);
        color: white;
    }
    
    .btn-secondary-ghost {
        background-color: var(--secondary-light);
        color: var(--secondary);
        border: none;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        transition: all 0.2s;
        border-radius: 8px;
    }
    
    .btn-secondary-ghost:hover {
        background-color: var(--secondary);
        color: white;
    }
    
    .btn-warning-ghost {
        background-color: var(--warning-light);
        color: var(--warning);
        border: none;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        transition: all 0.2s;
        border-radius: 8px;
    }
    
    .btn-warning-ghost:hover {
        background-color: var(--warning);
        color: white;
    }
    
    /* Badges */
    .badge {
        font-weight: 500;
        border-radius: 8px;
        padding: 0.35rem 0.75rem;
        font-size: 0.75rem;
    }
    
    .bg-primary-light {
        background-color: var(--primary-light);
    }
    
    .bg-info-light {
        background-color: var(--info-light);
    }
    
    .bg-success-light {
        background-color: var(--success-light);
    }
    
    .bg-warning-light {
        background-color: var(--warning-light);
    }
    
    .bg-danger-light {
        background-color: var(--danger-light);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .admin-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .admin-profile {
            margin-top: 1rem;
        }
        
        .stat-card {
            flex-direction: column;
            text-align: center;
        }
        
        .stat-icon {
            margin-right: 0;
            margin-bottom: 1rem;
        }
    }
</style>

<!-- Ajout des polices et icônes -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
@endsection

@section('footer')
<footer class="admin-footer">
    <div class="container-fluid">
        <div class="footer-content">
            <div class="text-muted">
                © {{ date('Y') }} Plateforme Administrative - Tous droits réservés
            </div>
            <div class="footer-links">
                <a href="#" class="text-muted"><i class="fas fa-question-circle me-1"></i> Aide</a>
                <a href="#" class="text-muted"><i class="fas fa-cog me-1"></i> Paramètres</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger">
                        <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                    </a>
                </form>
            </div>
        </div>
    </div>
</footer>
@endsection
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Admin - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <!-- Tailwind CSS via CDN (ou mieux, via build process) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Ou si vous utilisez Vite -->
    <style>
        :root {
            --sidebar-bg: #1e293b;
            --sidebar-active: #3b82f6;
            --sidebar-hover: #334155;
            --sidebar-text: #e2e8f0;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
        }
        
        /* Sidebar améliorée */
        .sidebar {
            background: var(--sidebar-bg);
            min-height: 100vh;
        }
        
        .sidebar-header {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(249, 251, 252, 0.75);
        }
        
        .sidebar-header h4 {
            color: white;
            font-weight: 600;
            margin: 0;
            font-size: 1.25rem;
        }
        
        .nav-link {
            color: var(--sidebar-text);
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 0.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: white;
        }
        
        .nav-link.active {
            background-color: var(--sidebar-active);
            color: white;
        }
        
        .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        /* Bouton déconnexion amélioré */
        .logout-btn {
            color: var(--sidebar-text);
            padding: 0.75rem 1.5rem;
            margin: 1rem 0.5rem;
            width: calc(100% - 1rem);
            text-align: left;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
            background: none;
            border: none;
            display: block;
             font-weight: 700;
        }
        
        .logout-btn:hover {
            background-color: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
        
        .logout-btn i {
            margin-right: 12px;
           
        }
        
        /* Contenu principal */
        .main-content {
            padding: 2rem;
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar améliorée -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar p-0">
                <div class="sidebar-header text-center">
                    <h4><i class="bi bi-shield-lock me-2"></i>Panel Admin</h4>
                </div>
                <ul class="nav flex-column pt-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i>Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people"></i>Gestion Utilisateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/demandes*') ? 'active' : '' }}" href="{{ route('admin.demandes.index') }}">
                            <i class="bi bi-file-earmark-text"></i>Demandes de Stage
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/soutenances*') ? 'active' : '' }}" href="{{ route('admin.soutenances.index') }}">
                            <i class="bi bi-mic"></i>Soutenances
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <i class="bi bi-box-arrow-right"></i>Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- Contenu principal (inchangé) -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <main class="py-4">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>

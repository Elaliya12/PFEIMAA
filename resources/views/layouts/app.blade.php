<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tableau de Bord - @yield('title', 'Gestion de Stage')</title>
    
    <!-- Favicon -->
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    
    <!-- Preload des polices -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" as="style">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Styles personnalisés -->
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary-color: #f8fafc;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        .sidebar {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
        }
        
        .sidebar-hidden {
            transform: translateX(-100%);
        }
        
        .notification-badge {
            font-size: 0.65rem;
            min-width: 1.25rem;
            height: 1.25rem;
        }
        
        .dropdown-enter {
            opacity: 0;
            transform: translateY(-10px);
        }
        
        .dropdown-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 200ms, transform 200ms;
        }
        
        .dropdown-exit {
            opacity: 1;
        }
        
        .dropdown-exit-active {
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 200ms, transform 200ms;
        }
        
        /* Animation pour les notifications non lues */
        @keyframes pulse {
            0% { background-color: rgba(37, 99, 235, 0.1); }
            50% { background-color: rgba(37, 99, 235, 0.2); }
            100% { background-color: rgba(37, 99, 235, 0.1); }
        }
        
        .unread-notification {
            animation: pulse 2s infinite;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Barre de navigation -->
    <nav class="bg-blue-600 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo et titre -->
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <a href="{{ Auth::guard('etudiant')->check() ? route('etudiant.dashboard') : route('admin.dashboard') }}" class="text-xl font-bold tracking-tight">Gestion de Stage</a>
                </div>

                <!-- Menu principal -->
                <div class="hidden md:flex items-center space-x-1">
                    @if(Auth::guard('etudiant')->check())
                        <a href="{{ route('etudiant.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors {{ Route::is('etudiant.dashboard') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-tachometer-alt mr-1"></i> Tableau de Bord
                        </a>
                        <a href="{{ route('etudiant.demande') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors {{ Route::is('etudiant.demande*') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-file-alt mr-1"></i> Demandes
                        </a>
                        <a href="{{ route('etudiant.rapport') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors {{ Route::is('etudiant.rapport*') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-book mr-1"></i> Rapports
                        </a>
                        <a href="{{ route('etudiant.soutenance') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors {{ Route::is('etudiant.soutenance') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-chalkboard-teacher mr-1"></i> Soutenances
                        </a>
                        <a href="{{ route('etudiant.infos') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors {{ Route::is('etudiant.infos') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-user mr-1"></i> Profil
                        </a>
                    @elseif(Auth::guard('admin')->check())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors {{ Route::is('admin.dashboard') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-tachometer-alt mr-1"></i> Tableau de Bord
                        </a>
                        <a href="{{ route('admin.demandes.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors {{ Route::is('admin.demandes*') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-file-alt mr-1"></i> Demandes
                        </a>
                    @endif
                </div>

                <!-- Profil et déconnexion -->
                <div class="flex items-center space-x-4">
                    @auth
                        
                            
                            
                        <!-- Menu profil -->
                        <div class="relative ml-3">
                            <div class="flex items-center space-x-2 cursor-pointer" id="userMenuButton">
                                <span class="hidden md:inline text-sm font-medium">{{ Auth::guard('etudiant')->check() ? Auth::guard('etudiant')->user()->prenomEt : Auth::guard('admin')->user()->prenomAd }}</span>
                                <div class="h-8 w-8 rounded-full bg-blue-700 flex items-center justify-center text-white">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                            </div>
                            
                            <!-- Dropdown menu -->
                            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                                <a href="{{ Auth::guard('etudiant')->check() ? route('etudiant.infos') : '#' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user-cog mr-2"></i> Profil
                                </a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2"></i> Paramètres
                                </a>
                                <form action="{{ Auth::guard('etudiant')->check() ? route('etudiant.logout') : route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('etudiant.login') }}" class="px-3 py-1 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                            <i class="fas fa-sign-in-alt mr-1"></i> Connexion
                        </a>
                    @endauth
                    
                    <!-- Bouton menu mobile -->
                    <button id="menu-toggle" class="md:hidden p-1 rounded-md text-gray-200 hover:text-white hover:bg-blue-700 focus:outline-none transition-colors">
                        <span class="sr-only">Ouvrir le menu</span>
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Menu mobile (sidebar) -->
    <div id="mobile-menu" class="fixed inset-y-0 left-0 w-64 bg-blue-600 text-white transform sidebar-hidden md:hidden z-40 transition-transform duration-300 ease-in-out">
        <div class="flex justify-between items-center p-4 border-b border-blue-700">
            <span class="text-lg font-bold">Menu</span>
            <button id="menu-close" class="text-white focus:outline-none hover:bg-blue-700 p-1 rounded-md">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <nav class="flex flex-col p-4 space-y-1">
            @if(Auth::guard('etudiant')->check())
                <a href="{{ route('etudiant.dashboard') }}" class="px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center {{ Route::is('etudiant.dashboard') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3 w-5 text-center"></i> Tableau de Bord
                </a>
                <a href="{{ route('etudiant.demande') }}" class="px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center {{ Route::is('etudiant.demande*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-file-alt mr-3 w-5 text-center"></i> Demandes
                </a>
                <a href="{{ route('etudiant.rapport') }}" class="px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center {{ Route::is('etudiant.rapport*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-book mr-3 w-5 text-center"></i> Rapports
                </a>
                <a href="{{ route('etudiant.soutenance') }}" class="px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center {{ Route::is('etudiant.soutenance') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-chalkboard-teacher mr-3 w-5 text-center"></i> Soutenances
                </a>
                <a href="{{ route('etudiant.infos') }}" class="px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center {{ Route::is('etudiant.infos') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-user mr-3 w-5 text-center"></i> Profil
                </a>
                <form action="{{ route('etudiant.logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center text-left">
                        <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i> Déconnexion
                    </button>
                </form>
            @elseif(Auth::guard('admin')->check())
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center {{ Route::is('admin.dashboard') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3 w-5 text-center"></i> Tableau de Bord
                </a>
                <a href="{{ route('admin.demandes.index') }}" class="px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center {{ Route::is('admin.demandes*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-file-alt mr-3 w-5 text-center"></i> Demandes
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center text-left">
                        <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i> Déconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('etudiant.login') }}" class="px-3 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center">
                    <i class="fas fa-sign-in-alt mr-3 w-5 text-center"></i> Connexion
                </a>
            @endif
        </nav>
    </div>

    <!-- Overlay pour le menu mobile -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden"></div>

    <!-- Contenu principal -->
    <main class="min-h-screen pt-6 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Fil d'Ariane -->
            @hasSection('breadcrumbs')
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        @yield('breadcrumbs')
                    </ol>
                </nav>
            @endif
            
            <!-- Titre de la page -->
            @hasSection('page-title')
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">@yield('page-title')</h1>
                    @hasSection('page-description')
                        <p class="mt-1 text-sm text-gray-500">@yield('page-description')</p>
                    @endif
                </div>
            @endif
            
            <!-- Contenu -->
            @yield('content')
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="bg-gray-800 text-white py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:justify-between md:items-center">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <p class="text-sm">&copy; {{ date('Y') }} Gestion de Stage. Tous droits réservés.</p>
                    <p class="mt-2 text-sm font-mono text-gray-500 overflow-hidden whitespace-nowrap border-r-2 border-r-blue-500 inline-block" style="width: 0; animation: typing 3s steps(40) forwards, blink 0.7s infinite">
  Application développée par KAOUKAB Elaliya
</p>

<style>
  @keyframes typing {
    from { width: 0 }
    to { width: 100% }
  }
  @keyframes blink {
    from, to { border-color: transparent }
    50% { border-color: #3b82f6 }
  }
</style>
                </div>
                <div class="flex justify-center md:justify-end space-x-6">
                    <a href="#" class="text-gray-300 hover:text-white transition-colors">
                        <span class="sr-only">Mentions légales</span>
                        <i class="fas fa-balance-scale"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-white transition-colors">
                        <span class="sr-only">Confidentialité</span>
                        <i class="fas fa-lock"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-white transition-colors">
                        <span class="sr-only">Contact</span>
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    
    <!-- Alpine.js pour les interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.12.0/dist/cdn.min.js"></script>
    
    <!-- Scripts personnalisés -->
    <script>
        // Menu mobile
        const menuToggle = document.getElementById('menu-toggle');
        const menuClose = document.getElementById('menu-close');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileOverlay = document.getElementById('mobile-overlay');

        function toggleMobileMenu() {
            mobileMenu.classList.toggle('sidebar-hidden');
            mobileOverlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        menuToggle.addEventListener('click', toggleMobileMenu);
        menuClose.addEventListener('click', toggleMobileMenu);
        mobileOverlay.addEventListener('click', toggleMobileMenu);

        // Menu utilisateur
        const userMenuButton = document.getElementById('userMenuButton');
        const userDropdown = document.getElementById('userDropdown');

        userMenuButton.addEventListener('click', () => {
            userDropdown.classList.toggle('hidden');
        });

        // Notifications
        const notificationButton = document.getElementById('notificationButton');
        const notificationDropdown = document.getElementById('notificationDropdown');
        const markAllAsRead = document.getElementById('markAllAsRead');

        notificationButton.addEventListener('click', () => {
            notificationDropdown.classList.toggle('hidden');
        });

        // Fermer les dropdowns quand on clique ailleurs
        document.addEventListener('click', (event) => {
            if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
                userDropdown.classList.add('hidden');
            }
            
            if (!notificationButton.contains(event.target) && !notificationDropdown.contains(event.target)) {
                notificationDropdown.classList.add('hidden');
            }
        });

        // Marquer une notification comme lue quand on clique dessus
        document.querySelectorAll('[data-notification-id]').forEach(link => {
            link.addEventListener('click', async function(e) {
                const notificationId = this.getAttribute('data-notification-id');
                if (!this.classList.contains('unread-notification')) return;
                
                try {
                    await fetch(`/notifications/${notificationId}/mark-as-read`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                } catch (error) {
                    console.error('Error:', error);
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
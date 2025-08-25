<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Encadrant</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- In your layouts.encadrant.blade.php -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                        secondary: {
                            500: '#8b5cf6',
                            600: '#7c3aed',
                        },
                        dark: {
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .sidebar-item:hover .sidebar-icon {
            transform: translateX(3px);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .glow {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);
        }
        .avatar-initials {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        }
    </style>
</head>
<body class="h-full font-sans antialiased">
    <div class="min-h-full flex">
        <!-- Sidebar -->
        <div class="hidden md:flex md:w-64 md:flex-col bg-gradient-to-b from-dark-800 to-dark-900">
            <div class="flex min-h-0 flex-1 flex-col">
                <div class="flex h-16 flex-shrink-0 items-center px-4 bg-dark-700">
                    <h1 class="text-white text-xl font-bold">
                        <i class="fas fa-graduation-cap mr-2 text-primary-500"></i>
                        Gestion Stages
                    </h1>
                </div>
                <div class="flex flex-1 flex-col overflow-y-auto pt-5 pb-4">
                    <nav class="mt-5 flex-1 space-y-1 px-4">
                        <a href="{{ route('encadrant.dashboard') }}" 
                           class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg text-white bg-primary-700">
                            <i class="fas fa-tachometer-alt mr-3 text-primary-200 sidebar-icon transition-transform"></i>
                            Tableau de bord
                        </a>
                        <a href="{{ route('encadrant.etudiants.index') }}" 
                           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg text-gray-300 hover:text-white hover:bg-gray-800">
                            <i class="fas fa-users mr-3 text-gray-400 group-hover:text-primary-300 sidebar-icon transition-transform"></i>
                            Mes étudiants
                        </a>
                        <a href="{{ route('encadrant.rapports') }}" 
                           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg text-gray-300 hover:text-white hover:bg-gray-800">
                            <i class="fas fa-file-alt mr-3 text-gray-400 group-hover:text-primary-300 sidebar-icon transition-transform"></i>
                            Rapports
                        </a>
                        <a href="{{ route('encadrant.soutenances') }}" 
                           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg text-gray-300 hover:text-white hover:bg-gray-800">
                            <i class="fas fa-calendar-check mr-3 text-gray-400 group-hover:text-primary-300 sidebar-icon transition-transform"></i>
                            Soutenances
                        </a>
                        <a href="#" 
                           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg text-gray-300 hover:text-white hover:bg-gray-800">
                            <i class="fas fa-chart-line mr-3 text-gray-400 group-hover:text-primary-300 sidebar-icon transition-transform"></i>
                            Statistiques
                        </a>
                    </nav>
                </div>
                <div class="flex flex-shrink-0 p-4 border-t border-gray-700">
                    <div class="group block w-full flex-shrink-0">
                        <div class="flex items-center">
                            <div>
                                <div class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-primary-500">
                                    <span class="text-white font-medium">
                                        {{ substr(auth('encadrant')->user()->prenomEnc, 0, 1) }}{{ substr(auth('encadrant')->user()->nomEnc, 0, 1) }}
                                    </span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-white">
                                    {{ auth('encadrant')->user()->prenomEnc }} {{ auth('encadrant')->user()->nomEnc }}
                                </p>
                                <form action="{{ route('encadrant.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs font-medium text-gray-300 group-hover:text-white">
                                        Déconnexion <i class="fas fa-sign-out-alt ml-1"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile sidebar -->
        <div class="flex md:hidden">
            <!-- Mobile menu implementation would go here -->
        </div>

        <!-- Main content -->
        <div class="flex flex-1 flex-col overflow-hidden">
            <!-- Top navigation -->
            <div class="bg-white shadow-sm">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex items-center md:hidden">
                            <!-- Mobile menu button -->
                            <button type="button" class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500">
                                <i class="fas fa-bars"></i>
                            </button>
                        </div>
                        <div class="hidden md:ml-6 md:flex md:items-center md:space-x-4">
                            <!-- Search bar would go here -->
                        </div>
                        <div class="flex items-center">
                            <div class="hidden md:ml-4 md:flex md:flex-shrink-0 md:items-center">
                                <!-- Profile dropdown -->
                                <div class="relative ml-3">
                                    <div>
                                        <button type="button" class="flex rounded-full bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2" id="user-menu-button">
                                            <span class="sr-only">Open user menu</span>
                                            <div class="h-8 w-8 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-medium">
                                                {{ substr(auth('encadrant')->user()->prenomEnc, 0, 1) }}{{ substr(auth('encadrant')->user()->nomEnc, 0, 1) }}
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content area -->
            <main class="flex-1 overflow-y-auto bg-gray-50">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.10.3/cdn.js"></script>
    <script>
        // Animation for cards on load
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card-animate');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.remove('opacity-0');
                    card.classList.add('opacity-100');
                }, 100 * index);
            });
        });
    </script>
</body>
</html>
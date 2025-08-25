<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Faculté Polydisciplinaire de Sidi Bennour</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Plateforme officielle de gestion des stages et PFE de la Faculté Polydisciplinaire de Sidi Bennour">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            @apply text-gray-700 bg-gray-50;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            @apply font-semibold text-gray-800;
        }
        
        .title-font {
            font-family: 'Playfair Display', serif;
        }
        
        /* Animation classes */
        .animate-fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        
        .animate-slide-up {
            animation: slideUp 0.8s ease-in-out;
        }
        
        .animate-slide-right {
            animation: slideRight 0.8s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideRight {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(90deg, #1a3668 0%, #4a8fd9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            @apply bg-gray-100;
        }
        
        ::-webkit-scrollbar-thumb {
            @apply bg-blue-600 rounded-full;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            @apply bg-blue-700;
        }

        /* Dropdown styles */
        .dropdown-menu {
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
        }
        
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        /* Hero section overlay */
        .hero-overlay {
            background: rgba(0, 0, 0, 0.5);
            background: linear-gradient(90deg, rgba(26, 54, 104, 0.8) 0%, rgba(74, 143, 217, 0.7) 100%);
        }
        
        /* Card hover effect */
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        /* Section divider */
        .section-divider {
            height: 150px;
            background: linear-gradient(to bottom right, transparent 49%, white 50%), linear-gradient(90deg, #1a3668 0%, #4a8fd9 100%);
        }
    </style>
</head>
<body class="pt-20">
   <!-- Navigation -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-white shadow-sm backdrop-blur-sm bg-opacity-90 transition-all duration-300 border-b border-gray-100" style="height: 6rem"> <!-- ~80px -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl h-full">
        <div class="flex justify-between items-center h-full"> <!-- Utilisation de h-full -->
            <!-- Logo et nom de la faculté - Version avec hauteur augmentée -->
            <a href="#" class="flex items-center space-x-3 hover:opacity-90 transition-opacity">
                <!-- Conteneur logo adapté à la nouvelle hauteur -->
                <div class="h-[10rem] flex items-center"> <!-- ~56px -->
                    <img src="{{ asset('images/fpsb.png') }}" alt="Faculté Polydisciplinaire de Sidi Bennour" 
                         class="h-full w-auto object-contain max-w-[13rem]">
                </div>
                <div class="hidden md:block ml-2">
                    <h1 class="font-bold text-lg text-gray-800 leading-tight whitespace-nowrap">Faculté Polydisciplinaire</h1>
                    <p class="text-gray-500 text-xs md:text-sm">Sidi Bennour • Université Chouaïb Doukkali</p>
                </div>
            </a>
            <!-- Navigation desktop - Version améliorée -->
            <div class="hidden lg:flex items-center space-x-1">
                <a href="#" class="relative px-4 py-2 text-gray-700 hover:text-blue-700 font-medium group transition-colors duration-200">
                    <span class="relative">
                        Accueil
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-blue-700 transform scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300"></span>
                    </span>
                </a>
                
                <a href="#stages-pfe" class="relative px-4 py-2 text-gray-700 hover:text-blue-700 font-medium group transition-colors duration-200">
                    <span class="relative">
                        Stages/PFE
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-blue-700 transform scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300"></span>
                    </span>
                </a>
                
                <a href="#formations" class="relative px-4 py-2 text-gray-700 hover:text-blue-700 font-medium group transition-colors duration-200">
                    <span class="relative">
                        Formations
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-blue-700 transform scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300"></span>
                    </span>
                </a>
                
                <a href="#contact" class="relative px-4 py-2 text-gray-700 hover:text-blue-700 font-medium group transition-colors duration-200">
                    <span class="relative">
                        Contact
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-blue-700 transform scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300"></span>
                    </span>
                </a>
                
                <!-- Menu déroulant de connexion - Version améliorée -->
                <div class="relative dropdown ml-2">
                    <button class="flex items-center space-x-2 px-4 py-2 rounded-lg transition-all duration-200 hover:bg-gray-50 group">
                        <span class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700">
                            <i class="fas fa-user text-sm"></i>
                        </span>
                        <span class="text-gray-700 font-medium group-hover:text-blue-700">Connexion</span>
                    </button>
                    
                    <div class="dropdown-menu absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl z-50 border border-gray-100 divide-y divide-gray-100 overflow-hidden">
                        <div class="py-1">
                            <a href="{{ route('etudiant.login') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                <span class="w-6 text-center mr-3 text-blue-600">
                                    <i class="fas fa-user-graduate"></i>
                                </span>
                                <span>Espace Étudiant</span>
                            </a>
                            <a href="{{ route('encadrant.login') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                <span class="w-6 text-center mr-3 text-blue-600">
                                    <i class="fas fa-user-tie"></i>
                                </span>
                                <span>Espace Encadrant</span>
                            </a>
                        </div>
                        <div class="py-1">
                            <a href="{{ route('admin.login') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                <span class="w-6 text-center mr-3 text-blue-600">
                                    <i class="fas fa-user-shield"></i>
                                </span>
                                <span>Administration</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bouton menu mobile - Version améliorée -->
            <button class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none p-2 rounded-full hover:bg-gray-100 transition-colors" id="mobile-menu-button" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Menu mobile - Version améliorée -->
    <div class="lg:hidden hidden bg-white shadow-xl rounded-b-lg" id="mobile-menu">
        <div class="px-2 pt-2 pb-4 space-y-1">
            <a href="#" class="block px-4 py-3 rounded-lg text-blue-700 font-medium bg-blue-50">Accueil</a>
            <a href="#stages-pfe" class="block px-4 py-3 rounded-lg text-gray-700 hover:text-blue-700 hover:bg-blue-50 transition-colors">Stages/PFE</a>
            <a href="#formations" class="block px-4 py-3 rounded-lg text-gray-700 hover:text-blue-700 hover:bg-blue-50 transition-colors">Formations</a>
            <a href="#contact" class="block px-4 py-3 rounded-lg text-gray-700 hover:text-blue-700 hover:bg-blue-50 transition-colors">Contact</a>
        </div>
        
        <div class="border-t border-gray-100 px-2 pt-4 pb-2">
            <h3 class="px-4 mb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Accès membres</h3>
            <div class="space-y-1">
                <a href="{{ route('etudiant.login') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 hover:text-blue-700 hover:bg-blue-50 transition-colors">
                    <span class="w-6 text-center mr-3 text-blue-600">
                        <i class="fas fa-user-graduate text-sm"></i>
                    </span>
                    <span>Étudiants</span>
                </a>
                <a href="{{ route('encadrant.login') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 hover:text-blue-700 hover:bg-blue-50 transition-colors">
                    <span class="w-6 text-center mr-3 text-blue-600">
                        <i class="fas fa-user-tie text-sm"></i>
                    </span>
                    <span>Encadrants</span>
                </a>
                <a href="{{ route('admin.login') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 hover:text-blue-700 hover:bg-blue-50 transition-colors">
                    <span class="w-6 text-center mr-3 text-blue-600">
                        <i class="fas fa-user-shield text-sm"></i>
                    </span>
                    <span>Administration</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section - Version améliorée -->
<section class="relative bg-gray-900 overflow-hidden">
    <!-- Fond animé avec particules -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute inset-0 hero-overlay"></div>
        <!-- Particules animées -->
        <div class="particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
        <!-- Lignes de fond décoratives -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-1 h-full bg-white" style="transform: translateX(20vw);"></div>
            <div class="absolute top-0 left-0 w-1 h-full bg-white" style="transform: translateX(40vw);"></div>
            <div class="absolute top-0 left-0 w-1 h-full bg-white" style="transform: translateX(60vw);"></div>
            <div class="absolute top-0 left-0 w-1 h-full bg-white" style="transform: translateX(80vw);"></div>
        </div>
    </div>
    
    <!-- Contenu principal -->
    <div class="container mx-auto px-6 py-32 md:py-40 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
          <div class="flex justify-center mb-6">
    <div class="animate-bounce inline-block px-4 py-2 bg-blue-600 bg-opacity-30 rounded-full border border-blue-400 border-opacity-50 backdrop-blur-sm">
        <span class="text-sm font-semibold tracking-wider text-blue-100">Plateforme Officielle</span>
    </div>
</div>  
            <!-- Titre principal avec effet de découpe -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 title-font leading-tight animate-fade-in">
                <span class="gradient-text bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-blue-200">
                    Excellence Académique
                </span>
                <span class="block mt-2">et Innovation Pédagogique</span>
            </h1>
            
            <!-- Sous-titre avec animation de frappe -->
            <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto animate-slide-up" style="animation-delay: 0.3s;">
                <span class="typed-text">La plateforme officielle pour la gestion des stages et projets de fin d'études</span>
                <span class="cursor">|</span>
            </p>
            
            <!-- Boutons avec effets hover améliorés -->
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6 animate-slide-up" style="animation-delay: 0.6s;">
                <a href="{{ route('etudiant.login') }}" 
                   class="relative overflow-hidden group bg-white text-blue-700 hover:text-white px-8 py-4 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <span class="relative z-10">Accéder à la plateforme</span>
                    <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-blue-400 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                </a>
                
                <a href="#formations" 
                   class="relative overflow-hidden group border-2 border-white text-white hover:text-blue-700 px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1">
                    <span class="relative z-10">Découvrir nos formations</span>
                    <span class="absolute inset-0 bg-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                </a>
            </div>
            
            <!-- Statistiques animées -->
            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 animate-fade-in" style="animation-delay: 0.9s;">
                <div class="stat-item">
                    <div class="text-3xl md:text-4xl font-bold text-blue-300 mb-2 countup" data-target="1500">0</div>
                    <div class="text-sm text-blue-100 uppercase tracking-wider">Étudiants</div>
                </div>
                <div class="stat-item">
                    <div class="text-3xl md:text-4xl font-bold text-blue-300 mb-2 countup" data-target="120">0</div>
                    <div class="text-sm text-blue-100 uppercase tracking-wider">Encadrants</div>
                </div>
                <div class="stat-item">
                    <div class="text-3xl md:text-4xl font-bold text-blue-300 mb-2 countup" data-target="6">0</div>
                    <div class="text-sm text-blue-100 uppercase tracking-wider">Formations</div>
                </div>
                <div class="stat-item">
                    <div class="text-3xl md:text-4xl font-bold text-blue-300 mb-2 countup" data-target="500">0</div>
                    <div class="text-sm text-blue-100 uppercase tracking-wider">Entreprises</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Wave divider animé -->
    <div class="absolute -bottom-1 left-0 right-0 overflow-hidden transform rotate-180">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-20 md:h-28 wave-animation">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="fill-current text-blue-50"></path>
            <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="fill-current text-blue-50"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-blue-50"></path>
        </svg>
    </div>
    
    <!-- Flèche de défilement -->
    <a href="#stages-pfe" class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-20 animate-bounce-slow">
        <div class="w-10 h-10 rounded-full bg-white bg-opacity-20 flex items-center justify-center border border-white border-opacity-30 cursor-pointer hover:bg-opacity-30 transition-all duration-300">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </a>
</section>

<style>
    /* Animation des particules */
    .particles {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        overflow: hidden;
    }
    
    .particle {
        position: absolute;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        animation: float 15s infinite linear;
    }
    
    .particle:nth-child(1) {
        width: 5px;
        height: 5px;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }
    
    .particle:nth-child(2) {
        width: 3px;
        height: 3px;
        top: 60%;
        left: 25%;
        animation-delay: 2s;
    }
    
    .particle:nth-child(3) {
        width: 4px;
        height: 4px;
        top: 30%;
        left: 75%;
        animation-delay: 4s;
    }
    
    .particle:nth-child(4) {
        width: 6px;
        height: 6px;
        top: 70%;
        left: 50%;
        animation-delay: 6s;
    }
    
    .particle:nth-child(5) {
        width: 3px;
        height: 3px;
        top: 40%;
        left: 90%;
        animation-delay: 8s;
    }
    
    .particle:nth-child(6) {
        width: 4px;
        height: 4px;
        top: 80%;
        left: 15%;
        animation-delay: 10s;
    }
    
    .particle:nth-child(7) {
        width: 5px;
        height: 5px;
        top: 10%;
        left: 50%;
        animation-delay: 12s;
    }
    
    .particle:nth-child(8) {
        width: 3px;
        height: 3px;
        top: 50%;
        left: 80%;
        animation-delay: 14s;
    }
    
    .particle:nth-child(9) {
        width: 4px;
        height: 4px;
        top: 25%;
        left: 30%;
        animation-delay: 16s;
    }
    
    .particle:nth-child(10) {
        width: 6px;
        height: 6px;
        top: 65%;
        left: 65%;
        animation-delay: 18s;
    }
    
    @keyframes float {
        0% {
            transform: translateY(0) translateX(0);
            opacity: 1;
        }
        100% {
            transform: translateY(-100vh) translateX(100px);
            opacity: 0;
        }
    }
    
    /* Animation de la vague */
    .wave-animation {
        animation: wave 8s linear infinite;
    }
    
    @keyframes wave {
        0% {
            transform: translateX(0);
        }
        50% {
            transform: translateX(-50px);
        }
        100% {
            transform: translateX(0);
        }
    }
    
    /* Animation de bounce ralentie */
    .animate-bounce-slow {
        animation: bounce 3s infinite;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0) translateX(-50%);
        }
        40% {
            transform: translateY(-20px) translateX(-50%);
        }
        60% {
            transform: translateY(-10px) translateX(-50%);
        }
    }
    
    /* Animation de texte tapé */
    .typed-text {
        border-right: 2px solid rgba(255,255,255,0.75);
        animation: blink 0.7s infinite, typing 3s steps(40) 1s 1 normal both;
        white-space: nowrap;
        overflow: hidden;
        display: inline-block;
    }
    
    @keyframes typing {
        from { width: 0 }
        to { width: 100% }
    }
    
    @keyframes blink {
        from, to { border-color: transparent }
        50% { border-color: rgba(255,255,255,0.75) }
    }
    
    /* Animation des statistiques */
    .countup {
        transition: all 1s ease-out;
    }
    
    /* Effet de survol amélioré pour les boutons */
    .hover-effect {
        transition: all 0.3s ease;
    }
    
    .hover-effect:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    /* Overlay de dégradé amélioré */
    .hero-overlay {
        background: linear-gradient(135deg, rgba(26, 54, 104, 0.9) 0%, rgba(74, 143, 217, 0.8) 100%);
    }
</style>

<script>
    // Animation des compteurs
    document.addEventListener('DOMContentLoaded', function() {
        // Compteurs animés
        const counters = document.querySelectorAll('.countup');
        const speed = 200;
        
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const increment = target / speed;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 1);
            } else {
                counter.innerText = target;
            }
            
            function updateCount() {
                const count = +counter.innerText;
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target;
                }
            }
        });
        
        // Effet de texte tapé
        const typedTextSpan = document.querySelector(".typed-text");
        const cursorSpan = document.querySelector(".cursor");
        
        const textArray = ["La plateforme officielle pour la gestion des stages et projets de fin d'études", "Connectez-vous pour gérer votre stage ou PFE", "Faculté Polydisciplinaire de Sidi Bennour"];
        const typingDelay = 100;
        const erasingDelay = 50;
        const newTextDelay = 2000;
        let textArrayIndex = 0;
        let charIndex = 0;
        
        function type() {
            if (charIndex < textArray[textArrayIndex].length) {
                typedTextSpan.textContent += textArray[textArrayIndex].charAt(charIndex);
                charIndex++;
                setTimeout(type, typingDelay);
            } else {
                setTimeout(erase, newTextDelay);
            }
        }
        
        function erase() {
            if (charIndex > 0) {
                typedTextSpan.textContent = textArray[textArrayIndex].substring(0, charIndex-1);
                charIndex--;
                setTimeout(erase, erasingDelay);
            } else {
                textArrayIndex++;
                if (textArrayIndex >= textArray.length) textArrayIndex = 0;
                setTimeout(type, typingDelay + 1100);
            }
        }
        
        // Démarrer l'animation
        setTimeout(type, newTextDelay + 250);
    });
</script>
        
        <!-- Wave divider -->
        <div class="absolute -bottom-1 left-0 right-0 overflow-hidden">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-16">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="fill-current text-blue-50"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="fill-current text-blue-50"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-blue-50"></path>
            </svg>
        </div>
    </section>

     <!-- Features Section -->
    <section class="py-20 bg-white" id="stages-pfe">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 title-font">Gestion des Stages et PFE</h2>
                <div class="w-20 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="max-w-2xl mx-auto text-lg text-gray-600">
                    Une plateforme moderne et intuitive pour faciliter tout le processus de gestion des stages et projets de fin d'études
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all card-hover border border-gray-100 animate-slide-up" style="animation-delay: 0.1s">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-file-upload text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-center">Soumission Simplifiée</h3>
                    <p class="text-gray-600 text-center">
                        Déposez vos rapports de stage ou PFE via une interface intuitive et conviviale.
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all card-hover border border-gray-100 animate-slide-up" style="animation-delay: 0.2s">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-comments text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-center">Feedback en Temps Réel</h3>
                    <p class="text-gray-600 text-center">
                        Recevez des commentaires et orientations de vos encadrants rapidement.
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all card-hover border border-gray-100 animate-slide-up" style="animation-delay: 0.3s">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-tasks text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-center">Suivi des Projets</h3>
                    <p class="text-gray-600 text-center">
                        Visualisez l'avancement de votre projet avec des mises à jour automatiques.
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all card-hover border border-gray-100 animate-slide-up" style="animation-delay: 0.4s">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-check-double text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-center">Validation Numérique</h3>
                    <p class="text-gray-600 text-center">
                        Soumettez votre projet final pour évaluation et recevez votre certification.
                    </p>
                </div>
            </div>
            
            <div class="text-center mt-16">
                <a href="{{ route('etudiant.login') }}" class="inline-flex items-center px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors shadow-lg">
                    Commencer maintenant
                    <i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </section>
    
    <!-- About Section -->
    <section class="py-20 bg-gray-50">
        <div class="section-divider"></div>
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="lg:w-1/2 p-12 animate-slide-right">
                    <h2 class="text-3xl md:text-4xl font-bold mb-6 title-font">Notre Mission</h2>
                    <div class="w-20 h-1 bg-blue-600 mb-6"></div>
                    <p class="text-lg text-gray-600 mb-6">
                        La Faculté Polydisciplinaire de Sidi Bennour s'engage à fournir une éducation de qualité qui répond aux besoins du marché du travail tout en favorisant l'innovation et la recherche scientifique.
                    </p>
                    <p class="text-lg text-gray-600 mb-8">
                        Notre plateforme de gestion des stages et PFE a été conçue pour simplifier les processus administratifs et permettre aux étudiants de se concentrer sur l'essentiel : leur formation et leur avenir professionnel.
                    </p>
                    
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-3xl font-bold text-blue-600">6+</div>
                            <div class="text-gray-600 font-medium">Formations</div>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-3xl font-bold text-blue-600">50+</div>
                            <div class="text-gray-600 font-medium">Enseignants</div>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-3xl font-bold text-blue-600">1000+</div>
                            <div class="text-gray-600 font-medium">Étudiants</div>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2 h-full">
                    <div class="h-full bg-blue-600 flex items-center justify-center p-12">
                        <div class="text-white">
                            <h3 class="text-2xl font-bold mb-4 title-font">Nos Valeurs</h3>
                            <ul class="space-y-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle mt-1 mr-3"></i>
                                    <span>Excellence académique</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle mt-1 mr-3"></i>
                                    <span>Innovation pédagogique</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle mt-1 mr-3"></i>
                                    <span>Ouverture sur l'environnement socio-économique</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle mt-1 mr-3"></i>
                                    <span>Équité et égalité des chances</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle mt-1 mr-3"></i>
                                    <span>Développement durable</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <!-- Formations Section -->
    <section class="py-20 bg-white" id="formations">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 title-font">Nos Formations</h2>
                <div class="w-20 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="max-w-2xl mx-auto text-lg text-gray-600">
                    Des programmes académiques conçus pour répondre aux besoins du marché professionnel
                </p>
            </div>
            
            <!-- Informatique -->
            <div class="mb-16">
                <div class="flex flex-col md:flex-row items-center justify-between mb-8">
                    <h3 class="text-2xl font-semibold mb-4 md:mb-0">Filière Informatique Appliquée</h3>
                    <a href="#" class="text-blue-600 font-medium flex items-center">
                        Voir tous les parcours
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all card-hover border border-gray-100 animate-slide-up">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-laptop-code text-blue-600 text-xl"></i>
                            </div>
                            <h4 class="text-xl font-semibold mb-3">Développement Informatique</h4>
                            <p class="text-gray-600 mb-4">
                                Formation complète en conception et développement d'applications web et mobiles modernes.
                            </p>
                            <ul class="space-y-2 mb-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Programmation avancée</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Architecture logicielle</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Bases de données</span>
                                </li>
                            </ul>
                            <a href="#" class="text-blue-600 font-medium text-sm flex items-center">
                                Détails du programme
                                <i class="fas fa-chevron-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all card-hover border border-gray-100 animate-slide-up">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-network-wired text-blue-600 text-xl"></i>
                            </div>
                            <h4 class="text-xl font-semibold mb-3">Réseaux et Sécurité</h4>
                            <p class="text-gray-600 mb-4">
                                Expertise en administration réseau, cybersécurité et gestion des systèmes informatiques.
                            </p>
                            <ul class="space-y-2 mb-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Architecture réseau</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Sécurité des systèmes</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Cloud computing</span>
                                </li>
                            </ul>
                            <a href="#" class="text-blue-600 font-medium text-sm flex items-center">
                                Détails du programme
                                <i class="fas fa-chevron-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all card-hover border border-gray-100 animate-slide-up">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-brain text-blue-600 text-xl"></i>
                            </div>
                            <h4 class="text-xl font-semibold mb-3">Data Science & IA</h4>
                            <p class="text-gray-600 mb-4">
                                Maîtrise des technologies d'analyse de données massives et d'intelligence artificielle.
                            </p>
                            <ul class="space-y-2 mb-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Machine Learning</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Big Data</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Visualisation de données</span>
                                </li>
                            </ul>
                            <a href="#" class="text-blue-600 font-medium text-sm flex items-center">
                                Détails du programme
                                <i class="fas fa-chevron-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sciences de Gestion -->
            <div>
                <div class="flex flex-col md:flex-row items-center justify-between mb-8">
                    <h3 class="text-2xl font-semibold mb-4 md:mb-0">Filière Sciences de Gestion</h3>
                    <a href="#" class="text-blue-600 font-medium flex items-center">
                        Voir tous les parcours
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all card-hover border border-gray-100 animate-slide-up">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-store text-blue-600 text-xl"></i>
                            </div>
                            <h4 class="text-xl font-semibold mb-3">Gestion & E-commerce</h4>
                            <p class="text-gray-600 mb-4">
                                Stratégies de gestion d'entreprise et maîtrise des plateformes de commerce électronique.
                            </p>
                            <ul class="space-y-2 mb-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Marketing digital</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Gestion de projets</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Stratégie e-commerce</span>
                                </li>
                            </ul>
                            <a href="#" class="text-blue-600 font-medium text-sm flex items-center">
                                Détails du programme
                                <i class="fas fa-chevron-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all card-hover border border-gray-100 animate-slide-up">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                            </div>
                            <h4 class="text-xl font-semibold mb-3">Finance & Comptabilité</h4>
                            <p class="text-gray-600 mb-4">
                                Expertise en gestion financière, analyse comptable et contrôle de gestion.
                            </p>
                            <ul class="space-y-2 mb-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Analyse financière</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Comptabilité approfondie</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Audit et contrôle</span>
                                </li>
                            </ul>
                            <a href="#" class="text-blue-600 font-medium text-sm flex items-center">
                                Détails du programme
                                <i class="fas fa-chevron-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all card-hover border border-gray-100 animate-slide-up">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-bullseye text-blue-600 text-xl"></i>
                            </div>
                            <h4 class="text-xl font-semibold mb-3">Marketing Stratégique</h4>
                            <p class="text-gray-600 mb-4">
                                Maîtrise des outils et stratégies de marketing moderne et analyse de marché.
                            </p>
                            <ul class="space-y-2 mb-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Études de marché</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Stratégie digitale</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-500 text-xs mt-1 mr-2"></i>
                                    <span class="text-sm">Gestion de marque</span>
                                </li>
                            </ul>
                            <a href="#" class="text-blue-600 font-medium text-sm flex items-center">
                                Détails du programme
                                <i class="fas fa-chevron-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 <!-- Testimonials Section - Version améliorée -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 title-font">Témoignages</h2>
            <p class="max-w-2xl mx-auto text-lg text-blue-100">
                Ce que nos étudiants et encadrants disent de notre plateforme
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Témoignage 1 -->
            <div class="bg-white bg-opacity-10 p-6 rounded-xl backdrop-filter backdrop-blur-sm border border-blue-400 border-opacity-30 animate-fade-in hover:bg-opacity-20 transition-all duration-300">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold">Fatima Zahra</h4>
                        <p class="text-blue-200 text-sm">Étudiante en Informatique</p>
                    </div>
                </div>
                <p class="text-blue-100">
                    "La plateforme m'a grandement facilité la soumission et le suivi de mon PFE. L'interface est intuitive et les notifications m'ont permis de rester à jour."
                </p>
            </div>
            
            <!-- Témoignage 2 -->
            <div class="bg-white bg-opacity-10 p-6 rounded-xl backdrop-filter backdrop-blur-sm border border-blue-400 border-opacity-30 animate-fade-in hover:bg-opacity-20 transition-all duration-300" style="animation-delay: 0.2s">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold">Elaliya KAOUKAB</h4>
                        <p class="text-blue-200 text-sm">Étudiant en Informatique</p>
                    </div>
                </div>
                <p class="text-blue-100">
                    "Un outil indispensable pour tout étudiant. La communication avec les encadrants est fluide et le dépôt des documents se fait en quelques clics."
                </p>
            </div>
            
            <!-- Témoignage 3 -->
            <div class="bg-white bg-opacity-10 p-6 rounded-xl backdrop-filter backdrop-blur-sm border border-blue-400 border-opacity-30 animate-fade-in hover:bg-opacity-20 transition-all duration-300" style="animation-delay: 0.4s">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold">Prof LAHMIDI</h4>
                        <p class="text-blue-200 text-sm">Enseignant-Chercheur</p>
                    </div>
                </div>
                <p class="text-blue-100">
                    "En tant qu'encadrant, cette plateforme m'a permis de mieux suivre l'avancement des projets et de fournir un feedback rapide aux étudiants."
                </p>
            </div>
        </div>
    </div>
</section>
   <!-- Localisation Section -->
    <section class="py-16 bg-white" id="localisation">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-8 lg:mb-0 lg:pr-12 animate-slide-right">
 <h2 class="text-3xl md:text-4xl font-bold mb-6 title-font">Localisation</h2>
                     <h3 class="text-2xl font-semibold mb-4">Faculté Polydisciplinaire de Sidi Bennour</h3>
                    <p class="text-gray-600 mb-6">
                        Un campus moderne dédié à l'excellence académique et à la recherche, situé au cœur de la région.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <i class="fas fa-map-marker-alt text-blue-600 text-lg" aria-hidden="true"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-gray-700 font-medium">Adresse</p>
                                <p class="text-gray-600">Avenue Jabrane Khalil Jabrane, 24000 El Jadida, Maroc</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <i class="fas fa-phone text-blue-600 text-lg" aria-hidden="true"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-gray-700 font-medium">Téléphone</p>
                                <p class="text-gray-600">+212 5 23 34 56 78</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <i class="fas fa-envelope text-blue-600 text-lg" aria-hidden="true"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-gray-700 font-medium">Email</p>
                                <p class="text-gray-600">contact@fpsb.ac.ma</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <i class="fas fa-clock text-blue-600 text-lg" aria-hidden="true"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-gray-700 font-medium">Horaires</p>
                                <p class="text-gray-600">8h30 - 18h30 (Lundi - Vendredi)</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2 rounded-xl overflow-hidden shadow-xl h-96 animate-slide-up">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3337.5093955949005!2d-8.490230525027316!3d33.22695587347878!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda91fb37ef7ab1b%3A0x8d4708c9742b4b1a!2sFacult%C3%A9%20Polydisciplinaire%20de%20Sidi%20Bennour!5e0!3m2!1sfr!2sma!4v1745691520569!5m2!1sfr!2sma"
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        title="Carte de localisation de la Faculté"
                        aria-label="Carte montrant l'emplacement de la Faculté Polydisciplinaire de Sidi Bennour"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white pt-16 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-xl font-semibold mb-4 title-font">Faculté Polydisciplinaire</h3>
                    <p class="text-gray-400 mb-4">
                        Université Chouaïb Doukkali<br>
                        Avenue Jabrane Khalil Jabrane<br>
                        24000 El Jadida, Maroc
                    </p>
                    <p class="text-gray-400">
                        <i class="fas fa-phone mr-2"></i> +212 5 23 34 56 78
                    </p>
                </div>
                
                <div>
                    <h3 class="text-xl font-semibold mb-4">Liens Utiles</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Accueil</a></li>
                        <li><a href="#stages-pfe" class="text-gray-400 hover:text-white transition-colors">Stages/PFE</a></li>
                        <li><a href="#formations" class="text-gray-400 hover:text-white transition-colors">Formations</a></li>
                        <li><a href="#localisation" class="text-gray-400 hover:text-white transition-colors">Localisation</a></li>
                        <li><a href="{{ route('etudiant.login') }}" class="text-gray-400 hover:text-white transition-colors">Connexion</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-semibold mb-4">Ressources</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Guide des stages</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Modèles de rapports</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Calendrier académique</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">FAQ</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-semibold mb-4">Suivez-nous</h3>
                    <div class="flex space-x-4 mb-4">
                        <a href="https://www.facebook.com/search/top?q=facult%C3%A9%20polydisciplinaire%20sidi%20bennour" target="_blank" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-white hover:bg-blue-600 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com" target="_blank" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-white hover:bg-blue-400 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.instagram.com" target="_blank" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-white hover:bg-pink-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.linkedin.com" target="_blank" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-white hover:bg-blue-700 transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                    
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Faculté Polydisciplinaire de Sidi Bennour. Tous droits réservés.</p>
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
        </div>
    </footer>

    <!-- Back to top button -->
    <button id="back-to-top" class="fixed bottom-8 right-8 w-12 h-12 bg-blue-600 text-white rounded-full shadow-lg flex items-center justify-center opacity-0 invisible transition-all duration-300">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('menu-icon');
            
            menu.classList.toggle('hidden');
            
            if (menu.classList.contains('hidden')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        });
        
        // Back to top button
        const backToTopButton = document.getElementById('back-to-top');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('opacity-0', 'invisible');
                backToTopButton.classList.add('opacity-100', 'visible');
            } else {
                backToTopButton.classList.remove('opacity-100', 'visible');
                backToTopButton.classList.add('opacity-0', 'invisible');
            }
        });
        
        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    const mobileMenu = document.getElementById('mobile-menu');
                    if (!mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.add('hidden');
                        document.getElementById('menu-icon').classList.remove('fa-times');
                        document.getElementById('menu-icon').classList.add('fa-bars');
                    }
                }
            });
        });
        
        // Animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.animate-slide-up, .animate-slide-right, .animate-fade-in');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if (elementPosition < screenPosition) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0) translateX(0)';
                }
            });
        }
        
        // Set initial state for animated elements
        document.querySelectorAll('.animate-slide-up').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        });
        
        document.querySelectorAll('.animate-slide-right').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(-20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        });
        
        document.querySelectorAll('.animate-fade-in').forEach(el => {
            el.style.opacity = '0';
            el.style.transition = 'opacity 0.6s ease';
        });
        
        // Trigger on load and scroll
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
    </script>
</body>
</html>
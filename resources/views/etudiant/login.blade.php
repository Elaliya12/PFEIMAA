<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portail PFEIMA - Faculté Polydisciplinaire de Safi">
  <title>Portail PFEIMA - Faculté Polydisciplinaire de Safi</title>
  
  <!-- Favicon -->
  <link rel="icon" href="{{ asset('images/fpsb.png') }}" type="image/png">
  
  <!-- CSS Libraries -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  
  <style>
    :root {
      --primary-color: #3b82f6; /* Bleu clair vif */
      --primary-dark: #2563eb;
      --secondary-color: #10b981; /* Vert turquoise */
      --secondary-dark: #059669;
      --dark-bg:rgb(56, 82, 121); /* Fond bleu-gris */
      --darker-bg:rgb(92, 110, 151);
      --light-text: rgba(255, 255, 255, 0.95);
      --light-text-secondary: rgba(255, 255, 255, 0.7);
    }
    
    body {
      font-family: 'Inter', sans-serif;
      background-image: linear-gradient(rgba(40, 83, 116, 0.95), rgba(15, 22, 39, 0.38)), 
                      url('{{ asset('images/lafac.jpeg') }}');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
      padding: 0.5rem;
      color: var(--light-text);
      line-height: 1.5;
    }

    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      padding: 0.75rem 1.5rem;
      background: var(--dark-bg);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
    }
    
    .navbar.scrolled {
      padding: 0.5rem 1.5rem;
      background: var(--darker-bg);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
    }

    .main-container {
      display: flex;
      width: 100%;
      max-width: 900px;
      min-height: 600px;
      background: rgba(30, 41, 59, 0.6);
      backdrop-filter: blur(12px);
      border-radius: 0.75rem;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      animation: fadeInUp 0.6s ease-out;
      margin-top: 4rem;
    }

    .left-section {
      width: 40%;
      padding: 2rem;
      background: rgba(30, 41, 59, 0.4);
      border-right: 1px solid rgba(255, 255, 255, 0.1);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      position: relative;
    }
    
    .left-section::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
      z-index: -1;
      animation: pulse 15s infinite alternate;
    }

    .right-section {
      width: 60%;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      overflow-y: auto;
    }

    .form-container {
      background: rgba(30, 41, 59, 0.5);
      backdrop-filter: blur(10px);
      border-radius: 0.75rem;
      padding: 1.75rem;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
    }
    
    .form-container.active {
      transform: translateY(0) scale(1);
      opacity: 1;
    }
    
    .form-container.hidden {
      position: absolute;
      opacity: 0;
      transform: translateY(20px) scale(0.95);
      pointer-events: none;
    }

    .form-group {
      position: relative;
      margin-bottom: 1.25rem;
    }
    
    .form-input, .form-select {
      width: 100%;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 0.375rem;
      padding: 1rem 0.75rem 0.5rem;
      background: rgba(30, 41, 59, 0.4);
      transition: all 0.3s ease;
      font-size: 0.9rem;
      color: var(--light-text);
    }
    
    .form-input::placeholder {
      color: transparent;
    }
    
    .form-input:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
      outline: none;
      background: rgba(30, 41, 59, 0.6);
    }
    
    .form-label {
      position: absolute;
      top: 0.75rem;
      left: 0.75rem;
      color: var(--light-text-secondary);
      font-size: 0.8rem;
      transition: all 0.2s ease;
      pointer-events: none;
      padding: 0 0.2rem;
    }
    
    .form-input:focus + .form-label,
    .form-input:not(:placeholder-shown) + .form-label,
    .form-select:focus + .form-label,
    .form-select:not([value=""]) + .form-label {
      top: -0.5rem;
      left: 0.6rem;
      font-size: 0.7rem;
      color: var(--light-text);
      background: var(--dark-bg);
    }

    .btn {
      font-weight: 600;
      padding: 0.75rem 1.5rem;
      border-radius: 0.375rem;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      width: 100%;
      text-align: center;
      display: inline-block;
      font-size: 0.95rem;
    }
    
    .btn-primary {
      background: var(--primary-color);
      color: white;
      box-shadow: 0 2px 8px rgba(59, 130, 246, 0.4);
    }
    
    .btn-primary:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.5);
    }
    
    .btn-secondary {
      background: var(--secondary-color);
      color: white;
      box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
    }
    
    .btn-secondary:hover {
      background: var(--secondary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.5);
    }

    .logo-container {
      width: 120px;
      height: 120px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
      margin-bottom: 2rem;
    }
    
    .logo-container:hover {
      transform: scale(1.03);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    
    .divider {
      height: 1px;
      width: 80px;
      background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.3), transparent);
      margin: 1.5rem auto;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes pulse {
      0% { transform: scale(1); opacity: 0.3; }
      100% { transform: scale(1.1); opacity: 0.5; }
    }
    
    .animate-delay-1 { animation-delay: 0.1s; }
    .animate-delay-2 { animation-delay: 0.2s; }

    /* Responsive Design */
    @media (max-width: 1024px) {
      .main-container {
        flex-direction: column;
        min-height: auto;
        margin-top: 5rem;
      }
      
      .left-section, .right-section {
        width: 100%;
        padding: 1.75rem;
      }
      
      .left-section {
        border-right: none;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      }
    }
    
    @media (max-width: 640px) {
      .navbar {
        padding: 0.5rem 1rem;
      }
      
      .main-container {
        margin-top: 4rem;
        border-radius: 0.5rem;
      }
      
      .form-container {
        padding: 1.25rem;
      }
      
      .logo-container {
        width: 100px;
        height: 100px;
        margin-bottom: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <!-- Navigation Bar -->
  <nav class="navbar" id="navbar">
    <div class="flex items-center space-x-3">
      <img src="{{ asset('images/fpsb.png') }}" alt="Logo Faculté Polydisciplinaire" 
           class="w-12 h-auto max-h-16 object-contain">
      <span class="text-white font-semibold text-base md:text-lg">Faculté Polydisciplinaire</span>
    </div>

    <a href="{{ route('home') }}" class="text-white hover:text-blue-300 transition-colors flex items-center space-x-2">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
      </svg>
      <span class="hidden sm:inline text-sm">Accueil</span>
    </a>
  </nav>

  <!-- Main Container -->
  <div class="main-container">
    <!-- Left Section - Branding -->
    <div class="left-section">
      <div class="logo-container animate__animated animate__fadeIn">
        <img src="{{ asset('images/fpsb.png') }}" alt="Logo Faculté" class="w-20 h-20 object-contain">
      </div>
      
      <h1 class="text-3xl font-bold mb-4 font-sans tracking-tight text-center">
        <span class="text-white">Bienvenue à la</span><br>
        <span class="text-blue-300">Faculté Polydisciplinaire</span>
      </h1>
      
      <div class="divider animate__animated animate__fadeIn animate-delay-1"></div>
      
      <p class="text-white/80 text-center mb-6 text-base animate__animated animate__fadeIn animate-delay-2">
        Portail de gestion des Projets de Fin d'Études et Stages
      </p>
      
      <img src="https://cdn-icons-png.flaticon.com/512/15908/15908265.png" 
           alt="Étudiants travaillant ensemble" 
           class="w-24 mx-auto animate__animated animate__fadeIn animate-delay-2"
           style="filter: brightness(0) invert(1) sepia(1) hue-rotate(190deg) saturate(3); opacity: 0.8;">
    </div>

    <!-- Right Section - Forms -->
    <div class="right-section">
      <!-- Login Form -->
      <div id="loginForm" class="form-container active">
        <div class="border-l-4 border-blue-400 pl-3 mb-6">
          <h2 class="text-xl font-bold text-white">Connexion</h2>
          <p class="text-blue-300 text-sm">Accéder à votre espace étudiant</p>
        </div>
        
        <form method="POST" action="{{ route('etudiant.login.submit') }}" class="space-y-5">
          @csrf
          
          @if ($errors->any())
            <div class="p-3 bg-red-900/30 border border-red-600/50 text-red-100 rounded-lg text-sm animate__animated animate__fadeIn">
              @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
              @endforeach
            </div>
          @endif
          
          <div class="form-group animate__animated animate__fadeInUp">
            <input type="email" name="emailEt" id="emailEt" class="form-input" placeholder=" " value="{{ old('emailEt') }}" required autocomplete="email">
            <label for="emailEt" class="form-label">Adresse email universitaire</label>
            @error('emailEt')
              <span class="error-message text-red-300 text-xs mt-1 block">{{ $message }}</span>
            @enderror
          </div>
          
          <div class="form-group animate__animated animate__fadeInUp">
            <input type="password" name="motDePasseEt" id="motDePasse" class="form-input" placeholder=" " required autocomplete="current-password">
            <label for="motDePasse">Mot de passe</label>
            @error('motDePasseEt')
              <span class="error-message text-red-300 text-xs mt-1 block">{{ $message }}</span>
            @enderror
          </div>
          
          <div class="flex items-center justify-between animate__animated animate__fadeInUp text-sm">
            <label class="flex items-center text-white/70">
              <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-400 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
              <span class="ml-2">Se souvenir de moi</span>
            </label>
            
            <a href="#" class="text-blue-300 hover:text-white transition-colors">
              Mot de passe oublié ?
            </a>
          </div>
          
          @if (session('success'))
            <div class="p-3 bg-green-900/30 border border-green-600/50 text-green-100 rounded-lg text-sm animate__animated animate__fadeIn">
              {{ session('success') }}
            </div>
          @endif
          
          @if (session('error'))
            <div class="p-3 bg-red-900/30 border border-red-600/50 text-red-100 rounded-lg text-sm animate__animated animate__fadeIn">
              {{ session('error') }}
            </div>
          @endif
          
          <button type="submit" class="btn btn-primary animate__animated animate__fadeInUp">
            Se connecter
          </button>
        </form>
      </div>
    </div>
  </div>

  <script>
    function toggleForms() {
      const loginForm = document.getElementById('loginForm');
      loginForm.classList.toggle('active');
      loginForm.classList.toggle('hidden');
      document.querySelector('.right-section').scrollTop = 0;
    }
    
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 10) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
    
    document.addEventListener('DOMContentLoaded', function() {
      const forms = document.querySelectorAll('.form-container');
      
      forms.forEach(form => {
        form.addEventListener('transitionend', function() {
          if (this.classList.contains('active')) {
            const firstInput = this.querySelector('input, select');
            if (firstInput) firstInput.focus();
          }
        });
      });
    });
  </script>
</body>
</html>
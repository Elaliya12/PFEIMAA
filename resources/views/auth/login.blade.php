@extends('layouts.login-layout')

@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portail de Connexion - Faculté Polydisciplinaire de Sidi Bennour">
  <title>Connexion | FPSB</title>
  
  <!-- Favicon -->
  <link rel="icon" href="{{ asset('images/fpsb.png') }}" type="image/png">
  
  <!-- CSS Libraries -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {
              50: '#f0f9ff',
              100: '#e0f2fe',
              200: '#bae6fd',
              300: '#7dd3fc',
              400: '#38bdf8',
              500: '#0ea5e9',
              600: '#0284c7',
              700: '#0369a1',
              800: '#075985',
              900: '#0c4a6e',
            },
            dark: {
              900: '#0f172a',
              800: '#1e293b',
              700: '#334155',
              600: '#475569',
            }
          },
          fontFamily: {
            sans: ['"Inter"', 'system-ui', 'sans-serif'],
          },
          animation: {
            'float': 'float 6s ease-in-out infinite',
            'fade-in': 'fadeIn 0.5s ease-out',
            'fade-in-up': 'fadeInUp 0.6s ease-out',
            'gradient-x': 'gradientX 15s ease infinite',
            'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite'
          },
          keyframes: {
            float: {
              '0%, 100%': { transform: 'translateY(0)' },
              '50%': { transform: 'translateY(-10px)' },
            },
            fadeIn: {
              '0%': { opacity: '0' },
              '100%': { opacity: '1' },
            },
            fadeInUp: {
              '0%': { opacity: '0', transform: 'translateY(20px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            },
            gradientX: {
              '0%, 100%': { 'background-position': '0% 50%' },
              '50%': { 'background-position': '100% 50%' },
            }
          },
          backgroundImage: {
            'univ-pattern': "url('{{ asset('images/lafac.jpeg') }}')",
            'glass-pattern': "linear-gradient(to right bottom, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05))",
            'blue-gradient': "linear-gradient(to right, #0ea5e9, #38bdf8)"
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('{{ asset('images/lafac.jpeg') }}');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      filter: brightness(0.4) contrast(1.2);
      z-index: -2;
    }
    
    body::after {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(50, 66, 85, 0.9) 0%, rgba(6, 78, 110, 0.8) 100%);
      z-index: -1;
    }
    
    .glass-card {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.36);
    }
    
    .glass-panel {
      background: rgba(15, 23, 42, 0.7);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    
    .input-focus-effect:focus {
      box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.3);
    }
    
    .wave-pattern {
      background-image: radial-gradient(circle at 10% 20%, rgba(50, 96, 117, 0.1) 0%, transparent 20%),
                      radial-gradient(circle at 90% 80%, rgba(65, 86, 95, 0.1) 0%, transparent 20%);
    }
  </style>
</head>
<body class="font-sans min-h-screen flex items-center justify-center p-4">
  <!-- Main Container -->
  <div class="w-full max-w-6xl glass-card rounded-2xl overflow-hidden animate-fade-in">
    <div class="flex flex-col md:flex-row min-h-[600px]">
      <!-- Left Panel - Branding -->
      <div class="md:w-2/5 p-8 flex flex-col items-center justify-center relative overflow-hidden bg-gradient-to-br from-primary-500/10 to-primary-700/10 wave-pattern">
        <!-- Animated background elements -->
        <div class="absolute -top-20 -left-20 w-40 h-40 rounded-full bg-primary-400/10 blur-xl animate-float"></div>
        <div class="absolute -bottom-20 -right-20 w-60 h-60 rounded-full bg-primary-600/10 blur-xl animate-float" style="animation-delay: 2s"></div>
        
        <!-- Logo -->
        <div class="relative z-10 w-32 h-32 bg-white/10 rounded-2xl flex items-center justify-center border border-white/20 shadow-lg mb-8 animate-float">
          <img src="{{ asset('images/fpsb.png') }}" alt="Logo FPSB" class="w-20 h-20 object-contain">
        </div>
        
        <!-- Content -->
        <div class="relative z-10 text-center space-y-4">
          <div class="text-4xl font-bold text-white">
            <span class="block">Portail</span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-primary-600">FPSB</span>
          </div>
          
          <div class="h-px w-16 bg-gradient-to-r from-transparent via-white/50 to-transparent mx-auto my-4"></div>
          
          <p class="text-white/80 text-sm max-w-xs">
            Système de gestion des PFE et Stages pour la Faculté Polydisciplinaire de Sidi Bennour
          </p>
          
          <!-- Security badge -->
          <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/5 border border-white/10 mt-6 backdrop-blur-sm">
            <div class="w-3 h-3 rounded-full bg-blue-400 mr-2 animate-pulse-slow"></div>
            <span class="text-xs font-medium text-white/80">Connexion sécurisée</span>
          </div>
        </div>
        
        <!-- Decorative icon -->
        <div class="absolute bottom-8 right-8 text-white/10 text-6xl">
          <i class="fas fa-university"></i>
        </div>
      </div>
      
      <!-- Right Panel - Login Form -->
      <div class="md:w-3/5 p-8 md:p-12 flex flex-col justify-center glass-panel">
        <!-- Form header -->
        <div class="mb-8">
          <h2 class="text-2xl font-bold text-white flex items-center">
            <span class="w-1 h-8 bg-primary-500 rounded-full mr-3"></span>
            Connexion
          </h2>
          <p class="text-white/60 text-sm mt-2">Sélectionnez votre rôle et entrez vos identifiants</p>
        </div>
        
        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
          @csrf
          
          <!-- Error messages -->
          @if ($errors->any())
            <div class="p-4 bg-red-900/30 border border-red-700 rounded-lg animate-fade-in">
              <div class="flex items-center">
                <div class="p-2 rounded-full bg-red-500/20 mr-3">
                  <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div>
                  <h4 class="font-medium text-red-100">Erreur d'authentification</h4>
                  <ul class="text-xs text-red-200 mt-1 space-y-1">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
          @endif
          
          @if (session('error'))
            <div class="p-4 bg-red-900/30 border border-red-700 rounded-lg animate-fade-in">
              <div class="flex items-center">
                <div class="p-2 rounded-full bg-red-500/20 mr-3">
                  <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div>
                  <h4 class="font-medium text-red-100">Erreur</h4>
                  <p class="text-xs text-red-200 mt-1">{{ session('error') }}</p>
                </div>
              </div>
            </div>
          @endif
          
          <!-- Role selector -->
          <div class="space-y-2 animate-fade-in-up">
            <label for="role" class="text-sm font-medium text-white/80">Type d'utilisateur</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-white/40">
                <i class="fas fa-user"></i>
              </div>
              <select 
                name="role" 
                id="role" 
                class="w-full pl-10 pr-4 py-3 bg-dark-700/50 border border-white/10 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all input-focus-effect"
                required>
                <option value="" disabled selected>Sélectionnez votre rôle</option>
                <option value="admin">Administrateur</option>
                <option value="student">Étudiant</option>
                <option value="supervisor">Encadrant</option>
              </select>
            </div>
          </div>
          
          <!-- Email field -->
          <div class="space-y-2 animate-fade-in-up">
            <label for="email" class="text-sm font-medium text-white/80">Email</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-white/40">
                <i class="fas fa-envelope"></i>
              </div>
              <input 
                type="email" 
                name="email" 
                id="email" 
                value="{{ old('email') }}"
                class="w-full pl-10 pr-4 py-3 bg-dark-700/50 border border-white/10 rounded-lg text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all input-focus-effect"
                placeholder="Entrez votre email"
                required
                autocomplete="email"
                autofocus>
            </div>
            <p id="email-hint" class="text-xs text-white/60 hidden">
              - Administrateur : admin@ucd.ac.ma<br>
              - Étudiant : nomcomplet@gmail.com<br>
              - Encadrant : email@ucd.ac.ma
            </p>
            @error('email')
              <p class="text-xs text-red-400">{{ $message }}</p>
            @enderror
          </div>
          
          <!-- Password field -->
          <div class="space-y-2 animate-fade-in-up" style="animation-delay: 0.1s">
            <label for="password" class="text-sm font-medium text-white/80">Mot de passe</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-white/40">
                <i class="fas fa-lock"></i>
              </div>
              <input 
                type="password" 
                name="password" 
                id="password" 
                class="w-full pl-10 pr-12 py-3 bg-dark-700/50 border border-white/10 rounded-lg text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all input-focus-effect"
                placeholder="••••••••"
                required>
              <button 
                type="button" 
                id="togglePassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-white/40 hover:text-primary-400 transition-colors">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <p id="password-hint" class="text-xs text-white/60 hidden">
              Pour les étudiants, utilisez votre CNE suivi de @ (ex. : 123456@)
            </p>
            @error('password')
              <p class="text-xs text-red-400">{{ $message }}</p>
            @enderror
          </div>
          
          <!-- Remember me & Forgot password -->
          <div class="flex items-center justify-between animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="flex items-center">
              <input 
                type="checkbox" 
                name="remember" 
                id="remember"
                {{ old('remember') ? 'checked' : '' }}
                class="h-4 w-4 text-primary-500 focus:ring-primary-400 border-dark-600 rounded bg-dark-700/50">
              <label for="remember" class="ml-2 text-sm text-white/70">Se souvenir de moi</label>
            </div>
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" class="text-sm text-primary-400 hover:text-primary-300 transition-colors">
                Mot de passe oublié ?
              </a>
            @endif
          </div>
          
          <!-- Submit button -->
          <button 
            type="submit" 
            class="w-full py-3 px-4 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 rounded-lg font-medium text-white shadow-lg hover:shadow-primary-500/20 transition-all duration-300 animate-fade-in-up group relative overflow-hidden" 
            style="animation-delay: 0.3s">
            <span class="absolute inset-0 bg-gradient-to-r from-primary-400/30 to-primary-600/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
            <span class="relative z-10 flex items-center justify-center">
              <i class="fas fa-sign-in-alt mr-2 transition-transform group-hover:translate-x-1"></i> 
              <span class="group-hover:translate-x-0.5 transition-transform">Se connecter</span>
            </span>
          </button>
        </form>
        
        <!-- Footer -->
        <div class="mt-8 pt-6 border-t border-white/10 flex items-center justify-between animate-fade-in-up" style="animation-delay: 0.4s">
          <div class="text-xs text-white/50">
            <i class="fas fa-shield-alt mr-1"></i> Sécurité maximale - v{{ config('app.version', '1.0.0') }}
          </div>
          <a href="{{ route('home') }}" class="text-xs text-white/70 hover:text-primary-400 transition-colors">
            <i class="fas fa-arrow-left mr-1"></i> Retour à l'accueil
          </a>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const icon = this.querySelector('i');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    });

    // Update email and password hints based on role
    document.getElementById('role').addEventListener('change', function() {
      const role = this.value;
      const emailHint = document.getElementById('email-hint');
      const passwordHint = document.getElementById('password-hint');
      const emailInput = document.getElementById('email');

      if (role) {
        emailHint.classList.remove('hidden');
        if (role === 'student') {
          emailInput.placeholder = 'nomcomplet@gmail.com';
          passwordHint.classList.remove('hidden');
        } else if (role === 'admin') {
          emailInput.placeholder = 'admin@ucd.ac.ma';
          passwordHint.classList.add('hidden');
        } else if (role === 'supervisor') {
          emailInput.placeholder = 'nom@ucd.ac.ma';
          passwordHint.classList.add('hidden');
        }
      } else {
        emailHint.classList.add('hidden');
        passwordHint.classList.add('hidden');
        emailInput.placeholder = 'Entrez votre email';
      }
    });

    // Add focus styles to inputs
    document.querySelectorAll('input, select').forEach(input => {
      input.addEventListener('focus', function() {
        const icon = this.parentElement.querySelector('i');
        if (icon) {
          icon.classList.add('text-primary-400');
          icon.classList.remove('text-white/40');
        }
        this.classList.add('input-focus-effect');
      });
      
      input.addEventListener('blur', function() {
        const icon = this.parentElement.querySelector('i');
        if (icon && !this.value) {
          icon.classList.remove('text-primary-400');
          icon.classList.add('text-white/40');
        }
        this.classList.remove('input-focus-effect');
      });
    });
  </script>
</body>
</html>
@endsection
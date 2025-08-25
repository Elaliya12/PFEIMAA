@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- En-tête avec bouton retour -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                <i class="bi bi-{{ $type === 'administrateur' ? 'person-gear' : ($type === 'etudiant' ? 'person-vcard' : 'person-badge') }} mr-2"></i>
                {{ $isEdit ? 'Modifier' : 'Ajouter' }} {{ $type === 'administrateur' ? 'Administrateur' : ($type === 'etudiant' ? 'Étudiant' : 'Encadrant') }}
            </h2>
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-2">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-white">
                            <i class="bi bi-house-door mr-2"></i>
                            Tableau de bord
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="bi bi-chevron-right text-gray-400"></i>
                            <a href="{{ route('admin.users.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 md:ml-2 dark:text-gray-400 dark:hover:text-white">Utilisateurs</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="bi bi-chevron-right text-gray-400"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">{{ $isEdit ? 'Modifier' : 'Créer' }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <i class="bi bi-arrow-left mr-2"></i> Retour
        </a>
    </div>

    <!-- Affichage des erreurs générales -->
    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="bi bi-exclamation-triangle-fill h-5 w-5 text-red-500"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">Erreurs de validation</h3>
                <div class="mt-2 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700">
        <!-- En-tête de la carte -->
        <div class="px-6 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
            <h3 class="text-lg font-semibold flex items-center">
                <i class="bi bi-person-lines-fill mr-2"></i>
                Informations {{ $type === 'administrateur' ? 'administrateur' : ($type === 'etudiant' ? 'étudiant' : 'encadrant') }}
            </h3>
        </div>

        <!-- Corps de la carte -->
        <div class="p-6 bg-gray-50 dark:bg-gray-700">
            <form action="{{ $isEdit ? route('admin.users.update', ['type' => $type, 'id' => $user->id ?? 0]) : route('admin.users.store', ['type' => $type]) }}" 
                  method="POST" 
                  class="space-y-6" 
                  enctype="multipart/form-data">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Colonne des champs communs -->
                    <div class="space-y-6">
                        <!-- Section commune -->
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                            <h4 class="text-md font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-600 flex items-center">
                                <i class="bi bi-person-fill mr-2 text-indigo-600 dark:text-indigo-400"></i>Informations personnelles
                            </h4>
                            
                            <!-- Champ Nom -->
                            <div class="mb-4">
                                <label for="nom" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nom <span class="text-red-500">*</span></label>
                                <input type="text" id="nom" name="nom" 
                                       value="{{ old('nom', $user->nomAd ?? $user->nomEt ?? $user->nomEnc ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('nom') border-red-500 @enderror"
                                       placeholder="Entrez le nom" required>
                                @error('nom')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Champ Prénom -->
                            <div class="mb-4">
                                <label for="prenom" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Prénom <span class="text-red-500">*</span></label>
                                <input type="text" id="prenom" name="prenom" 
                                       value="{{ old('prenom', $user->prenomAd ?? $user->prenomEt ?? $user->prenomEnc ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('prenom') border-red-500 @enderror"
                                       placeholder="Entrez le prénom" required>
                                @error('prenom')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Champ Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" 
                                       value="{{ old('email', $user->emailA ?? $user->emailEt ?? $user->emailEnc ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('email') border-red-500 @enderror"
                                       placeholder="Entrez l'email" required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Section mot de passe -->
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                            <h4 class="text-md font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-600 flex items-center">
                                <i class="bi bi-shield-lock-fill mr-2 text-indigo-600 dark:text-indigo-400"></i>Sécurité
                            </h4>
                            
                            <div>
                                <label for="motDePasse" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Mot de passe @if($isEdit)<span class="text-gray-500 font-normal">(laisser vide pour ne pas modifier)</span>@else<span class="text-red-500">*</span>@endif
                                </label>
                                <div class="relative">
                                    <input type="password" id="motDePasse" 
                                           name="{{ $type === 'etudiant' ? 'motDePasseEt' : ($type === 'encadrant' ? 'motDePasseEnc' : 'motDePasse') }}"
                                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error($type === 'etudiant' ? 'motDePasseEt' : ($type === 'encadrant' ? 'motDePasseEnc' : 'motDePasse')) border-red-500 @enderror"
                                           placeholder="Entrez le mot de passe" {{ $isEdit ? '' : 'required' }}>
                                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error($type === 'etudiant' ? 'motDePasseEt' : ($type === 'encadrant' ? 'motDePasseEnc' : 'motDePasse'))
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                
                                <div class="mt-3">
                                    <div class="flex justify-between mb-1">
                                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Force du mot de passe</span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-1.5">
                                        <div id="passwordStrengthBar" class="bg-gray-400 dark:bg-gray-500 h-1.5 rounded-full" style="width: 0%"></div>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Le mot de passe doit contenir au moins 8 caractères avec des chiffres et des lettres</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne des champs spécifiques -->
                    <div class="space-y-6">
                        @if($type === 'etudiant')
                        <!-- Section spécifique étudiant -->
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 h-full">
                            <h4 class="text-md font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-600 flex items-center">
                                <i class="bi bi-mortarboard-fill mr-2 text-indigo-600 dark:text-indigo-400"></i>Informations étudiant
                            </h4>
                            
                            <!-- Photo de profil -->
                            <div class="mb-6 text-center">
                                <div class="relative mx-auto w-32 h-32 rounded-full overflow-hidden border-4 border-white dark:border-gray-700 shadow-md">
                                    <img id="imagePreview" src="{{ $isEdit && $user->photo ? asset('storage/'.$user->photo) : asset('assets/images/default-avatar.png') }}" 
                                         alt="Photo de profil" class="w-full h-full object-cover">
                                    <label for="photo" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-2 rounded-full cursor-pointer hover:bg-indigo-700 transition-colors">
                                        <i class="bi bi-camera-fill"></i>
                                        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/jpg" class="hidden">
                                    </label>
                                </div>
                                @error('photo')
                                    <p class="mt-2 text-sm text-red-600">{{ $errors->first('photo') }}</p>
                                @enderror
                            </div>

                            <!-- CNE -->
                            <div class="mb-4">
                                <label for="cne" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">CNE <span class="text-red-500">*</span></label>
                                <input type="text" id="cne" name="cne" 
                                       value="{{ old('cne', $user->cne ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('cne') border-red-500 @enderror"
                                       placeholder="Entrez le CNE" required>
                                @error('cne')
                                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('cne') }}</p>
                                @enderror
                            </div>

                            <!-- Filière -->
                            <div class="mb-4">
                                <label for="filaire" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Filière <span class="text-red-500">*</span></label>
                                <select id="filaire" name="filaire" 
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('filaire') border-red-500 @enderror" required>
                                    <option value="">Sélectionner une filière</option>
                                    <option value="GI" {{ old('filaire', $user->filaire ?? '') == 'GI' ? 'selected' : '' }}>Génie Informatique</option>
                                    <option value="GEM" {{ old('filaire', $user->filaire ?? '') == 'GEM' ? 'selected' : '' }}>Génie Électromécanique</option>
                                    <option value="GC" {{ old('filaire', $user->filaire ?? '') == 'GC' ? 'selected' : '' }}>Génie Civil</option>
                                </select>
                                @error('filaire')
                                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('filaire') }}</p>
                                @enderror
                            </div>

                            <!-- Niveau -->
                            <div>
                                <label for="niveau" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Niveau <span class="text-red-500">*</span></label>
                                <select id="niveau" name="niveau" 
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('niveau') border-red-500 @enderror" required>
                                    <option value="">Sélectionner un niveau</option>
                                    <option value="1" {{ old('niveau', $user->niveau ?? '') == '1' ? 'selected' : '' }}>1ère année</option>
                                    <option value="2" {{ old('niveau', $user->niveau ?? '') == '2' ? 'selected' : '' }}>2ème année</option>
                                    <option value="3" {{ old('niveau', $user->niveau ?? '') == '3' ? 'selected' : '' }}>3ème année</option>
                                </select>
                                @error('niveau')
                                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('niveau') }}</p>
                                @enderror
                            </div>
                        </div>
                        @endif

                        @if($type === 'encadrant')
                        <!-- Section spécifique encadrant -->
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 h-full">
                            <h4 class="text-md font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-600 flex items-center">
                                <i class="bi bi-briefcase-fill mr-2 text-indigo-600 dark:text-indigo-400"></i>Informations encadrant
                            </h4>
                            
                            <!-- Numéro encadrant -->
                            <div class="mb-4">
                                <label for="numEnc" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Numéro <span class="text-red-500">*</span></label>
                                <input type="text" id="numEnc" name="numEnc" 
                                       value="{{ old('numEnc', $user->numEnc ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('numEnc') border-red-500 @enderror"
                                       placeholder="Entrez le numéro" required>
                                @error('numEnc')
                                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('numEnc') }}</p>
                                @enderror
                            </div>

                            <!-- Rôle -->
                            <div class="mb-4">
                                <label for="roleEnc" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Spécialité <span class="text-red-500">*</span></label>
                                <select id="roleEnc" name="roleEnc" 
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('roleEnc') border-red-500 @enderror" required>
                                    <option value="">Sélectionner une Spécialité</option>
                                    <option value="Professeur" {{ old('roleEnc', $user->role ?? '') == 'Professeur' ? 'selected' : '' }}>Developpement</option>
                                    <option value="Chercheur" {{ old('roleEnc', $user->role ?? '') == 'Chercheur' ? 'selected' : '' }}>Réseau</option>
                                </select>
                                @error('roleEnc')
                                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('roleEnc') }}</p>
                                @enderror
                            </div>

                            <!-- Département -->
                            <div>
                                <label for="departement" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Département <span class="text-red-500">*</span></label>
                                <select id="departement" name="departement" 
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('departement') border-red-500 @enderror" required>
                                    <option value="">Sélectionner un département</option>
                                    <option value="Informatique" {{ old('departement', $user->departement ?? '') == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                                    <option value="Mécanique" {{ old('departement', $user->departement ?? '') == 'Mécanique' ? 'selected' : '' }}>Gestion</option>
                                </select>
                                @error('departement')
                                    <p class="mt-1 text-sm text-red-600">{{ $errors->first('departement') }}</p>
                                @enderror
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Boutons de soumission -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-600">
                    <button type="reset" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        <i class="bi bi-arrow-counterclockwise mr-2"></i> Réinitialiser
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        <i class="bi bi-save mr-2"></i> {{ $isEdit ? 'Mettre à jour' : 'Enregistrer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Basculer la visibilité du mot de passe
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('motDePasse');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });

    // Vérification de la force du mot de passe
    document.getElementById('motDePasse').addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('passwordStrengthBar');
        let strength = 0;
        
        if (password.length > 0) strength += 20;
        if (password.length >= 8) strength += 20;
        if (/[A-Z]/.test(password)) strength += 20;
        if (/[0-9]/.test(password)) strength += 20;
        if (/[^A-Za-z0-9]/.test(password)) strength += 20;
        
        strengthBar.style.width = strength + '%';
        
        // Changer la couleur en fonction de la force
        if (strength < 40) {
            strengthBar.className = 'bg-red-500 h-1.5 rounded-full';
        } else if (strength < 80) {
            strengthBar.className = 'bg-yellow-500 h-1.5 rounded-full';
        } else {
            strengthBar.className = 'bg-green-500 h-1.5 rounded-full';
        }
    });

    // Prévisualisation de la photo de profil
    document.getElementById('photo').addEventListener('change', function(e) {
        const reader = new FileReader();
        const preview = document.getElementById('imagePreview');
        
        reader.onload = function(event) {
            preview.src = event.target.result;
        }
        
        if (this.files && this.files[0]) {
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Validation du formulaire
    document.querySelector('form').addEventListener('submit', function(event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        this.classList.add('was-validated');
    }, false);
</script>
@endpush
@extends('layouts.guest')

@section('content')
<div class="card">
    <div class="card-header">{{ __('Connexion Encadrant') }}</div>

    <div class="card-body">
        <form method="POST" action="{{ route('encadrant.auth') }}">
            @csrf

            <div class="row mb-3">
                <label for="emailEnc" class="col-md-4 col-form-label text-md-end">
                    {{ __('Adresse Email') }}
                </label>

                <div class="col-md-6">
                    <input id="emailEnc" type="email" 
                           class="form-control @error('emailEnc') is-invalid @enderror" 
                           name="emailEnc" value="{{ old('emailEnc') }}" 
                           required autocomplete="email" autofocus>

                    @error('emailEnc')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="motDePasseEnc" class="col-md-4 col-form-label text-md-end">
                    {{ __('Mot de passe') }}
                </label>

                <div class="col-md-6">
                    <input id="motDePasseEnc" type="password" 
                           class="form-control @error('motDePasseEnc') is-invalid @enderror" 
                           name="motDePasseEnc" required autocomplete="current-password">

                    @error('motDePasseEnc')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6 offset-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" 
                               id="remember" {{ old('remember') ? 'checked' : '' }}>

                        <label class="form-check-label" for="remember">
                            {{ __('Se souvenir de moi') }}
                        </label>
                    </div>
                </div>
            </div>

            <div class="row mb-0">
                <div class="col-md-8 offset-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> {{ __('Connexion') }}
                    </button>

                    @if (Route::has('password.request'))
                        <a class="btn btn-link" href="{{ route('password.request') }}">
                            {{ __('Mot de passe oublié?') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
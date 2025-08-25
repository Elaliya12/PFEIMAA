<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsEtudiant
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'etudiant') {
            return $next($request);
        }

        return redirect()->route('login');  // Rediriger vers la page de connexion si l'utilisateur n'est pas un étudiant
    }
}

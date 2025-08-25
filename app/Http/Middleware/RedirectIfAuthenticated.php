<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RedirectIfAuthenticated
{
    /**
     * Gérer une requête entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Journalisation pour débogage
                Log::info('RedirectIfAuthenticated déclenché', [
                    'guard' => $guard,
                    'user' => Auth::guard($guard)->user(),
                    'path' => $request->path(),
                ]);

                // Redirection selon le guard
                if ($guard === 'encadrant') {
                    return redirect(RouteServiceProvider::ENCADRANT_HOME);
                } elseif ($guard === 'etudiant') {
                    return redirect(RouteServiceProvider::ETUDIANT_HOME);
                } elseif ($guard === 'admin') {
                    return redirect(RouteServiceProvider::ADMIN_HOME);
                }
                // Redirection par défaut
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}
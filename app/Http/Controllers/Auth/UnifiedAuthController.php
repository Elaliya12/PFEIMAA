<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class UnifiedAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validation des données d'entrée
        $validator = Validator::make($request->all(), [
            'role' => 'required|in:admin,student,supervisor',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        $role = $request->input('role');
        $userEmail = $credentials['email'];

        // Tentative d'authentification
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Vérifier que le rôle correspond
            if ($user->role !== $role) {
                Auth::logout();
                Log::warning("Échec de la connexion : rôle incorrect pour {$userEmail} (attendu : {$role}, obtenu : {$user->role})");
                return back()->withErrors(['role' => 'Le rôle sélectionné ne correspond pas à votre compte.'])->withInput();
            }

            // Validation des emails
            if ($user->isAdmin() && $user->email !== 'admin@ucd.ac.ma') {
                Auth::logout();
                Log::warning("Échec de la connexion : email admin invalide pour {$userEmail}");
                return back()->withErrors(['email' => 'L\'email admin doit être admin@ucd.ac.ma'])->withInput();
            }
            if ($user->isStudent() && !str_ends_with($user->email, '@gmail.com')) {
                Auth::logout();
                Log::warning("Échec de la connexion : email étudiant invalide pour {$userEmail}");
                return back()->withErrors(['email' => 'L\'email étudiant doit se terminer par @gmail.com'])->withInput();
            }

            $request->session()->regenerate();
            Log::info("Connexion réussie pour {$user->role} : {$userEmail}");

            // Redirection selon le rôle
            $redirectRoute = match ($user->role) {
                'admin' => 'admin.dashboard',
                'student' => 'etudiant.dashboard',
                'supervisor' => 'encadrant.dashboard',
                default => throw new \Exception('Rôle inconnu'),
            };

            return redirect()->intended(route($redirectRoute));
        }

        Log::warning("Échec de la connexion : {$userEmail}");
        return back()->withErrors([
            'email' => 'L\'email ou le mot de passe est incorrect.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        $userEmail = Auth::check() ? Auth::user()->email : 'inconnu';
        $userRole = Auth::check() ? Auth::user()->role : 'inconnu';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Log::info("Déconnexion réussie pour {$userRole} : {$userEmail}");

        return redirect()->route('login')->with('success', 'Déconnexion réussie.');
    }
}
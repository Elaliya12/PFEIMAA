<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Etudiant; // Import du modèle Etudiant
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EtudiantAuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion pour les étudiants
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('etudiant.login');
    }

    /**
     * Gère la connexion de l'étudiant
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Valider les données d'entrée
        $credentials = $request->validate([
            'emailEt' => 'required|email',
            'motDePasseEt' => 'required|string',
        ]);

        // Préparer les identifiants pour l'authentification
        $authCredentials = [
            'emailEt' => $credentials['emailEt'],
            'password' => $credentials['motDePasseEt'],
        ];

        // Tenter l'authentification avec le guard 'etudiant'
        if (Auth::guard('etudiant')->attempt($authCredentials)) {
            \Log::info('Connexion réussie pour l\'étudiant : ' . $credentials['emailEt']);
            $request->session()->regenerate();
            return redirect()->intended(route('etudiant.dashboard'));
        }

        \Log::warning('Échec de la connexion pour l\'étudiant : ' . $credentials['emailEt']);
        return back()->withErrors([
            'emailEt' => 'L’email ou le mot de passe est incorrect.',
        ])->withInput();
    }

    /**
     * Gère la déconnexion de l'étudiant
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        $email = Auth::guard('etudiant')->user()?->emailEt ?? 'inconnu';
        Auth::guard('etudiant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        \Log::info('Déconnexion réussie pour l\'étudiant : ' . $email);
        return redirect()->route('etudiant.login')->with('success', 'Déconnexion réussie.');
    }
}
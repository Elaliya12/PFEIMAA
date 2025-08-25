<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EncadrantAuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion pour les encadrants
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('encadrant.login');
    }

    /**
     * Gère la connexion de l'encadrant
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
public function login(Request $request)
{
    $credentials = $request->validate([
        'emailEnc' => 'required|email',
        'motDePasseEnc' => 'required|string',
    ]);

    \Log::info('Tentative de connexion encadrant', [
        'emailEnc' => $credentials['emailEnc'],
        'motDePasseEnc' => '***', // Ne loggez pas le mot de passe brut
    ]);

    $authCredentials = [
        'emailEnc' => $credentials['emailEnc'],
        'password' => $credentials['motDePasseEnc'],
    ];

    if (Auth::guard('encadrant')->attempt($authCredentials)) {
        \Log::info('Connexion réussie pour l\'encadrant : ' . $credentials['emailEnc']);
        $request->session()->regenerate();
        return redirect()->intended(route('encadrant.dashboard'));
    }

    \Log::warning('Échec de la connexion pour l\'encadrant : ' . $credentials['emailEnc']);
    return back()->withErrors([
        'emailEnc' => 'L\'email ou le mot de passe est incorrect.',
    ])->withInput();
}
    /**
     * Gère la déconnexion de l'encadrant
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        $email = Auth::guard('encadrant')->user()?->emailEnc ?? 'inconnu';
        Auth::guard('encadrant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        \Log::info('Déconnexion réussie pour l\'encadrant : ' . $email);
        return redirect()->route('encadrant.login')->with('success', 'Déconnexion réussie.');
    }
}
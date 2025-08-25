<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'emailA' => 'required|email',
            'motDePasse' => 'required|string',
        ]);

        // Mapper les champs pour correspondre à la table administrateurs
        $authCredentials = [
            'emailA' => $credentials['emailA'],
            'password' => $credentials['motDePasse'], // Laravel utilisera getAuthPassword() pour vérifier
        ];

        if (Auth::guard('admin')->attempt($authCredentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'emailA' => 'Les identifiants ne correspondent pas.',
        ])->withInput();
    }
}
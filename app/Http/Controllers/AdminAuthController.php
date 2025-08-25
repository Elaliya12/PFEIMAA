<?php

namespace App\Http\Controllers;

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

        if (Auth::guard('admin')->attempt(['emailA' => $credentials['emailA'], 'password' => $credentials['motDePasse']])) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'emailA' => 'Les identifiants fournis sont incorrects.',
        ])->onlyInput('emailA');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
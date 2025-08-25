<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    public function edit()
    {
        $etudiant = Auth::guard('etudiant')->user();
        return view('etudiant.profile.edit', compact('etudiant')); // Changé de 'etudiant.profile' à 'etudiant.profile.edit'
    }

    public function update(Request $request)
    {
        $etudiant = Auth::guard('etudiant')->user();

        // Valider les données
        $request->validate([
            'nomEt' => 'required|string|max:255',
            'prenomEt' => 'required|string|max:255',
            'emailEt' => 'required|email|max:255|unique:etudiants,emailEt,' . $etudiant->id,
            'cne' => 'required|string|max:255|unique:etudiants,cne,' . $etudiant->id,
            'filaire' => 'required|string|max:255',
            'niveau' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Préparer les données pour la mise à jour
        $data = [
            'nomEt' => $request->nomEt,
            'prenomEt' => $request->prenomEt,
            'emailEt' => $request->emailEt,
            'cne' => $request->cne,
            'filaire' => $request->filaire,
            'niveau' => $request->niveau,
        ];

        // Gérer l'upload de la photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($etudiant->photo && File::exists(public_path($etudiant->photo))) {
                File::delete(public_path($etudiant->photo));
            }

            // Enregistrer la nouvelle photo
            $image = $request->file('photo');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/etudiants'), $imageName);
            $data['photo'] = 'uploads/etudiants/' . $imageName;
        }

        // Mettre à jour l'étudiant
        $etudiant->update($data);

        // Rediriger avec un message de succès
        return redirect()->route('etudiant.infos')->with('success', 'Profil mis à jour avec succès.');
    }
}
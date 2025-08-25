<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class EtudiantController extends Controller
{
    
    // Liste des étudiants
    public function index()
    {
        $etudiant = Auth::guard('etudiant')->user();
        $rapports = $etudiant->rapports()
            ->with(['encadrant' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }])
            ->orderBy('date_depot', 'desc')
            ->paginate(10);

        return view('etudiant.dashboard.rapport', compact('rapports'));
    }

    // Afficher un étudiant spécifique
    public function show($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        return response()->json($etudiant);
    }

    // Enregistrer un nouvel étudiant
    public function store(Request $request)
    {
        $request->validate([
            'nomEt' => 'required|string',
            'prenomEt' => 'required|string',
            'emailEt' => 'required|email|unique:etudiants,emailEt',
            'cne' => 'required|string|unique:etudiants,cne',
            'motDePasseEt' => 'required|string|min:8',
            'filaire' => 'required|string',
            'niveau' => 'required|string',
            // 'photo' est retiré des validations
        ]);

        $etudiant = Etudiant::create([
            'nomEt' => $request->nomEt,
            'prenomEt' => $request->prenomEt,
            'emailEt' => $request->emailEt,
            'cne' => $request->cne,
            'motDePasseEt' => Hash::make($request->motDePasseEt),
            'filaire' => $request->filaire,
            'niveau' => $request->niveau,
            'photo' => null, // Défini comme null par défaut
        ]);

        return response()->json($etudiant, 201);
    }

    public function update(Request $request, $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $request->validate([
            'nomEt' => 'required|string',
            'prenomEt' => 'required|string',
            'emailEt' => 'required|email|unique:etudiants,emailEt,' . $etudiant->id,
            'cne' => 'required|string|unique:etudiants,cne,' . $etudiant->id,
            'filaire' => 'required|string',
            'niveau' => 'required|string',
            // 'photo' est retiré des validations
        ]);

        $data = [
            'nomEt' => $request->nomEt,
            'prenomEt' => $request->prenomEt,
            'emailEt' => $request->emailEt,
            'cne' => $request->cne,
            'filaire' => $request->filaire,
            'niveau' => $request->niveau,
        ];

        if ($request->filled('motDePasseEt')) {
            $data['motDePasseEt'] = Hash::make($request->motDePasseEt);
        }

        // Suppression de la gestion de la photo
        $etudiant->update($data);

        return response()->json($etudiant);
    }

    // Supprimer un étudiant
    public function destroy($id)
    {
        Etudiant::destroy($id);
        return response()->json(['message' => 'Étudiant supprimé']);
    }
}
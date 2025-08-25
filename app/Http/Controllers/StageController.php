<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\Http\Request;

class StageController extends Controller
{
    /**
     * Lister tous les stages.
     */
    public function index()
    {
        $stages = Stage::all();
        return response()->json($stages);
    }

    /**
     * Afficher un stage spécifique.
     */
    public function show($id)
    {
        $stage = Stage::findOrFail($id);
        return response()->json($stage);
    }

    /**
     * Enregistrer un nouveau stage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'encadrant_id' => 'nullable|exists:encadrants,id',
            'entreprise' => 'required|string',
            'status' => 'required|in:en_cours,termine,abandonne',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $stage = Stage::create([
            'etudiant_id' => $request->etudiant_id,
            'encadrant_id' => $request->encadrant_id,
            'entreprise' => $request->entreprise,
            'status' => $request->status,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        return response()->json($stage, 201);
    }

    /**
     * Mettre à jour un stage existant.
     */
    public function update(Request $request, $id)
    {
        $stage = Stage::findOrFail($id);

        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'encadrant_id' => 'nullable|exists:encadrants,id',
            'entreprise' => 'required|string',
            'status' => 'required|in:en_attente,approuve,refuse,en_cours,termine,abandonne',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $stage->update([
            'etudiant_id' => $request->etudiant_id,
            'encadrant_id' => $request->encadrant_id,
            'entreprise' => $request->entreprise,
            'status' => $request->status,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        return response()->json($stage);
    }

    /**
     * Supprimer un stage.
     */
    public function destroy($id)
    {
        $stage = Stage::findOrFail($id);
        $stage->delete();
        return response()->json(['message' => 'Stage supprimé']);
    }
}
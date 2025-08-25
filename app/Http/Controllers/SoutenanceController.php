<?php

namespace App\Http\Controllers;

use App\Models\Soutenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SoutenanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:etudiant');
    }

    /**
     * Afficher la liste des soutenances de l'étudiant.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupérer l'étudiant connecté
        $etudiant = Auth::guard('etudiant')->user();

        // Récupérer le stage de l'étudiant
        $stage = $etudiant->stage;

        // Récupérer les soutenances associées au stage de l'étudiant
        $soutenances = $stage
            ? Soutenance::where('stage_id', $stage->id)
                        ->with(['encadrant', 'stage.demande']) // Charger stage et demande
                        ->paginate(10)
            : collect(); // Retourne une collection vide si aucun stage

        // Retourner la vue avec les soutenances
        return view('etudiant.dashboard.soutenance', compact('soutenances'));
    }
    public function calendrier()
    {
        // Récupérer l'étudiant connecté
        $etudiant = Auth::guard('etudiant')->user();

        // Récupérer le stage de l'étudiant
        $stage = $etudiant->stage;

        // Récupérer les soutenances associées au stage de l'étudiant
        $soutenances = $stage
            ? Soutenance::where('stage_id', $stage->id)
                        ->with(['encadrant'])
                        ->get()
                        ->map(function ($soutenance) {
                            return [
                                'title' => 'Soutenance - ' . ($soutenance->encadrant ? $soutenance->encadrant->prenomEnc . ' ' . $soutenance->encadrant->nomEnc : 'Encadrant non défini'),
                                'start' => $soutenance->date_soutenance->format('Y-m-d') . 'T' . $soutenance->heure,
                                'description' => 'Salle: ' . $soutenance->sale,
                                // Pas d'URL car l'étudiant n'a pas besoin de lien vers une autre page
                            ];
                        })
            : collect();

        // Retourner la vue avec les soutenances
        return view('etudiant.soutenances.calendrier', compact('soutenances'));
    }
}
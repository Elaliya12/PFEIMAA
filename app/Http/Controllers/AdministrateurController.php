<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Etudiant;
use App\Models\Encadrant;
use App\Models\Soutenance;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdministrateurController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Afficher la page des analytiques
     */
   
    public function analytiques()
    {
        $stats = [
            'total_utilisateurs' => Etudiant::count() + Encadrant::count(),
            'demandes_en_attente' => Demande::where('status', 'en_attente')->count(),
            'soutenances_semaine' => Soutenance::whereBetween('date_soutenance', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
        ];

        $chartData = [
            'en_attente' => Demande::where('status', 'en_attente')->count(),
            'approuve' => Demande::where('status', 'approuve')->count(),
            'refuse' => Demande::where('status', 'refuse')->count(),
        ];

        return view('admin.analytiques', compact('stats', 'chartData'));
    }

    /**
     * Afficher la page de configuration
     */
    public function configuration()
    {
        $settings = [
            'notification_email' => config('app.notification_email', 'admin@ucd.ma'),
            'max_demande_par_etudiant' => config('app.max_demande', 3),
        ];

        return view('admin.configuration', compact('settings'));
    }

    /**
     * Mettre à jour les paramètres
     */
    public function updateConfiguration(Request $request)
    {
        $request->validate([
            'notification_email' => 'required|email',
            'max_demande' => 'required|integer|min:1',
        ]);

        return back()->with('success', 'Paramètres mis à jour avec succès');
    }

    /**
     * Afficher la page de support
     */
    public function support()
    {
        $supportResources = [
            'documentation_url' => 'https://docs.votresite.com',
            'contact_email' => 'support@ucd.ma',
        ];

        return view('admin.support', compact('supportResources'));
    }

    
    /**
     * Gestion des utilisateurs
     */
    public function gestionUtilisateurs()
    {
        $etudiants = Etudiant::paginate(10);
        $encadrants = Encadrant::paginate(10);
        
        return view('admin.gestion_utilisateurs', compact('etudiants', 'encadrants'));
    }

    /**
     * Consultation des demandes
     */
    public function demandes()
    {
        $demandes = Demande::with(['etudiant', 'stage'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.demandes', compact('demandes'));
    }

    /**
     * Traiter une demande
     */
    public function traiterDemande(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approuve,refuse',
            'commentAdmin' => 'nullable|string',
            'encadrant_id' => 'required_if:status,approuve|exists:encadrants,id',
        ]);

        $demande = Demande::findOrFail($id);
        $demande->update([
            'status' => $request->status,
            'commentAdmin' => $request->commentAdmin,
        ]);

        if ($request->status === 'approuve') {
            $etudiant = $demande->etudiant;
            $etudiant->update(['encadrant_id' => $request->encadrant_id]);
        }

        return back()->with('success', 'Demande traitée avec succès');
    }

    /**
     * Attribuer un encadrant à un étudiant
     */
    public function attribuerEncadrant(Request $request)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'encadrant_id' => 'required|exists:encadrants,id',
        ]);

        $etudiant = Etudiant::findOrFail($request->etudiant_id);
        $updated = $etudiant->update(['encadrant_id' => $request->encadrant_id]);

        if (!$updated) {
            return back()->with('error', "Échec de l'attribution de l'encadrant.");
        }

        return back()->with('success', 'Encadrant attribué avec succès');
    }

    /**
     * Planifier une soutenance
     */
 /**
 * Planifier une soutenance
 */
public function planifierSoutenance(Request $request)
{
    try {
        $request->validate([
            'stage_id' => [
                'required',
                'exists:stages,id',
                function ($attribute, $value, $fail) {
                    $stage = Stage::find($value);
                    if (!$stage->encadrant_id) {
                        $fail('Le stage sélectionné n\'a pas d\'encadrant assigné.');
                    }
                },
            ],
            'encadrant_id' => 'required|exists:encadrants,id',
            'date_soutenance' => 'required|date|after:today',
            'heure' => 'required',
            'sale' => 'required|string|max:255',
            'jury' => 'nullable|string|max:255',
        ]);

        Soutenance::create([
            'administrateur_id' => Auth::guard('admin')->id(),
            'encadrant_id' => $request->encadrant_id,
            'stage_id' => $request->stage_id,
            'date_soutenance' => $request->date_soutenance,
            'heure' => $request->heure,
            'sale' => $request->salle,
            'jury' => $request->jury,
        ]);

        return back()->with('success', 'Soutenance planifiée avec succès');
    } catch (\Exception $e) {
        \Log::error('Erreur lors de la planification de la soutenance : ' . $e->getMessage(), [
            'request_data' => $request->all(),
            'user' => Auth::guard('admin')->user(),
        ]);
        return back()->with('error', 'Erreur lors de la planification de la soutenance : ' . $e->getMessage());
    }
}
    /**
     * Gestion des soutenances
     */
    public function soutenances()
    {
        $soutenances = Soutenance::with(['stage.etudiant', 'encadrant', 'administrateur'])
            ->orderBy('date_soutenance', 'desc')
            ->paginate(10);

        $stages = Stage::whereDoesntHave('soutenance')
            ->where('status', 'termine')
            ->with('etudiant')
            ->get();

        $encadrants = Encadrant::all();

        return view('admin.soutenances', compact('soutenances', 'stages', 'encadrants'));
    }

    /**
     * Enregistrer une note pour une soutenance
     */
    public function enregistrerNote(Request $request, $id)
    {
        $request->validate([
            'note' => 'required|numeric|min:0|max:20',
        ]);

        $soutenance = Soutenance::findOrFail($id);
        $soutenance->update(['note' => $request->note]);

        return back()->with('success', 'Note enregistrée avec succès');
    }
}
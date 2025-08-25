<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DemandeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:etudiant');
    }

   public function index()
{
    $etudiant = Auth::guard('etudiant')->user();
    if (!$etudiant) {
        return redirect()->route('etudiant.login')->with('error', 'Veuillez vous connecter.');
    }

    // Pour les statistiques - récupère toutes les demandes
    $allDemandes = Demande::with(['stage', 'administrateur'])
                        ->where('etudiant_id', $etudiant->id)
                        ->get();

    // Pour la liste paginée
    $demandesPaginated = Demande::with(['stage', 'administrateur'])
                              ->where('etudiant_id', $etudiant->id)
                              ->paginate(10); // 10 éléments par page

    return view('etudiant.dashboard.demande', [
        'allDemandes' => $allDemandes, // Pour les statistiques
        'demandes' => $demandesPaginated // Pour la liste paginée
    ]);
}
    public function create()
    {
        return view('etudiant.dashboard.demande_create');
    }

    public function show(Demande $demande)
{
    // Vérifie que la demande appartient bien à l'étudiant connecté
    if ($demande->etudiant_id != Auth::guard('etudiant')->id()) {
        abort(403);
    }

    return view('etudiant.demande_show', [
        'demande' => $demande->load(['stage', 'administrateur'])
    ]);
}
  public function store(Request $request)
    {
        try {
            $etudiant = Auth::guard('etudiant')->user();
            if (!$etudiant) {
                return redirect()->route('etudiant.login')->with('error', 'Vous devez être connecté.');
            }

            $validated = $request->validate([
                'entreprise' => 'required|string|max:255',
                'date_debut' => 'required|date|after:now',
                'date_fin' => 'required|date|after_or_equal:date_debut',
                'typeProjet' => 'required|string|max:255',
                'dateSoumission' => 'required|date',
                'commentAdmin' => 'nullable|string',
                'demande_fichier' => 'required|file|mimes:pdf,doc,docx|max:5120', // Aligné avec le nom du champ
            ]);

            // Gérer l'upload du fichier
            $path = $request->file('demande_fichier')->store('demandes', 'public');

            // Créer le stage avec statut par défaut
            $stage = Stage::create([
                'etudiant_id' => $etudiant->id,
                'entreprise' => $validated['entreprise'],
                'status' => 'en_attente',
                'date_debut' => $validated['date_debut'],
                'date_fin' => $validated['date_fin'],
            ]);

            // Créer la demande
            $demande = Demande::create([
                'stage_id' => $stage->id,
                'typeProjet' => $validated['typeProjet'],
                'dateSoumission' => $validated['dateSoumission'],
                'commentAdmin' => $validated['commentAdmin'] ?? null,
                'etudiant_id' => $etudiant->id,
                'admin_id' => null,
                'demande_fichier' => $path,
            ]);

            return redirect()->route('etudiant.demande')->with('success', 'Demande soumise avec succès !');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Erreur de validation : ', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Erreur de base de données : ', [
                'message' => $e->getMessage(),
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings(),
            ]);
            return back()->withInput()->with('error', 'Erreur de base de données : ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de la demande : ', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return back()->withInput()->with('error', 'Une erreur s\'est produite : ' . $e->getMessage());
        }
    }
}
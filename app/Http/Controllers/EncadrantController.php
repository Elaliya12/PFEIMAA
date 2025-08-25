<?php

namespace App\Http\Controllers;

use App\Models\Encadrant;
use App\Models\Etudiant;
use App\Models\Rapport;
use App\Models\Stage;
use App\Models\Soutenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\MessageEncadrant;

class EncadrantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:encadrant')->except(['showLoginForm', 'login']);
    }

    public function showLoginForm()
    {
        return view('encadrant.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'emailEnc' => 'required|email',
            'motDePasseEnc' => 'required|string',
        ]);

        if (Auth::guard('encadrant')->attempt(['emailEnc' => $credentials['emailEnc'], 'password' => $credentials['motDePasseEnc']])) {
            $request->session()->regenerate();
            return redirect()->route('encadrant.dashboard');
        }

        return back()->withErrors([
            'emailEnc' => 'Identifiants incorrects.',
        ])->onlyInput('emailEnc');
    }

    public function dashboard()
    {
        $encadrant = Auth::guard('encadrant')->user();
        return view('encadrant.dashboard', compact('encadrant'));
    }

    public function mesEtudiants()
    {
        $encadrant = Auth::guard('encadrant')->user();
        $etudiants = $encadrant->etudiants()->with(['stage', 'rapports'])->paginate(10);
        return view('encadrant.etudiants.index', compact('etudiants'));
    }

    public function envoyerMessage(Request $request)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'sujet' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $etudiant = Etudiant::findOrFail($request->etudiant_id);
        Mail::to($etudiant->emailEt)->send(new MessageEncadrant($request->sujet, $request->message));

        return redirect()->route('encadrant.etudiants')->with('success', 'Message envoyé avec succès !');
    }

    public function showEtudiant($id)
    {
        $etudiant = Etudiant::with(['stage', 'rapports', 'soutenances'])->findOrFail($id);
        return view('encadrant.etudiant_show', compact('etudiant'));
    }

    public function rapports(Request $request)
    {
        $encadrant = Auth::guard('encadrant')->user();
        $etudiantIds = $encadrant->etudiants()->pluck('id');

        $query = Rapport::with(['etudiant'])
            ->whereIn('etudiant_id', $etudiantIds)
            ->orderBy('date_depot', 'desc');

        if ($request->has('statut') && in_array($request->statut, ['en_attente', 'valide', 'en_cours_de_verification'])) {
            $query->where('statut', $request->statut);
        }

        $rapports = $query->paginate(10);

        return view('encadrant.rapports.index', compact('rapports'));
    }

    public function soutenances()
    {
        $encadrant = Auth::guard('encadrant')->user();
        $etudiantIds = $encadrant->etudiants()->pluck('id');

        $soutenances = Soutenance::whereHas('stage', function($query) use ($etudiantIds) {
                $query->whereIn('etudiant_id', $etudiantIds);
            })
            ->with(['stage.etudiant', 'encadrant'])
            ->orderBy('date_soutenance', 'asc')
            ->paginate(10);

        return view('encadrant.soutenances.index', compact('soutenances'));
    }

  public function downloadRapport($id)
{
    $encadrant = Auth::guard('encadrant')->user();
    $rapport = Rapport::whereIn('etudiant_id', $encadrant->etudiants()->pluck('id'))->findOrFail($id);

    // Vérification multi-chemin
    $storagePath = 'app/public/'.$rapport->fichier_rapport;
    $filePath = storage_path($storagePath);

    if (!file_exists($filePath)) {
        // Essayer un autre chemin si le premier échoue
        $filePath = storage_path('app/'.$rapport->fichier_rapport);
        
        if (!file_exists($filePath)) {
            \Log::error("Fichier introuvable - Rapport ID: $id - Chemin: ".$rapport->fichier_rapport);
            return back()->with('error', 'Le fichier du rapport n\'existe pas.');
        }
    }

    $extension = pathinfo($filePath, PATHINFO_EXTENSION);
    $fileName = Str::slug($rapport->titre).'.'.$extension;

    return response()->download($filePath, $fileName);
}

public function viewRapport($id)
{
    $encadrant = Auth::guard('encadrant')->user();
    $rapport = Rapport::whereIn('etudiant_id', $encadrant->etudiants()->pluck('id'))->findOrFail($id);

    $storagePath = 'app/public/'.$rapport->fichier_rapport;
    $filePath = storage_path($storagePath);

    if (!file_exists($filePath)) {
        $filePath = storage_path('app/'.$rapport->fichier_rapport);
        
        if (!file_exists($filePath)) {
            return back()->with('error', 'Le fichier du rapport n\'existe pas.');
        }
    }

    if (strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) !== 'pdf') {
        return back()->with('error', 'Seuls les fichiers PDF peuvent être visualisés.');
    }

    return response()->file($filePath, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="'.basename($filePath).'"'
    ]);
}
    public function calendrierSoutenances()
    {
        $encadrant = Auth::guard('encadrant')->user();
        $etudiantIds = $encadrant->etudiants()->pluck('id');

        $soutenances = Soutenance::whereHas('stage', function ($query) use ($etudiantIds) {
            $query->whereIn('etudiant_id', $etudiantIds);
        })
        ->with(['stage.etudiant'])
        ->get()
        ->map(function ($soutenance) {
            $date = $soutenance->date_soutenance && $soutenance->heure 
                ? \Carbon\Carbon::parse($soutenance->date_soutenance . ' ' . $soutenance->heure) 
                : null;

            return [
                'title' => $soutenance->stage->etudiant 
                    ? $soutenance->stage->etudiant->prenomEt . ' ' . $soutenance->stage->etudiant->nomEt 
                    : 'Étudiant non défini',
                'start' => $date ? $date->format('Y-m-d\TH:i:s') : null,
                'description' => 'Salle: ' . ($soutenance->sale ?? 'Non spécifiée') . ' | Jury: ' . ($soutenance->jury ?? 'Non spécifié'),
                'url' => $soutenance->stage->etudiant 
                    ? route('encadrant.etudiants.show', $soutenance->stage->etudiant->id) 
                    : '#',
                'color' => $date ? $this->getEventColor($date) : '#28a745',
            ];
        })
        ->filter(function ($event) {
            return $event['start'] !== null;
        });

        return view('encadrant.soutenances.calendrier', compact('soutenances', 'encadrant'));
    }

    public function validerRapport(Request $request, $id)
    {
        $encadrant = Auth::guard('encadrant')->user();
        $rapport = Rapport::whereIn('etudiant_id', $encadrant->etudiants()->pluck('id'))->findOrFail($id);

        $request->validate([
            'statut' => 'required|in:valide,en_cours_de_verification',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $rapport->update([
            'statut' => $request->statut,
            'commentaire_encadrant' => $request->commentaire,
            'commented_at' => $request->commentaire ? now() : $rapport->commented_at,
            'encadrant_id' => $encadrant->id,
        ]);

        \Log::info('Rapport validé :', $rapport->toArray());

        return redirect()->route('encadrant.rapports')->with('success', 'Statut du rapport mis à jour avec succès.');
    }

    public function logout(Request $request)
    {
        Auth::guard('encadrant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
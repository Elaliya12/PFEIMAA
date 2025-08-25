<?php

namespace App\Http\Controllers;

use App\Models\Rapport;
use App\Models\Comment;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RapportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:etudiant')->except(['comments', 'storeComment']);
        $this->middleware('auth:encadrant')->only(['comments', 'storeComment']);
    }

    public function index()
    {
        $etudiant = Auth::guard('etudiant')->user();
        $rapports = $etudiant->rapports()
            ->with(['encadrant' => function($query) {
                $query->select('id', 'prenomEnc', 'nomEnc');
            }])
            ->orderBy('date_depot', 'desc')
            ->paginate(10);

        return view('etudiant.dashboard.rapport', compact('rapports'));
    }

    public function create()
    {
        $etudiant = Auth::guard('etudiant')->user();
        $stage = Stage::where('etudiant_id', $etudiant->id)->first();
        return view('etudiant.dashboard.rapport_create', compact('stage'));
    }

    public function store(Request $request)
    {
        $etudiant = Auth::guard('etudiant')->user();

        $request->validate([
            'titre' => 'required|string|max:255',
            'fichier_rapport' => 'required|file|mimes:pdf|max:10240',
        ]);

        $rapport = Rapport::create([
            'etudiant_id' => $etudiant->id,
            'encadrant_id' => $etudiant->encadrant_id,
            'titre' => $request->titre,
            'fichier_rapport' => $request->file('fichier_rapport')->store('rapports'),
            'date_depot' => now(),
            'statut' => 'en_attente',
        ]);

        Log::info('Rapport créé :', $rapport->toArray());

        return redirect()->route('etudiant.rapport')->with('success', 'Rapport déposé avec succès.');
    }

    public function comments($rapport_id)
{
    \Log::info('Tentative d\'accès aux commentaires pour rapport_id : ' . $rapport_id);

    // Vérifier si rapport_id est valide
    if (!$rapport_id || !is_numeric($rapport_id)) {
        \Log::error('rapport_id invalide', ['rapport_id' => $rapport_id]);
        abort(404, 'ID de rapport invalide');
    }

    // Charger le rapport avec ses relations
    $rapport = Rapport::with(['encadrant' => function ($query) {
        $query->select('id', 'prenomEnc', 'nomEnc', 'emailEnc');
    }, 'comments.encadrant'])->find($rapport_id);

    // Vérifier si le rapport existe
    if (!$rapport) {
        \Log::error('Rapport non trouvé', ['rapport_id' => $rapport_id]);
        abort(404, 'Rapport non trouvé');
    }

    // Vérifier l'autorisation
    if (Auth::guard('etudiant')->check()) {
        $etudiant = Auth::guard('etudiant')->user();
        \Log::info('Étudiant connecté', ['etudiant_id' => $etudiant->id]);
        if ($rapport->etudiant_id !== $etudiant->id) {
            \Log::error('Accès non autorisé par l\'étudiant', ['rapport_id' => $rapport_id, 'etudiant_id' => $etudiant->id]);
            abort(403, 'Accès non autorisé');
        }
    } elseif (Auth::guard('encadrant')->check()) {
        $encadrant = Auth::guard('encadrant')->user();
        \Log::info('Encadrant connecté', ['encadrant_id' => $encadrant->id]);
        if ($rapport->encadrant_id !== $encadrant->id) {
            \Log::error('Accès non autorisé par l\'encadrant', ['rapport_id' => $rapport_id, 'encadrant_id' => $encadrant->id]);
            abort(403, 'Accès non autorisé');
        }
    } else {
        \Log::error('Utilisateur non authentifié');
        return redirect()->route('etudiant.login')->withErrors(['error' => 'Veuillez vous connecter']);
    }

    $comments = Comment::where('rapport_id', $rapport_id)
        ->with(['encadrant' => function ($query) {
            $query->select('id', 'prenomEnc', 'nomEnc', 'emailEnc');
        }])
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    \Log::info('Commentaires récupérés pour le rapport ID ' . $rapport_id, ['count' => $comments->count()]);

    return view('etudiant.rapport_comment', compact('rapport', 'comments')); // Chemin de vue mis à jour
}
    public function storeComment(Request $request)
    {
        $request->validate([
            'rapport_id' => 'required|exists:rapports,id',
            'comment' => 'required|string|max:1000',
        ]);

        $encadrant = Auth::guard('encadrant')->user();
        $rapport = Rapport::findOrFail($request->rapport_id);

        // Vérifier que l'encadrant est autorisé à commenter ce rapport
        if (!$encadrant->etudiants()->where('id', $rapport->etudiant_id)->exists()) {
            Log::error('Encadrant non autorisé à commenter', ['encadrant_id' => $encadrant->id, 'rapport_id' => $rapport->id]);
            return redirect()->back()->withErrors(['error' => 'Non autorisé']);
        }

        $comment = Comment::create([
            'rapport_id' => $request->rapport_id,
            'encadrant_id' => $encadrant->id,
            'contenu' => $request->comment, // Changé de 'content' à 'contenu'
        ]);

        Log::info('Commentaire créé pour le rapport ID ' . $request->rapport_id, $comment->toArray());

        return redirect()->back()->with('success', 'Commentaire ajouté avec succès.');
    }

    public function show($id)
    {
        $etudiant = Auth::guard('etudiant')->user();
        $rapport = Rapport::where('id', $id)
                          ->where('etudiant_id', $etudiant->id)
                          ->select('rapports.*')
                          ->with('encadrant')
                          ->firstOrFail();

        Log::info('Rapport ID ' . $id . ' récupéré pour l\'étudiant ID ' . $etudiant->id . ': ' . $rapport->toJson());

        return view('etudiant.rapport_show', compact('rapport'));
    }

    public function download($id)
    {
        $etudiant = Auth::guard('etudiant')->user();
        $rapport = Rapport::where('id', $id)
                          ->where('etudiant_id', $etudiant->id)
                          ->firstOrFail();

        $filePath = storage_path('app/public/' . $rapport->fichier_rapport);
        
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->download($filePath);
    }

    public function markNotificationAsRead(Request $request, $id)
    {
        $etudiant = Auth::guard('etudiant')->user();
        $notification = $etudiant->notifications()->where('id', $id)->firstOrFail();
        $notification->update(['is_read' => true]);

        Log::info('Notification ID ' . $id . ' marquée comme lue pour l\'étudiant ID ' . $etudiant->id);

        return redirect()->back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllNotificationsAsRead(Request $request)
    {
        $etudiant = Auth::guard('etudiant')->user();
        $etudiant->notifications()->where('is_read', false)->update(['is_read' => true]);

        Log::info('Toutes les notifications marquées comme lues pour l\'étudiant ID ' . $etudiant->id);

        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{Stage, Rapport};
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Nombre de rapports à afficher dans le dashboard
     */
    protected const RECENT_REPORTS_LIMIT = 3;

    /**
     * Constructeur pour appliquer les middlewares
     */
    public function __construct()
    {
        $this->middleware('auth:etudiant');
        $this->middleware('verified')->except(['profile']);
    }

    /**
     * Afficher le tableau de bord principal
     */
    public function index()
{
    $etudiant = Auth::guard('etudiant')->user();
    $unreadNotifications = $etudiant->unreadNotifications()->count();
    $stage = $etudiant->stage;
    $rapports = $etudiant->rapports()->orderBy('created_at', 'desc')->limit(3)->get();
    $encadrant = $etudiant->encadrant;
     // Ajoutez cette ligne pour compter les notifications non lues
    $unreadNotifications = $etudiant->notifications()->where('is_read', false)->count();
    // Charger la soutenance associée au stage si elle existe
    $soutenance = $stage ? $stage->soutenance : null;

    return view('etudiant.dashboard.index', compact(
        'etudiant',
        'stage',
        'rapports',
        'encadrant',
        'soutenance' // Ajouter cette variable
    ));
}
    /**
     * Afficher le profil étudiant
     */
    public function profile(): View
    {
        return view('etudiant.dashboard.profile', [
            'etudiant' => $this->getAuthenticatedStudent()
        ]);
    }

    /**
     * Récupère l'étudiant authentifié
     */
    protected function getAuthenticatedStudent()
    {
        return Auth::guard('etudiant')->user()->loadMissing([
            'stage.encadrant', 
            'rapports' => fn($q) => $q->latest()
        ]);
    }

    /**
     * Récupère le stage de l'étudiant
     */
    protected function getStudentStage($etudiant)
    {
        return Stage::with('encadrant')
            ->where('etudiant_id', $etudiant->id)
            ->first();
    }

    /**
     * Récupère les rapports récents
     */
    protected function getRecentReports($etudiant)
    {
        return Rapport::where('etudiant_id', $etudiant->id)
            ->latest('date_depot')
            ->limit(self::RECENT_REPORTS_LIMIT)
            ->get();
    }
}

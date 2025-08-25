<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Encadrant;
use App\Models\Demande;
use App\Models\Soutenance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        // Statistiques rapides
        $stats = [
            'utilisateurs_actifs' => Etudiant::count() + Encadrant::count(), // Total étudiants + encadrants
            'demandes_en_attente' => Demande::whereHas('stage', function ($query) {
                $query->where('status', 'en_attente');
            })->count(), // Demandes avec stage en attente
            'soutenances_semaine' => Soutenance::whereBetween('date_soutenance', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(), // Soutenances de la semaine
            'entreprises_partenaires' => 89, // Statique (aucun modèle Entreprise fourni)
        ];

        // Données pour les cartes de fonctionnalités
        $nouvelles_inscriptions = Etudiant::where('created_at', '>=', now()->subDay())->count() +
                                 Encadrant::where('created_at', '>=', now()->subDay())->count(); // Inscriptions dernières 24h
        $demandes_aujourd_hui = Demande::whereDate('created_at', today())->count(); // Demandes créées aujourd'hui
        $soutenances_programmees = Soutenance::where('date_soutenance', '>=', now())->count(); // Soutenances futures

        // Prochaine soutenance
        $prochaine_soutenance = Soutenance::where('date_soutenance', '>=', now())
            ->orderBy('date_soutenance', 'asc')
            ->first();

        // Demandes récentes (par exemple, dernières 5 demandes)
        $demandesRecentes = Demande::with(['etudiant', 'stage'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Soutenances proches (par exemple, dans les 7 prochains jours)
        $soutenancesProches = Soutenance::with(['stage.etudiant', 'encadrant'])
            ->whereBetween('date_soutenance', [now(), now()->addDays(7)])
            ->orderBy('date_soutenance', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'nouvelles_inscriptions',
            'demandes_aujourd_hui',
            'soutenances_programmees',
            'prochaine_soutenance',
            'demandesRecentes',
            'soutenancesProches'
        ));
    }
}
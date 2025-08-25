<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Rapport; // Modification ici - utilisez le bon namespace

class EtudiantNotificationController extends Controller
{
      public function __construct()
    {
        $this->middleware('auth:etudiant');
    }

      public function index()
    {
        $etudiant = Auth::guard('etudiant')->user();
        
        // Debug: Vérifiez d'abord l'étudiant
        \Log::debug("Étudiant ID: ".$etudiant->id);

        // 1. Récupérez les notifications
        $notifications = $etudiant->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // 2. Récupérez les rapports avec commentaires (METHODE VERIFIÉE)
        $rapports = Rapport::with(['encadrant' => function($query) {
                $query->select('id', 'prenomEnc', 'nomEnc');
            }])
            ->where('etudiant_id', $etudiant->id)
            ->whereNotNull('commentaire_encadrant')
            ->orderBy('commented_at', 'desc')
            ->get();

        // Debug crucial
        \Log::debug("Nombre de rapports avec commentaires trouvés: ".$rapports->count());
        foreach($rapports as $rapport) {
            \Log::debug("Rapport ID: ".$rapport->id." - Commentaire: ".$rapport->commentaire_encadrant);
        }

        return view('etudiant.notifications.index', [
            'notifications' => $notifications,
            'rapports' => $rapports
        ]);
    }

 public function markAsRead(Request $request, $id)
    {
        $etudiant = Auth::guard('encadrant')->user();
        DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', $etudiant->id)
            ->update(['is_read' => true]);

        \Log::info('Notification ID ' . $id . ' marquée comme lue pour l\'étudiant ID ' . $etudiant->id);

        return redirect()->back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllAsRead(Request $request)
    {
        $etudiant = Auth::guard('etudiant')->user();
        DB::table('notifications')
            ->where('user_id', $etudiant->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        \Log::info('Toutes les notifications marquées comme lues pour l\'étudiant ID ' . $etudiant->id);

        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
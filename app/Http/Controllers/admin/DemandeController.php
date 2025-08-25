<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Demande, Encadrant, Soutenance, Admin};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Log, Schema};
use Illuminate\Support\Facades\Storage;

class DemandeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $demandes = Demande::with(['etudiant.encadrant', 'stage.encadrant'])
            ->whereHas('stage', fn($query) => $query->whereIn('status', ['en_attente', 'approuve', 'refuse']))
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.demandes.index', compact('demandes'));
    }

    public function show($id)
    {
        $demande = Demande::with(['etudiant.encadrant', 'stage.encadrant'])->findOrFail($id);
        $encadrants = Encadrant::all();
        return view('admin.demandes.show', compact('demande', 'encadrants'));
    }

    public function edit($id)
    {
        $demande = Demande::with(['etudiant.encadrant', 'stage.encadrant'])->findOrFail($id);
        $encadrants = Encadrant::all();
        return view('admin.demandes.edit', compact('demande', 'encadrants'));
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $demande = Demande::with(['etudiant', 'stage'])->findOrFail($id);
            $admin = Auth::guard('admin')->user();

            if (!$admin) {
                throw new \Exception('Administrateur non authentifié');
            }

            $validated = $this->validateRequest($request);
            $this->logUpdateData($demande, $validated);

            // Mise à jour du stage
            $this->updateStage($demande->stage, $validated);

            // Mise à jour de la demande
            $demande->update([
                'admin_id' => $admin->id,
                'commentAdmin' => $validated['commentAdmin'] ?? null,
            ]);

            // Gestion de l'encadrant étudiant
            $this->handleStudentSupervisor($demande, $validated);

            DB::commit();
            \Cache::flush();

            return redirect()->route('admin.demandes.index')
                ->with('success', $this->getSuccessMessage($validated['status']));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour demande: '.$e->getMessage(), [
                'demande_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->withInput()->with('error', 'Erreur: '.$e->getMessage());
        }
    }

public function download(Demande $demande)
{
    try {
        if (!$demande->demande_fichier) {
            return back()->with('error', 'Aucun fichier associé à cette demande.');
        }

        $filePath = $demande->demande_fichier;
        if (!Storage::disk('public')->exists($filePath)) {
            return back()->with('error', 'Le fichier demandé n\'existe pas.');
        }

        return Storage::disk('public')->download($filePath);
    } catch (\InvalidArgumentException $e) {
        \Log::error('Erreur de configuration du disque public : ' . $e->getMessage());
        return back()->with('error', 'Erreur de configuration du stockage. Contactez l\'administrateur.');
    }
}
    
    // Méthodes privées

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'status' => 'required|in:approuve,refuse',
            'encadrant_id' => 'required_if:status,approuve|exists:encadrants,id',
            'commentAdmin' => 'nullable|string',
        ]);
    }

    private function logUpdateData(Demande $demande, array $validated): void
    {
        Log::info('Mise à jour demande', [
            'demande_id' => $demande->id,
            'etudiant_id' => $demande->etudiant_id,
            'stage_id' => $demande->stage->id,
            'status' => $validated['status'],
            'encadrant_id' => $validated['encadrant_id'] ?? null,
            'etudiant_encadrant_avant' => $demande->etudiant->encadrant_id,
            'stage_encadrant_avant' => $demande->stage->encadrant_id,
        ]);
    }

    private function updateStage($stage, array $validated): void
    {
        $stage->update([
            'status' => $validated['status'],
            'encadrant_id' => $validated['status'] === 'approuve' 
                ? $validated['encadrant_id'] 
                : null,
        ]);
    }

    private function handleStudentSupervisor(Demande $demande, array $validated): void
    {
        if ($validated['status'] === 'approuve' && isset($validated['encadrant_id'])) {
            $this->assignSupervisorToStudent($demande, $validated['encadrant_id']);
            
            // Vérification de cohérence
            $demande->refresh();
            if ($demande->etudiant->encadrant_id !== $demande->stage->encadrant_id) {
                throw new \Exception('Incohérence encadrant étudiant-stage après mise à jour');
            }
        } else {
            $this->removeSupervisorIfNoApprovedStages($demande);
        }
    }

    private function assignSupervisorToStudent(Demande $demande, int $encadrantId): void
    {
        try {
            // Double méthode pour garantir la mise à jour
            $updated = $demande->etudiant->update(['encadrant_id' => $encadrantId]);
            
            if (!$updated) {
                $updated = DB::table('etudiants')
                    ->where('id', $demande->etudiant_id)
                    ->update(['encadrant_id' => $encadrantId]);
            }

            if (!$updated) {
                throw new \Exception('Échec de la mise à jour de l\'encadrant étudiant');
            }

            Log::info('Encadrant attribué avec succès', [
                'etudiant_id' => $demande->etudiant_id,
                'encadrant_id' => $encadrantId
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur attribution encadrant', [
                'error' => $e->getMessage(),
                'etudiant_id' => $demande->etudiant_id
            ]);
            throw $e;
        }
    }

    private function removeSupervisorIfNoApprovedStages(Demande $demande): void
    {
        $hasOtherApproved = $demande->etudiant->stages()
            ->where('status', 'approuve')
            ->where('id', '!=', $demande->stage->id)
            ->exists();

        if (!$hasOtherApproved) {
            $demande->etudiant->update(['encadrant_id' => null]);
            Log::info('Encadrant retiré', ['etudiant_id' => $demande->etudiant_id]);
        }
    }

    private function getSuccessMessage(string $status): string
    {
        return $status === 'approuve' 
            ? 'Demande approuvée et encadrant attribué avec succès.' 
            : 'Demande refusée avec succès.';
    }
}
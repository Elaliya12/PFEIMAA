<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Soutenance;
use App\Models\Stage;
use App\Models\Encadrant;
use Illuminate\Http\Request;

class SoutenanceController extends Controller
{
    public function index()
    {
        $soutenances = Soutenance::with('stage.etudiant', 'encadrant')->paginate(10);
        return view('admin.soutenances.index', compact('soutenances'));
    }

    public function create()
    {
        // Récupérer les IDs des encadrants déjà assignés à une soutenance
        $assignedEncadrantIds = Soutenance::pluck('encadrant_id')->filter()->unique()->toArray();

        // Récupérer les stages sans soutenance associée et avec un encadrant
        $stages = Stage::with('etudiant', 'encadrant')
            ->whereIn('status', ['approuve', 'en_cours', 'termine'])
            ->whereNotNull('encadrant_id') // Ajout pour éviter les stages sans encadrant
            ->doesntHave('soutenance')
            ->get();

        // Récupérer les encadrants non assignés à une soutenance
        $encadrants = Encadrant::whereNotIn('id', $assignedEncadrantIds)->get();

        // Débogage
        if ($stages->isEmpty()) {
            \Log::info('Aucun stage éligible trouvé', [
                'statuses' => ['approuve', 'en_cours', 'termine'],
                'total_stages' => Stage::count(),
                'stages_with_soutenance' => Stage::has('soutenance')->count(),
            ]);
        }

        return view('admin.soutenances.create', compact('stages', 'encadrants'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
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
                'date_soutenance' => 'required|date|after_or_equal:today',
                'heure' => 'required',
                'sale' => 'required|string|max:255', // Corrigé : 'sale' → 'salle'
                'jury' => 'nullable|string|max:255',
            ]);

            Soutenance::create([
                'stage_id' => $request->stage_id,
                'encadrant_id' => $request->encadrant_id,
                'date_soutenance' => $request->date_soutenance,
                'heure' => $request->heure,
                'sale' => $request->sale, // Corrigé : 'sale' → 'salle'
                'administrateur_id' => auth('admin')->user()->id,
                'jury' => $request->jury,
            ]);

            return redirect()->route('admin.soutenances.index')->with('success', 'Soutenance planifiée avec succès.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation lors de la création de la soutenance : ' . json_encode($e->errors()), [
                'request_data' => $request->all(),
                'user' => auth('admin')->user(),
            ]);
            return redirect()->back()->withErrors($e->errors())->withInput()->with('error', 'Veuillez corriger les erreurs dans le formulaire.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création de la soutenance : ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'user' => auth('admin')->user(),
            ]);
            return redirect()->back()->with('error', 'Une erreur inattendue est survenue. Veuillez réessayer.');
        }
    }

    public function edit($id)
    {
        $soutenance = Soutenance::with('stage.etudiant', 'stage.encadrant')->findOrFail($id);

        // Récupérer les IDs des encadrants assignés à d'autres soutenances
        $assignedEncadrantIds = Soutenance::where('id', '!=', $id)
            ->pluck('encadrant_id')
            ->filter()
            ->unique()
            ->toArray();

        // Récupérer les encadrants non assignés, plus l'encadrant actuel
        $encadrants = Encadrant::whereNotIn('id', $assignedEncadrantIds)
            ->orWhere('id', $soutenance->encadrant_id)
            ->get();

        // Récupérer les stages
        $stages = Stage::with('etudiant', 'encadrant')
            ->whereIn('status', ['approuve', 'en_cours', 'termine'])
            ->whereNotNull('encadrant_id') // Ajout pour éviter les stages sans encadrant
            ->get();

        return view('admin.soutenances.edit', compact('soutenance', 'stages', 'encadrants'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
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
                'date_soutenance' => 'required|date|after_or_equal:today',
                'heure' => 'required',
                'sale' => 'required|string|max:255', // Corrigé : 'sale' → 'salle'
                'jury' => 'nullable|string|max:255',
            ]);

            $soutenance = Soutenance::findOrFail($id);
            $soutenance->update([
                'stage_id' => $request->stage_id,
                'encadrant_id' => $request->encadrant_id,
                'date_soutenance' => $request->date_soutenance,
                'heure' => $request->heure,
                'sale' => $request->sale, // Corrigé : 'sale' → 'salle'
                'administrateur_id' => auth('admin')->user()->id,
                'jury' => $request->jury,
            ]);

            return redirect()->route('admin.soutenances.index')->with('success', 'Soutenance mise à jour avec succès.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation lors de la mise à jour de la soutenance : ' . json_encode($e->errors()), [
                'request_data' => $request->all(),
                'user' => auth('admin')->user(),
            ]);
            return redirect()->back()->withErrors($e->errors())->withInput()->with('error', 'Veuillez corriger les erreurs dans le formulaire.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la mise à jour de la soutenance : ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'user' => auth('admin')->user(),
            ]);
            return redirect()->back()->with('error', 'Une erreur inattendue est survenue. Veuillez réessayer.');
        }
    }

    public function destroy($id)
    {
        $soutenance = Soutenance::findOrFail($id);
        $soutenance->delete();

        return redirect()->route('admin.soutenances.index')->with('success', 'Soutenance supprimée avec succès.');
    }

    public function enregistrerNote(Request $request, $id)
    {
        $request->validate([
            'note' => 'required|numeric|min:0|max:20',
        ]);

        $soutenance = Soutenance::findOrFail($id);
        $soutenance->update([
            'note' => $request->note,
        ]);

        return redirect()->route('admin.soutenances.index')->with('success', 'Note enregistrée avec succès.');
    }
}
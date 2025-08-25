<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Convention;
use App\Models\Stage;
use App\Notifications\ConventionAdded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ConventionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Afficher la liste des conventions
     */
    public function index()
    {
        $conventions = Convention::with(['stage.etudiant', 'administrateur'])->paginate(10);
        return view('admin.conventions.index', compact('conventions'));
    }

    /**
     * Afficher le formulaire de création d'une convention
     */
    public function create()
    {
        $stages = Stage::with('etudiant')->get();
        return view('admin.conventions.create', compact('stages'));
    }

    /**
     * Enregistrer une nouvelle convention
     */
    public function store(Request $request)
    {
        $request->validate([
            'stage_id' => 'required|exists:stages,id',
            'fichier' => 'required|file|mimes:pdf|max:2048',
            'description' => 'nullable|string|max:255',
        ]);

        // Stocker le fichier
        $file = $request->file('fichier');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('conventions', $fileName, 'public');

        // Créer la convention
        $convention = Convention::create([
            'stage_id' => $request->stage_id,
            'nom_fichier' => $file->getClientOriginalName(),
            'path_fichier' => $filePath,
            'description' => $request->description,
            'administrateur_id' => Auth::guard('admin')->id(),
        ]);

        // Notifier l'étudiant
        $stage = Stage::findOrFail($request->stage_id);
        $etudiant = $stage->etudiant;
        if ($etudiant) {
            $etudiant->notify(new ConventionAdded($convention));
        }

        return redirect()->route('admin.conventions.index')->with('success', 'Convention ajoutée avec succès.');
    }

    /**
     * Afficher le formulaire de modification d'une convention
     */
    public function edit($id)
    {
        $convention = Convention::findOrFail($id);
        $stages = Stage::with('etudiant')->get();
        return view('admin.conventions.edit', compact('convention', 'stages'));
    }

    /**
     * Mettre à jour une convention
     */
    public function update(Request $request, $id)
    {
        $convention = Convention::findOrFail($id);

        $request->validate([
            'stage_id' => 'required|exists:stages,id',
            'fichier' => 'nullable|file|mimes:pdf|max:2048',
            'description' => 'nullable|string|max:255',
        ]);

        $data = [
            'stage_id' => $request->stage_id,
            'description' => $request->description,
            'administrateur_id' => Auth::guard('admin')->id(),
        ];

        if ($request->hasFile('fichier')) {
            // Supprimer l'ancien fichier s'il existe
            if ($convention->path_fichier && Storage::disk('public')->exists($convention->path_fichier)) {
                Storage::disk('public')->delete($convention->path_fichier);
            }

            // Stocker le nouveau fichier
            $file = $request->file('fichier');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('conventions', $fileName, 'public');

            $data['nom_fichier'] = $file->getClientOriginalName();
            $data['path_fichier'] = $filePath;
        }

        $convention->update($data);

        return redirect()->route('admin.conventions.index')->with('success', 'Convention mise à jour avec succès.');
    }

    /**
     * Supprimer une convention
     */
    public function destroy($id)
    {
        $convention = Convention::findOrFail($id);

        // Supprimer le fichier s'il existe
        if ($convention->path_fichier && Storage::disk('public')->exists($convention->path_fichier)) {
            Storage::disk('public')->delete($convention->path_fichier);
        }

        $convention->delete();

        return redirect()->back()->with('success', 'Convention supprimée avec succès.');
    }

    /**
     * Télécharger une convention
     */
    public function download($id)
    {
        $convention = Convention::findOrFail($id);
        $filePath = storage_path('app/public/' . $convention->path_fichier);

        if (!file_exists($filePath)) {
            return back()->with('error', 'Le fichier n\'existe pas.');
        }

        return response()->download($filePath, $convention->nom_fichier);
    }
}
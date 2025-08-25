<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Encadrant;
use App\Models\Administrateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::paginate(10);
        $encadrants = Encadrant::paginate(10);
        $administrateurs = Administrateur::paginate(10);

        return view('admin.gestion_utilisateurs', compact('etudiants', 'encadrants', 'administrateurs'));
    }

    public function create($type)
    {
        return view('admin.gestion_utilisateurs_form', [
            'type' => $type,
            'user' => $this->getEmptyUserObject($type),
            'isEdit' => false
        ]);
    }

    public function store(Request $request, $type)
    {
        $rules = $this->getValidationRules($type);
        $request->validate($rules);

        try {
            $userData = $this->prepareUserData($request, $type);

            // Création de l'utilisateur
            switch ($type) {
                case 'etudiant':
                    $user = Etudiant::create($userData);
                    break;
                case 'encadrant':
                    $user = Encadrant::create($userData);
                    break;
                case 'administrateur':
                    $user = Administrateur::create($userData);
                    break;
                default:
                    throw new \Exception('Type d\'utilisateur invalide');
            }

            return redirect()->route('admin.users.index')
                   ->with('success', 'Utilisateur créé avec succès.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création de l’utilisateur : ' . $e->getMessage(), [
                'type' => $type,
                'request_data' => $request->all(),
            ]);
            return back()->with('error', 'Erreur lors de la création de l’utilisateur : ' . $e->getMessage());
        }
    }

    public function edit($type, $id)
    {
        $user = $this->findUser($type, $id);
        return view('admin.gestion_utilisateurs_form', [
            'type' => $type,
            'user' => $user,
            'isEdit' => true
        ]);
    }

    public function update(Request $request, $type, $id)
    {
        $rules = $this->getValidationRules($type, $id);
        $request->validate($rules);

        try {
            $user = $this->findUser($type, $id);
            $userData = $this->prepareUserData($request, $type, true);

            $user->update($userData);

            return redirect()->route('admin.users.index')
                   ->with('success', 'Utilisateur mis à jour avec succès.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la mise à jour de l’utilisateur : ' . $e->getMessage(), [
                'type' => $type,
                'id' => $id,
                'request_data' => $request->all(),
            ]);
            return back()->with('error', 'Erreur lors de la mise à jour de l’utilisateur : ' . $e->getMessage());
        }
    }

    public function destroy($type, $id)
    {
        try {
            $user = $this->findUser($type, $id);

            // Supprimer la photo existante pour les étudiants
            if ($type === 'etudiant' && $user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            $user->delete();

            return redirect()->route('admin.users.index')
                   ->with('success', 'Utilisateur supprimé avec succès.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la suppression de l’utilisateur : ' . $e->getMessage(), [
                'type' => $type,
                'id' => $id,
            ]);
            return back()->with('error', 'Erreur lors de la suppression de l’utilisateur : ' . $e->getMessage());
        }
    }

    // Méthodes privées helpers

    private function getEmptyUserObject($type)
    {
        $user = new \stdClass();
        $prefix = $this->getFieldPrefix($type);

        $user->{"nom{$prefix}"} = '';
        $user->{"prenom{$prefix}"} = '';
        $user->{"email{$prefix}"} = '';
        
        if ($type === 'etudiant') {
            $user->cne = '';
            $user->filaire = '';
            $user->niveau = '';
            $user->photo = null;
        } elseif ($type === 'encadrant') {
            $user->numEnc = '';
            $user->role = '';
            $user->departement = '';
        }

        return $user;
    }

    private function getValidationRules($type, $id = null)
    {
        $prefix = $this->getFieldPrefix($type);
        $emailField = "email{$prefix}";
        $passwordField = $type === 'administrateur' ? 'motDePasse' : "motDePasse{$prefix}";
        $table = $type === 'administrateur' ? 'administrateurs' : $type . 's';

        $rules = [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => "required|email|unique:{$table},{$emailField}" . ($id ? ",{$id}" : ''),
            $passwordField => ($id ? 'nullable' : 'required') . '|string|min:8',
        ];

        if ($type === 'etudiant') {
            $rules['cne'] = "required|string|unique:etudiants,cne" . ($id ? ",{$id}" : '');
            $rules['filaire'] = 'required|in:GI,GEM,GC';
            $rules['niveau'] = 'required|in:1,2,3';
            $rules['photo'] = 'nullable|image|mimes:jpeg,png,jpg|max:2048';
        } elseif ($type === 'encadrant') {
            $rules['numEnc'] = "required|string|unique:encadrants,numEnc" . ($id ? ",{$id}" : '');
            $rules['roleEnc'] = 'required|in:Professeur,Chercheur,Professionnel';
            $rules['departement'] = 'required|in:Informatique,Mécanique,Électrique';
        }

        return $rules;
    }

    private function prepareUserData(Request $request, $type, $isUpdate = false)
    {
        $prefix = $this->getFieldPrefix($type);
        $passwordField = $type === 'administrateur' ? 'motDePasse' : "motDePasse{$prefix}";

        $data = [
            "nom{$prefix}" => $request->nom,
            "prenom{$prefix}" => $request->prenom,
            "email{$prefix}" => strtolower($request->email), // Normaliser l'email en minuscules
        ];

        if ($type === 'etudiant') {
            if (!$isUpdate || $request->filled($passwordField)) {
                $data['motDePasseEt'] = Hash::make($request->$passwordField);
            }
            $data['cne'] = $request->cne;
            $data['filaire'] = $request->filaire;
            $data['niveau'] = $request->niveau;

            // Gérer le téléchargement de la photo
            if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
                // Supprimer l'ancienne photo si elle existe (pour mise à jour)
                if ($isUpdate && $user = Etudiant::find($request->route('id'))) {
                    if ($user->photo) {
                        Storage::disk('public')->delete($user->photo);
                    }
                }
                $path = $request->file('photo')->store('photos/etudiants', 'public');
                $data['photo'] = $path;
            } elseif ($request->hasFile('photo') && !$request->file('photo')->isValid()) {
                \Log::warning('Invalid photo file uploaded', [
                    'type' => $type,
                    'file' => $request->file('photo')->getClientOriginalName(),
                    'error' => $request->file('photo')->getErrorMessage(),
                ]);
            }
        } elseif ($type === 'encadrant') {
            if (!$isUpdate || $request->filled($passwordField)) {
                $data['motDePasseEnc'] = Hash::make($request->$passwordField);
            }
            $data['numEnc'] = $request->numEnc;
            $data['role'] = $request->roleEnc;
            $data['departement'] = $request->departement;
        } elseif ($type === 'administrateur') {
            if (!$isUpdate || $request->filled($passwordField)) {
                $data['motDePasse'] = Hash::make($request->$passwordField);
            }
        }

        return $data;
    }

    private function findUser($type, $id)
    {
        return match ($type) {
            'etudiant' => Etudiant::findOrFail($id),
            'encadrant' => Encadrant::findOrFail($id),
            'administrateur' => Administrateur::findOrFail($id),
            default => throw new \Exception('Type d\'utilisateur invalide'),
        };
    }

    private function getFieldPrefix($type)
    {
        return match ($type) {
            'administrateur' => 'Ad',
            'etudiant' => 'Et',
            'encadrant' => 'Enc',
            default => '',
        };
    }
}
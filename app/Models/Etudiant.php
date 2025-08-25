<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Etudiant extends Authenticatable
{
    use Notifiable;

    protected $table = 'etudiants';

    protected $fillable = [
        'user_id',
        'nomEt',
        'prenomEt',
        'emailEt',
        'cne',
        'motDePasseEt',
        'filaire',
        'niveau',
        'encadrant_id',
        'photo', // Ajouté
    ];

    protected $hidden = [
        'motDePasseEt',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->motDePasseEt;
    }

    public function setMotDePasseEtAttribute($value)
    {
        // Vérifier si la valeur est déjà un hachage
        if ($value && !Hash::needsRehash($value)) {
            $this->attributes['motDePasseEt'] = $value; // Utiliser tel quel
        } elseif ($value) {
            $this->attributes['motDePasseEt'] = Hash::make($value); // Hacher si nécessaire
        }
    }
public function soutenances()
{
    return $this->hasMany(Soutenance::class, 'etudiant_id');
}// Dans app/Models/Etudiant.php
public function rapports()
{
    return $this->hasMany(Rapport::class, 'etudiant_id')->with('encadrant');
}

    public function demandes()
    {
        return $this->hasMany(Demande::class, 'etudiant_id');
    }

    public function stage()
    {
        return $this->hasOne(Stage::class, 'etudiant_id')->withDefault([
            'entreprise' => 'Non attribué',
            'status' => 'non_attribue',
            'date_debut' => null,
            'date_fin' => null
        ]);
    }
   public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function encadrant()
    {
        return $this->belongsTo(Encadrant::class, 'encadrant_id');
    }

 
public function hasValidPhoto()
    {
        $photoPath = public_path($this->photo);
        \Log::info('Checking photo existence', ['path' => $photoPath, 'exists' => file_exists($photoPath)]);
        return $this->photo && file_exists($photoPath);
    }
}
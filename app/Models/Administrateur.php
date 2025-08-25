<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Administrateur extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'user_id',
        'nomAd', 
        'prenomAd', 
        'emailA', 
        'motDePasse'
    ];

    protected $hidden = ['motDePasse'];

    // Indiquer le champ utilisé pour le mot de passe
    public function getAuthPassword()
    {
        return $this->motDePasse;
    }

    // Indiquer le champ utilisé pour l'identifiant
    public function getAuthIdentifierName()
    {
        return 'emailA';
    }

    /**
     * Relation avec les soutenances planifiées
     */
     public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function soutenances() 
    {
        return $this->hasMany(Soutenance::class, 'administrateur_id');
    }

    /**
     * Relation avec les demandes traitées
     */
    public function demandesTraitees()
    {
        return $this->hasMany(Demande::class, 'admin_id');
    }
}
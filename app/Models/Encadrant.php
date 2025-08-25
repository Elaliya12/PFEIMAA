<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Encadrant extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nomEnc', 
        'prenomEnc', 
        'emailEnc', 
        'motDePasseEnc',
        'numEnc', 
        'role', 
        'departement'
    ];

    protected $hidden = ['motDePasseEnc', 'remember_token'];

    // Supprimer le mutator pour éviter le double hachage
    // public function setMotDePasseEncAttribute($value)
    // {
    //     $this->attributes['motDePasseEnc'] = bcrypt($value);
    // }

    // Relations
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function soutenances()
    {
        return $this->hasMany(Soutenance::class);
    }

    public function rapports()
    {
        return $this->hasManyThrough(
            Rapport::class,
            Etudiant::class,
            'encadrant_id',
            'etudiant_id',
            'id',
            'id'
        );
    }

    public function rapportsEnAttente()
    {
        return $this->etudiants()
            ->with('rapports')
            ->get()
            ->pluck('rapports')
            ->flatten()
            ->where('statut', 'en_attente');
    }

    public function rapportsEtudiants()
    {
        return $this->hasManyThrough(
            Rapport::class,
            Etudiant::class,
            'encadrant_id',
            'etudiant_id',
            'id',
            'id'
        );
    }

    public function soutenancesEtudiants()
    {
        return $this->hasManyThrough(
            Soutenance::class,
            Etudiant::class,
            'encadrant_id',
            'stage_id',
            'id',
            'id'
        )->through('stage');
    }

    // Authentification
    public function getAuthPassword()
    {
        return $this->motDePasseEnc;
    }

    public function getAuthIdentifierName()
    {
        return 'emailEnc';
    }
}
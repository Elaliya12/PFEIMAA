<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'encadrant_id',
        'titre',
        'fichier_rapport',
        'date_depot',
        'statut',
        'commentaire_encadrant',
        'commented_at'
    ];

    protected $dates = [
        'commented_at'
    ];

    protected $attributes = [
        'statut' => 'en_attente',
    ];

    protected $casts = [
        'date_depot' => 'date',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function encadrant()
    {
        return $this->belongsTo(Encadrant::class);
    }
     public function comments()
       {
           return $this->hasMany(Comment::class);
       }
}
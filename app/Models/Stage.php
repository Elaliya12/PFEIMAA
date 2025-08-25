<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'encadrant_id',
        'entreprise',
        'status',
        'date_debut',
        'date_fin',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }
   
    public function encadrant()
    {
        return $this->belongsTo(Encadrant::class);
    }

    public function rapport()
    {
        return $this->hasOne(Rapport::class);
    }

    public function soutenance()
    {
        return $this->hasOne(Soutenance::class, 'stage_id');
    }
    public function demande()
    {
        return $this->hasOne(Demande::class, 'stage_id');
    }
}
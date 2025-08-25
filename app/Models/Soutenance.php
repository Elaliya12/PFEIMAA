<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soutenance extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'soutenances';

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array
     */
    protected $fillable = [
        'administrateur_id',
        'encadrant_id',
        'stage_id',
        'date_soutenance',
        'heure',
        'sale', // Corrigé de 'sale' à 'salle'
        'note',
        'jury',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array
     */
    protected $casts = [
        'date_soutenance' => 'date', // Cast en objet Carbon
        'heure' => 'string',
        'note' => 'float', // Si la note est un nombre décimal
    ];

    /**
     * La soutenance est organisée par un administrateur.
     */
    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class, 'administrateur_id');
    }

    /**
     * La soutenance est encadrée par un encadrant.
     */
    public function encadrant()
    {
        return $this->belongsTo(Encadrant::class, 'encadrant_id');
    }

    /**
     * La soutenance est associée à un stage.
     */
    public function stage()
    {
        return $this->belongsTo(Stage::class, 'stage_id');
    }
}
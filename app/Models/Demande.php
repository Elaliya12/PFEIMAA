<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'stage_id',
        'admin_id', // Ajoutez cette ligne
        'typeProjet',
        'commentAdmin',
        'dateSoumission',
        'demande_fichier',
    ];

    protected $casts = [
        'dateSoumission' => 'date',
    ];
    /**
     * Une demande appartient à un étudiant.
     */
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    /**
     * Une demande est liée à un stage.
     */
    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
    public function administrateur()
{
    return $this->belongsTo(Administrateur::class, 'admin_id');
}
}

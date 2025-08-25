<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Convention extends Model
{
    protected $fillable = [
        'stage_id',
        'nom_fichier',
        'path_fichier',
        'description',
        'administrateur_id',
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class);
    }
}
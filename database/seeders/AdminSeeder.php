<?php

namespace Database\Seeders;

use App\Models\Administrateur;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Administrateur::create([
            'nomAd' => 'Admin',
            'prenomAd' => 'Principal',
            'emailA' => 'admin@ucd.com',
            'motDePasse' => bcrypt('password12'), // Mot de passe haché
        ]);
    }
}
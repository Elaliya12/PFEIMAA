<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Administrateur;
use App\Models\Etudiant;
use App\Models\Encadrant;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Admin
        Administrateur::create([
            'nomAd' => 'Admin',
            'prenomAd' => 'Principal',
            'emailA' => 'admin@ucd.ac.ma',
            'motDePasse' => Hash::make('password'),
        ]);

        // Etudiant
        Etudiant::create([
            'nomEt' => 'Etudiant',
            'prenomEt' => 'Test',
            'emailEt' => 'etudiant@ucd.ac.ma',
            'cne' => 'CNE123',
            'motDePasseEt' => Hash::make('password'),
            'filaire' => 'GI',
            'niveau' => '2',
        ]);

        // Encadrant
        Encadrant::create([
            'nomEnc' => 'Encadrant',
            'prenomEnc' => 'Test',
            'emailEnc' => 'encadrant@ucd.ac.ma',
            'motDePasseEnc' => Hash::make('password'),
            'numEnc' => 'ENC123',
            'role' => 'Professeur',
            'departement' => 'Informatique',
        ]);
    }
}
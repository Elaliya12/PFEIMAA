<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStagesTable extends Migration
{
    public function up()
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etudiant_id');
            $table->unsignedBigInteger('encadrant_id')->nullable(); // Rendu nullable
            $table->string('entreprise');
            $table->enum('status', ['en_attente', 'approuve', 'refuse', 'en_cours', 'termine', 'abandonne'])->default('en_attente');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->timestamps();
            // Définir les clés étrangères

            $table->unsignedBigInteger('encadrant_id')->nullable();
$table->foreign('encadrant_id')->references('id')->on('encadrants')->onDelete('set null');
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
           
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('stages');
    }
    
}

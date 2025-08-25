<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRapportsTable extends Migration
{
    public function up()
    {
        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etudiant_id');
            $table->unsignedBigInteger('encadrant_id');
            $table->string('titre');
            $table->string('fichier_rapport');
            $table->date('date_depot');
            $table->string('statut')->default('en_attente');
            $table->text('commentaire_encadrant')->nullable();
            $table->timestamp('commented_at')->nullable();
            $table->timestamps();

            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
            $table->foreign('encadrant_id')->references('id')->on('encadrants')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rapports');
    }
}
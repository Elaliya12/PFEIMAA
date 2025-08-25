<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSoutenancesTable extends Migration
{
    public function up()
    {
        Schema::create('soutenances', function (Blueprint $table) {
            $table->id();
                $table->foreignId('etudiant_id')->constrained()->onDelete('cascade');
             $table->foreignId('etudiant_id')->constrained()->onDelete('cascade');

            $table->unsignedBigInteger('administrateur_id');
            $table->unsignedBigInteger('encadrant_id');
            $table->date('date_soutenance');
            $table->time('heure');
            $table->string('sale');
            $table->integer('note')->nullable();
            $table->timestamps();

            // Définir les clés étrangères
            $table->foreign('administrateur_id')->references('id')->on('administrateurs')->onDelete('cascade');
            $table->foreign('encadrant_id')->references('id')->on('encadrants')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('soutenances');
    }
}

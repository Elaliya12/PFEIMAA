<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDemandesTable extends Migration
{
    public function up()
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etudiant_id');
            $table->unsignedBigInteger('stage_id');
            $table->unsignedBigInteger('admin_id')->nullable(); // Ajouté pour correspondre au modèle
            // Dans CreateDemandesTable
            $table->enum('status', ['en_attente', 'approuve', 'refuse'])->default('en_attente');
            $table->string('typeProjet');
            $table->text('commentAdmin')->nullable();
            $table->date('dateSoumission');
            $table->timestamps();

            // Définir les clés étrangères
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');
            $table->foreign('stage_id')->references('id')->on('stages')->onDelete('cascade');
            $table->foreign('admin_id')->references('id')->on('administrateurs')->onDelete('set null');
        });
    }
    public function down()
    {
        Schema::dropIfExists('demandes');
    }
}

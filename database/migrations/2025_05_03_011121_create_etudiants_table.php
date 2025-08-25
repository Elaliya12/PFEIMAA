<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEtudiantsTable extends Migration
{
    public function up()
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('nomEt');
            $table->string('prenomEt');
            $table->string('emailEt')->unique();
            $table->string('cne')->unique(); // CNE est unique
            $table->string('motDePasseEt');
            $table->string('filaire');
            $table->string('niveau');
            $table->string('photo')->nullable();
            $table->unsignedBigInteger('encadrant_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('etudiants');
    }


}

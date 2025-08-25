<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropCommentaireRapportsTable extends Migration
{

    public function up()
    {
        Schema::dropIfExists('commentaire_rapports');
    }

    public function down()
    {
        Schema::create('commentaire_rapports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rapport_id');
            $table->unsignedBigInteger('encadrant_id');
            $table->text('contenu');
            $table->string('type')->default('general');
            $table->timestamps();

            $table->foreign('rapport_id')->references('id')->on('rapports')->onDelete('cascade');
            $table->foreign('encadrant_id')->references('id')->on('encadrants')->onDelete('cascade');
        });
    }
}
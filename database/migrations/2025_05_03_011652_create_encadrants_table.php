<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEncadrantsTable extends Migration
{
    public function up()
    {
        Schema::create('encadrants', function (Blueprint $table) {
            $table->id();
            $table->string('nomEnc');
            $table->string('prenomEnc');
            $table->string('emailEnc')->unique();
            $table->string('motDePasseEnc');
            $table->string('numEnc');
            $table->string('role');
            $table->string('departement');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('encadrants');
    }
}

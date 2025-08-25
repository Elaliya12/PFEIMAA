<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEncadrantIdToEtudiantsTable extends Migration
{
    public function up()
    {
        Schema::table('etudiants', function (Blueprint $table) {
            $table->unsignedBigInteger('encadrant_id')->nullable()->after('niveau');
            $table->foreign('encadrant_id')->references('id')->on('encadrants')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('etudiants', function (Blueprint $table) {
            $table->dropForeign(['encadrant_id']);
            $table->dropColumn('encadrant_id');
        });
    }
}
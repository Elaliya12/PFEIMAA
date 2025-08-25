<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveStatusFromDemandesTable extends Migration
{
    public function up()
    {
        Schema::table('demandes', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }

    public function down()
    {
        Schema::table('demandes', function (Blueprint $table) {
            $table->enum('status', ['en_attente', 'approuve', 'refuse'])->default('en_attente')->after('stage_id');
        });
    }
}



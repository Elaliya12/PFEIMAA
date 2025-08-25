<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJuryToSoutenancesTable extends Migration
{
    public function up()
    {
        Schema::table('soutenances', function (Blueprint $table) {
            $table->string('jury')->nullable()->after('note');
        });
    }

    public function down()
    {
        Schema::table('soutenances', function (Blueprint $table) {
            $table->dropColumn('jury');
        });
    }
}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStageIdToSoutenancesTable extends Migration
{
    public function up()
    {
        Schema::table('soutenances', function (Blueprint $table) {
            $table->foreignId('stage_id')->nullable()->constrained('stages')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('soutenances', function (Blueprint $table) {
            $table->dropForeign(['stage_id']);
            $table->dropColumn('stage_id');
        });
    }
}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommentedAtToRapportsTable extends Migration
{
    public function up()
    {
        Schema::table('rapports', function (Blueprint $table) {
            $table->timestamp('commented_at')->nullable()->after('commentaire_encadrant');
        });
    }

    public function down()
    {
        Schema::table('rapports', function (Blueprint $table) {
            $table->dropColumn('commented_at');
        });
    }
}
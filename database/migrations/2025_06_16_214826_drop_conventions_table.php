<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class DropConventionsTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('conventions');
    }

    public function down()
    {
        // Laisser vide ou recréer la structure si nécessaire
    }
}
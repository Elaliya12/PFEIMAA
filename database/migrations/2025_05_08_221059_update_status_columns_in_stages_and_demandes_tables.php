<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateStatusColumnInStagesTable extends Migration
{
    public function up()
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->enum('status', ['en_attente', 'approuve', 'refuse', 'en_cours', 'termine', 'abandonne'])
                  ->default('en_attente')
                  ->change();
        });
    }

    public function down()
    {
        Schema::table('stages', function (Blueprint $table) {
            // Définir le type précédent ici, si nécessaire (par exemple, varchar ou ancien enum)
            $table->string('status')->default('en_attente')->change();
        });
    }
}
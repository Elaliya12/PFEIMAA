<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixStatusColumnInStagesTable extends Migration
{
    public function up()
    {
        // Modifier la colonne status pour utiliser le bon ENUM
        DB::statement("ALTER TABLE stages MODIFY COLUMN status ENUM('en_attente', 'approuve', 'refuse', 'en_cours', 'termine', 'abandonne') DEFAULT 'en_attente'");
    }

    public function down()
    {
        // Revenir à une colonne VARCHAR pour annuler
        DB::statement("ALTER TABLE stages MODIFY COLUMN status VARCHAR(255) NULL");
    }
}

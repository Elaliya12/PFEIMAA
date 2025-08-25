<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterStagesTableToMakeEncadrantIdNullable extends Migration
{
    public function up()
    {
        // Supprimer la contrainte étrangère
        DB::statement('ALTER TABLE stages DROP FOREIGN KEY stages_encadrant_id_foreign');

        // Modifier la colonne pour la rendre nullable
        DB::statement('ALTER TABLE stages MODIFY COLUMN encadrant_id BIGINT UNSIGNED NULL');

        // Recréer la contrainte étrangère
        DB::statement('ALTER TABLE stages ADD CONSTRAINT stages_encadrant_id_foreign FOREIGN KEY (encadrant_id) REFERENCES encadrants(id) ON DELETE SET NULL');
    }

    public function down()
    {
        // Supprimer la contrainte étrangère
        DB::statement('ALTER TABLE stages DROP FOREIGN KEY stages_encadrant_id_foreign');

        // Restaurer la colonne comme non nullable (attention : nécessite des données valides)
        DB::statement('ALTER TABLE stages MODIFY COLUMN encadrant_id BIGINT UNSIGNED NOT NULL');

        // Recréer la contrainte étrangère
        DB::statement('ALTER TABLE stages ADD CONSTRAINT stages_encadrant_id_foreign FOREIGN KEY (encadrant_id) REFERENCES encadrants(id) ON DELETE CASCADE');
    }
}
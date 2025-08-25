<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateNotificationsTableForLaravelCompatibility extends Migration
{
    public function up()
    {
        // // Supprimer la clé étrangère si elle existe
        // Schema::table('notifications', function (Blueprint $table) {
        //     // Vérifier si la clé étrangère existe
        //     $foreignKeys = DB::select("SELECT CONSTRAINT_NAME 
        //                               FROM information_schema.KEY_COLUMN_USAGE 
        //                               WHERE TABLE_NAME = 'notifications' 
        //                               AND COLUMN_NAME = 'user_id' 
        //                               AND CONSTRAINT_SCHEMA = ?", 
        //                               [DB::getDatabaseName()]);

        //     if (!empty($foreignKeys)) {
        //         $table->dropForeign(['user_id']);
        //     }
        // });

        // // Modifier la table pour correspondre à la structure standard de Laravel
        // Schema::table('notifications', function (Blueprint $table) {
        //     $table->uuid('id')->change(); // Changer id en UUID
        //     $table->string('type'); // Ajouter la colonne type
        //     $table->string('notifiable_type'); // Ajouter la colonne pour le type de notifiable
        //     $table->unsignedBigInteger('notifiable_id'); // Ajouter la colonne pour l'ID du notifiable
        //     $table->text('data'); // Ajouter la colonne pour les données JSON
        //     $table->timestamp('read_at')->nullable(); // Ajouter la colonne pour marquer comme lu

        //     // Supprimer les colonnes personnalisées si elles existent
        //     if (Schema::hasColumn('notifications', 'user_id')) {
        //         $table->dropColumn('user_id');
        //     }
        //     if (Schema::hasColumn('notifications', 'message')) {
        //         $table->dropColumn('message');
        //     }
        //     if (Schema::hasColumn('notifications', 'is_read')) {
        //         $table->dropColumn('is_read');
        //     }

        //     // Ajouter un index pour notifiable
        //     $table->index(['notifiable_type', 'notifiable_id']);
        // });
    }

    public function down()
    {
//         Schema::table('notifications', function (Blueprint $table) {
//             // Restaurer les colonnes personnalisées
//             $table->foreignId('user_id')->constrained('etudiants')->onDelete('cascade');
//             $table->text('message');
//             $table->boolean('is_read')->default(false);

//             // Supprimer les colonnes ajoutées si elles existent
//             if (Schema::hasColumn('notifications', 'type')) {
//                 $table->dropColumn('type');
//             }
//             if (Schema::hasColumn('notifications', 'notifiable_type')) {
//                 $table->dropColumn('notifiable_type');
//             }
//             if (Schema::hasColumn('notifications', 'notifiable_id')) {
//                 $table->dropColumn('notifiable_id');
//             }
//             if (Schema::hasColumn('notifications', 'data')) {
//                 $table->dropColumn('data');
//             }
//             if (Schema::hasColumn('notifications', 'read_at')) {
//                 $table->dropColumn('read_at');
//             }
//             if (Schema::hasIndex('notifications', ['notifiable_type', 'notifiable_id'])) {
//                 $table->dropIndex(['notifiable_type', 'notifiable_id']);
//             }

//             // Restaurer l'ID comme auto-incrémenté
//             $table->id()->change();
//         });
    }
}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Supprimer les doublons éventuels avant d'ajouter la contrainte unique
        \DB::statement('
            DELETE u1 FROM users u1
            INNER JOIN users u2 
            WHERE u1.id > u2.id 
            AND u1.phone = u2.phone 
            AND u1.phone IS NOT NULL
        ');

        Schema::table('users', function (Blueprint $table) {
            $table->unique('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['phone']);
        });
    }
};

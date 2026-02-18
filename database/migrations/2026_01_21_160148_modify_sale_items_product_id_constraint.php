<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            // Supprimer l'ancienne contrainte
            $table->dropForeign(['product_id']);
        });

        // Recréer la contrainte avec onDelete('restrict') pour préserver l'historique
        // Cela empêche la suppression d'un produit s'il a des ventes, mais permet la suppression normale des ventes
        DB::statement('ALTER TABLE sale_items ADD CONSTRAINT sale_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            // Supprimer la contrainte restrict
            $table->dropForeign(['product_id']);
        });

        // Recréer la contrainte avec cascade (comme avant)
        DB::statement('ALTER TABLE sale_items ADD CONSTRAINT sale_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE');
    }
};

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
        Schema::create('product_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['entree', 'sortie', 'ajustement']);
            $table->enum('mouvement_type', [
                // Entrées
                'reception_fournisseur',
                'retour_client',
                'inventaire_positif',
                'transfert_entrant',
                // Sorties
                'vente_client',
                'perte_casse',
                'inventaire_negatif',
                'transfert_sortant',
                // Ajustements
                'correction_erreur',
                'inventaire'
            ]);
            $table->integer('quantity');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->text('notes')->nullable();
            $table->string('reference')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_movements');
    }
};

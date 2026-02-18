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
        Schema::table('invitations', function (Blueprint $table) {
            // Rendre email nullable d'abord
            $table->string('email')->nullable()->change();

            // Ajouter les nouveaux champs
            $table->string('phone')->nullable()->after('email');
            $table->enum('type', ['email', 'phone'])->default('email')->after('phone');

            // Ajouter index pour phone
            $table->index('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropIndex(['phone']);
            $table->dropColumn(['phone', 'type']);
            $table->string('email')->nullable(false)->change();
        });
    }
};

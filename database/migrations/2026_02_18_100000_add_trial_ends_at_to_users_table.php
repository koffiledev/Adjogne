<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Date de fin d'essai gratuit pour la boutique (compte). Défini à l'inscription.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('trial_ends_at')->nullable()->after('subscription_plan');
        });

        $days = (int) (env('TRIAL_DAYS', 2));
        \DB::table('users')->whereNull('trial_ends_at')->orderBy('id')->chunk(100, function ($users) use ($days) {
            foreach ($users as $user) {
                $endsAt = \Carbon\Carbon::parse($user->created_at)->addDays($days);
                \DB::table('users')->where('id', $user->id)->update(['trial_ends_at' => $endsAt]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('trial_ends_at');
        });
    }
};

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
        Schema::table('drop_points', function (Blueprint $table) {
            $table->integer('receiver_collects_package_count')->default(0); // Gavėjas atsiima siuntą
            $table->integer('sender_hands_over_package_count')->default(0); // Siuntėjas perduoda siuntą
            $table->integer('carrier_picks_up_package_count')->default(0); // Vežėjas paima siuntą
            $table->integer('carrier_delivers_package_count')->default(0); // Vežėjas pristato siuntą
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drop_points', function (Blueprint $table) {
            $table->dropColumn([
                'receiver_collects_package_count',
                'sender_hands_over_package_count',
                'carrier_picks_up_package_count',
                'carrier_delivers_package_count',
            ]);
        });
    }
};

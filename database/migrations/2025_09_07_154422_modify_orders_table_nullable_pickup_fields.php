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
        Schema::table('orders', function (Blueprint $table) {
            // Drop foreign key constraints first
            $table->dropForeign(['pickup_city_id']);
            
            // Modify columns to be nullable
            $table->unsignedBigInteger('pickup_city_id')->nullable()->change();
            $table->unsignedBigInteger('pickup_id')->nullable()->change();
            
            // Re-add foreign key constraint with nullable support
            $table->foreign('pickup_city_id')->references('id')->on('cities')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop foreign key constraint
            $table->dropForeign(['pickup_city_id']);
            
            // Revert columns to not nullable
            $table->unsignedBigInteger('pickup_city_id')->nullable(false)->change();
            $table->unsignedBigInteger('pickup_id')->nullable(false)->change();
            
            // Re-add original foreign key constraint
            $table->foreign('pickup_city_id')->references('id')->on('cities')->onDelete('cascade');
        });
    }
};
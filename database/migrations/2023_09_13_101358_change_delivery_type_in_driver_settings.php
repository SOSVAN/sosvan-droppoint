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
        Schema::table('driver_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('delivery_type_id');

            $table->foreign('delivery_type_id')->references('id')->on('delivery_types');
            $table->dropColumn('delivery_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_settings', function (Blueprint $table) {
            $table->enum('delivery_type', ['Drop Point', 'Address'])->default('Drop Point');
            $table->dropForeign(['delivery_type_id']);
            $table->dropColumn('delivery_type_id');
        });
    }
};

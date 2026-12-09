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
        Schema::table('order_reservation_logs', function (Blueprint $table) {
            // Adding a 'status' column of type string with a default value
            $table->string('status')->after('driver_id')->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_reservation_logs', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};

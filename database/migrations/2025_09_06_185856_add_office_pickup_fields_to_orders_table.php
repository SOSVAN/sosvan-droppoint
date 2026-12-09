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
            $table->string('pickup_address')->nullable()->after('pickup_id');
            $table->string('pickup_address_city')->nullable()->after('pickup_address');
            $table->string('pickup_zip_code')->nullable()->after('pickup_address_city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['pickup_address', 'pickup_address_city', 'pickup_zip_code']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('drop_points', function (Blueprint $table) {
            // Priimamų siuntų tipai: ["standard"], ["non_standard"] arba abu. NULL = tik standartinės siuntos.
            $table->json('accepted_shipment_types')->nullable()->after('work_hours');
            // Punkto nuotrauka žemėlapio kortelei (kelias "public" diske).
            $table->string('photo')->nullable()->after('accepted_shipment_types');
        });
    }

    public function down(): void
    {
        Schema::table('drop_points', function (Blueprint $table) {
            $table->dropColumn(['accepted_shipment_types', 'photo']);
        });
    }
};

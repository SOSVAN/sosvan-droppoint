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
        Schema::table('business_senders', function (Blueprint $table) {
            $table->enum('pickup_preference', ['office', 'drop_point'])->default('drop_point')->after('bonus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_senders', function (Blueprint $table) {
            $table->dropColumn('pickup_preference');
        });
    }
};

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
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('business_sender_id')->nullable()->after('id');
            $table->unsignedBigInteger('sender_id')->nullable()->after('business_sender_id');
            $table->string('payer_type')->nullable()->after('sender_id')->comment('business, sender, guest');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['business_sender_id', 'sender_id', 'payer_type']);
        });
    }
};

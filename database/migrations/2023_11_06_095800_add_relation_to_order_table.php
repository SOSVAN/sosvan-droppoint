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
            $table->foreign('pickup_id')->references('id')->on('drop_points')->onDelete('cascade');
            $table->foreign('drop_off_id')->references('id')->on('drop_points')->onDelete('cascade');
            $table->string('sender_phone')->nullable();
            $table->boolean('reservation_extension')->default(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign('pickup_id');
            $table->dropForeign('drop_off_id');
            $table->dropColumn('sender_phone');
            $table->integer('reservation_extension')->default(0)->change();
        });
    }
};

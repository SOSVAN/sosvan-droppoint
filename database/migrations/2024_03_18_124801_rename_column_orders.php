<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('orders')->change();
//            $table->renameColumn('orders', 'order_id');
//            DB::statement('ALTER TABLE payments CHANGE COLUMN orders order_id VARCHAR(255)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->json('order_id')->change();
//            $table->renameColumn('order_id', 'orders');
        });
    }
};

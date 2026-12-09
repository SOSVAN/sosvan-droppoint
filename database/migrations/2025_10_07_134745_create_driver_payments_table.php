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
        Schema::create('driver_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade');
            $table->decimal('total_amount', 10, 2)->comment('Bendra sumokėta suma');
            $table->integer('orders_count')->default(0)->comment('Užsakymų kiekis');
            $table->timestamp('paid_at')->comment('Mokėjimo data');
            $table->timestamps();
            
            $table->index('driver_id');
            $table->index('paid_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_payments');
    }
};

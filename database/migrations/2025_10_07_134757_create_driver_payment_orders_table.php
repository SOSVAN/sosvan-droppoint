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
        Schema::create('driver_payment_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('driver_payments')->onDelete('cascade');
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->decimal('amount', 10, 2)->comment('Suma už šį užsakymą');
            $table->timestamps();
            
            $table->index('payment_id');
            $table->index('order_id');
            $table->unique(['payment_id', 'order_id']); // Vienas užsakymas negali būti priskirtas tam pačiam mokėjimui du kartus
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_payment_orders');
    }
};

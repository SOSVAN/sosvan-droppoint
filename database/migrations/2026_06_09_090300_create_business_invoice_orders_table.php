<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_invoice_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_invoice_id')->constrained('business_invoices')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->timestamps();

            $table->unique('order_id');
            $table->unique(['business_invoice_id', 'order_id'], 'business_invoice_order_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_invoice_orders');
    }
};

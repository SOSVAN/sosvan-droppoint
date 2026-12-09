<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_sender_id')->constrained('business_senders')->cascadeOnDelete();
            $table->string('invoice_number')->nullable()->unique();
            $table->date('period_start');
            $table->date('period_end');
            $table->string('status', 30)->default('open')->index();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['business_sender_id', 'period_start', 'period_end'], 'business_invoice_period_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_invoices');
    }
};

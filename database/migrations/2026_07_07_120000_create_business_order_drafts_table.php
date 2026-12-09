<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_order_drafts', function (Blueprint $table) {
            $table->id();
            $table->string('draft_id', 80)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('business_sender_id')->nullable()->constrained('business_senders')->nullOnDelete();
            $table->json('payload')->nullable();
            $table->json('order_ids')->nullable();
            $table->string('status', 32)->default('draft')->index();
            $table->string('last_event', 120)->nullable();
            $table->text('last_error')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'business_sender_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_order_drafts');
    }
};

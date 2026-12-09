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
        Schema::create('droppoint_warehouse_addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_sender_id');
            $table->string('address');
            $table->string('city')->nullable();
            $table->string('zip_code')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('business_sender_id')->references('id')->on('business_senders')->onDelete('cascade');
            
            // Indexes
            $table->index('business_sender_id');
            $table->index(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('droppoint_warehouse_addresses');
    }
};

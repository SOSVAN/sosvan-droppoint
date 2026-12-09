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
        Schema::create('business_senders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('business_name', 100); // Reduced from 255 to 100
            $table->string('business_code', 50)->unique();
            $table->string('business_phone', 20);
            $table->string('business_address', 150); // Reduced from 255 to 150
            $table->string('business_city', 100);
            $table->string('business_zip_code', 20);
            $table->string('vat_number', 50)->nullable();
            $table->string('company_registration_number', 50)->nullable();
            $table->text('business_description')->nullable();
            $table->string('business_type', 50)->nullable(); // Added max length
            $table->boolean('is_active')->default(true);
            $table->boolean('admin_verified')->default(false);
            $table->timestamp('admin_verified_at')->nullable();
            $table->unsignedBigInteger('verified_by_admin_id')->nullable();
            $table->decimal('bonus', 8, 2)->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('verified_by_admin_id')->references('id')->on('users')->onDelete('set null');
            
            // Optimized indexes - only essential ones
            $table->index('business_code');
            $table->index('business_city');
            $table->index(['is_active', 'admin_verified']); // Combined index for better performance
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_senders');
    }
};

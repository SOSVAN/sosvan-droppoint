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
        Schema::create('ex', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'weight' or 'size'
            $table->string('category'); // 'drop_point', 'address', 'udrop'
            $table->string('label'); // 'XS', 'S', 'M', 'L', 'XL' for size OR '0-5kg', '5-10kg' for weight
            $table->string('description')->nullable(); // dimensions for size, weight range for weight
            $table->decimal('min_value', 8, 2)->nullable(); // min weight or null for size
            $table->decimal('max_value', 8, 2)->nullable(); // max weight or null for size
            $table->decimal('price', 8, 2); // EUR
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing');
    }
};

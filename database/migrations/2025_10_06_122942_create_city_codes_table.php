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
        Schema::create('city_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->nullable()->constrained('cities')->onDelete('cascade');
            $table->string('city_name', 50); // For cities not in database
            $table->string('code_prefix', 10); // Kd, Kl, Vd, Vu, Vn, etc.
            $table->string('delivery_type', 20); // drop_point, udrop, address
            $table->integer('last_number')->default(0);
            $table->timestamps();
            
            $table->unique(['city_name', 'delivery_type']);
            $table->index(['code_prefix', 'delivery_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('city_codes');
    }
};

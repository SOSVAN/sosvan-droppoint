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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sender_id');
            $table->unsignedBigInteger('pickup_city_id');
            $table->unsignedBigInteger('pickup_id');
            $table->unsignedBigInteger('delivery_city_id');
            $table->unsignedBigInteger('drop_off_id')->nullable();
            $table->string('drop_off_address')->nullable();
            $table->unsignedBigInteger('delivery_type_id')->nullable();
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->decimal('price', 8, 2);
            $table->timestamp('reservation_start')->nullable();
            $table->integer('reservation_extension')->default(0);
            $table->string('shipment_code', 32)->unique()->nullable();
            $table->string('recipient_phone');
            $table->string('status')->index();
            $table->timestamps();

            $table->foreign('sender_id')->references('id')->on('senders')->onDelete('cascade');
            $table->foreign('pickup_city_id')->references('id')->on('cities')->onDelete('cascade');
            $table->index('pickup_city_id');
            $table->foreign('delivery_city_id')->references('id')->on('cities')->onDelete('cascade');
            $table->index('delivery_city_id');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
            $table->foreign('delivery_type_id')->references('id')->on('delivery_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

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
        Schema::table('orders', function (Blueprint $table) {
            // Vairuotojo mokėjimo suma (apskaičiuojama iš pricing)
            $table->decimal('driver_payment_amount', 8, 2)->nullable()->after('price');
            
            // Mokėjimo statusas: 'pending', 'paid'
            $table->enum('driver_payment_status', ['pending', 'paid'])
                  ->default('pending')
                  ->after('driver_payment_amount')
                  ->index(); // Index greičiau filtruoti
            
            // Kada sumokėta vairuotojui
            $table->timestamp('driver_paid_at')->nullable()->after('driver_payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'driver_payment_amount',
                'driver_payment_status',
                'driver_paid_at'
            ]);
        });
    }
};

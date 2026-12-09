<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('business_senders', 'monthly_billing_enabled')) {
            Schema::table('business_senders', function (Blueprint $table) {
                $table->boolean('monthly_billing_enabled')
                    ->default(false)
                    ->after('admin_verified');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('business_senders', 'monthly_billing_enabled')) {
            Schema::table('business_senders', function (Blueprint $table) {
                $table->dropColumn('monthly_billing_enabled');
            });
        }
    }
};

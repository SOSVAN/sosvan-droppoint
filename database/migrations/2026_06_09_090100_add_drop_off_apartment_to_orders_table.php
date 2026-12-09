<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'drop_off_apartment')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('drop_off_apartment', 50)
                    ->nullable()
                    ->after('drop_off_address');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'drop_off_apartment')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('drop_off_apartment');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('business_invoices', 'sequence')) {
            Schema::table('business_invoices', function (Blueprint $table) {
                $table->unsignedInteger('sequence')->default(1)->after('period_end');
            });
        }

        if (! $this->indexExists('business_invoices_business_sender_id_index')) {
            Schema::table('business_invoices', function (Blueprint $table) {
                $table->index('business_sender_id', 'business_invoices_business_sender_id_index');
            });
        }

        if ($this->indexExists('business_invoice_period_unique')) {
            Schema::table('business_invoices', function (Blueprint $table) {
                $table->dropUnique('business_invoice_period_unique');
            });
        }

        if (! $this->indexExists('business_invoice_period_sequence_unique')) {
            Schema::table('business_invoices', function (Blueprint $table) {
                $table->unique(
                    ['business_sender_id', 'period_start', 'period_end', 'sequence'],
                    'business_invoice_period_sequence_unique'
                );
            });
        }
    }

    public function down(): void
    {
        if ($this->indexExists('business_invoice_period_sequence_unique')) {
            Schema::table('business_invoices', function (Blueprint $table) {
                $table->dropUnique('business_invoice_period_sequence_unique');
            });
        }

        if (! $this->indexExists('business_invoice_period_unique')) {
            Schema::table('business_invoices', function (Blueprint $table) {
                $table->unique(['business_sender_id', 'period_start', 'period_end'], 'business_invoice_period_unique');
            });
        }

        if (Schema::hasColumn('business_invoices', 'sequence')) {
            Schema::table('business_invoices', function (Blueprint $table) {
                $table->dropColumn('sequence');
            });
        }
    }

    private function indexExists(string $indexName): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', 'business_invoices')
            ->where('index_name', $indexName)
            ->exists();
    }
};

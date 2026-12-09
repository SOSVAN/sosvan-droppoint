<?php

namespace App\Console\Commands;

use App\Models\BusinessInvoice;
use Illuminate\Console\Command;

class IssueBusinessMonthlyInvoices extends Command
{
    protected $signature = 'business-invoices:issue-monthly';

    protected $description = 'Mark finished monthly business invoices as issued.';

    public function handle(): int
    {
        $issuedCount = BusinessInvoice::query()
            ->where(BusinessInvoice::COL_STATUS, BusinessInvoice::STATUS_OPEN)
            ->whereDate(BusinessInvoice::COL_PERIOD_END, '<', now()->toDateString())
            ->update([
                BusinessInvoice::COL_STATUS => BusinessInvoice::STATUS_ISSUED,
                BusinessInvoice::COL_ISSUED_AT => now(),
            ]);

        $this->info("Issued {$issuedCount} business monthly invoices.");

        return self::SUCCESS;
    }
}

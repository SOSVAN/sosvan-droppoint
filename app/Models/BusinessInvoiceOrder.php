<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessInvoiceOrder extends Model
{
    protected $table = 'business_invoice_orders';

    protected $fillable = [
        'business_invoice_id',
        'order_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function businessInvoice(): BelongsTo
    {
        return $this->belongsTo(BusinessInvoice::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

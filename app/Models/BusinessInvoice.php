<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class BusinessInvoice extends Model
{
    use HasFactory;

    public const STATUS_OPEN = 'open';
    public const STATUS_ISSUED = 'issued';
    public const STATUS_PAID = 'paid';
    public const STATUS_CANCELLED = 'cancelled';

    public const COL_BUSINESS_SENDER_ID = 'business_sender_id';
    public const COL_INVOICE_NUMBER = 'invoice_number';
    public const COL_PERIOD_START = 'period_start';
    public const COL_PERIOD_END = 'period_end';
    public const COL_SEQUENCE = 'sequence';
    public const COL_STATUS = 'status';
    public const COL_TOTAL_AMOUNT = 'total_amount';
    public const COL_ISSUED_AT = 'issued_at';
    public const COL_DUE_AT = 'due_at';
    public const COL_PAID_AT = 'paid_at';

    protected $fillable = [
        self::COL_BUSINESS_SENDER_ID,
        self::COL_INVOICE_NUMBER,
        self::COL_PERIOD_START,
        self::COL_PERIOD_END,
        self::COL_SEQUENCE,
        self::COL_STATUS,
        self::COL_TOTAL_AMOUNT,
        self::COL_ISSUED_AT,
        self::COL_DUE_AT,
        self::COL_PAID_AT,
    ];

    protected $casts = [
        self::COL_PERIOD_START => 'date',
        self::COL_PERIOD_END => 'date',
        self::COL_SEQUENCE => 'integer',
        self::COL_TOTAL_AMOUNT => 'decimal:2',
        self::COL_ISSUED_AT => 'datetime',
        self::COL_DUE_AT => 'datetime',
        self::COL_PAID_AT => 'datetime',
    ];

    public function businessSender(): BelongsTo
    {
        return $this->belongsTo(BusinessSender::class);
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'business_invoice_orders')
            ->withPivot('amount')
            ->withTimestamps();
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function recalculateTotal(): void
    {
        $total = DB::table('business_invoice_orders')
            ->where('business_invoice_id', $this->id)
            ->sum('amount');

        $this->forceFill([
            self::COL_TOTAL_AMOUNT => $total,
        ])->save();
    }
}

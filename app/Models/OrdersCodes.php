<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdersCodes extends Model
{
    use HasFactory;

    public const COL_ORDER_ID = 'order_id';
    public const COL_SENDER_CODE = 'sender_code';
    public const COL_RECIPIENT_CODE = 'recipient_code';

    protected $fillable = [
        self::COL_ORDER_ID,
        self::COL_SENDER_CODE,
        self::COL_RECIPIENT_CODE
    ];

    public function scopeFilterBySenderCode($query, $senderCode)
    {
        return $query->whereIn('sender_code', is_array($senderCode) ? $senderCode : [$senderCode]);
    }

    public function scopeFilterByRecipientCode($query, $recipientCode)
    {
        return $query->where('recipient_code', $recipientCode);
    }

    public function scopeFilterByActiveRecipientCode($query, $recipientCode)
    {
        return $query->where('recipient_code', $recipientCode)
            ->whereHas('order', fn ($query) => $query->whereRecipientCodeIsActive());
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, self::COL_ORDER_ID);
    }
}

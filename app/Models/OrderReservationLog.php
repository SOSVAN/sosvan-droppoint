<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderReservationLog extends Model
{
    use HasFactory;

    public const COL_ORDER_ID = 'order_id';
    public const COL_DRIVER_ID = 'driver_id';

    protected $fillable = [
        self::COL_ORDER_ID,
        self::COL_DRIVER_ID,
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}

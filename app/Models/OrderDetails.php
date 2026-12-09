<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderDetails extends Model
{
    use HasFactory;

    public const COL_ORDER_WEIGHT = 'order_weight';
    public const COL_LENGTH = 'length';
    public const COL_WIDTH = 'width';
    public const COL_HEIGHT = 'height';
    public const COL_UDROP_SIZE = 'udrop_size';
    public const COL_ITEM_PRICE = 'item_price';
    public const COL_ORDER_DESCRIPTION = 'order_description';
    public const COL_ORDER_TYPE = 'order_type';
    public const COL_ORDER_ID = 'order_id';

    protected $fillable = [
        self::COL_ORDER_WEIGHT,
        self::COL_LENGTH,
        self::COL_WIDTH,
        self::COL_HEIGHT,
        self::COL_UDROP_SIZE,
        self::COL_ITEM_PRICE,
        self::COL_ORDER_DESCRIPTION,
        self::COL_ORDER_TYPE,
        self::COL_ORDER_ID
    ];


    public function orderDetails(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryType extends Model
{
    use HasFactory;

    public const COL_NAME = 'name';

    public const DELIVERY_TYPE_DROP_POINT = 'drop_point';
    public const DELIVERY_TYPE_ADDRESS = 'address';

    protected $fillable = [
        self::COL_NAME
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'delivery_type_id', 'id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverSetting extends Model
{
    use HasFactory;

    public const COL_DRIVER_ID = 'driver_id';
    public const COL_PICKUP_CITIES = 'pickup_cities';
    public const COL_DELIVERY_CITIES = 'delivery_cities';
    public const COL_DELIVERY_TYPE_ID = 'delivery_type_id';
    public const COL_DELIVERY_TYPE_IDS = 'delivery_type_ids';
    public const COL_PWA_NOTIFICATIONS_ENABLED = 'pwa_notifications_enabled';

    protected $fillable = [
        self::COL_DRIVER_ID,
        self::COL_PICKUP_CITIES,
        self::COL_DELIVERY_CITIES,
        self::COL_DELIVERY_TYPE_ID,
        self::COL_DELIVERY_TYPE_IDS,
        self::COL_PWA_NOTIFICATIONS_ENABLED
    ];

    protected $casts = [
        self::COL_PICKUP_CITIES => 'array',
        self::COL_DELIVERY_CITIES => 'array',
        self::COL_DELIVERY_TYPE_IDS => 'array',
        self::COL_PWA_NOTIFICATIONS_ENABLED => 'boolean'
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function deliveryType(): BelongsTo
    {
        return $this->belongsTo(DeliveryType::class);
    }
}

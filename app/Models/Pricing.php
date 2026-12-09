<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    use HasFactory;

    protected $table = 'pricing';

    // Price for constants
    public const PRICE_FOR_SENDER = 'sender';
    public const PRICE_FOR_DRIVER = 'driver';
    public const PRICE_FOR_BUSINESS_SENDER = 'business_sender';

    // Route type constants
    public const ROUTE_TYPE_DROPPOINT_TO_DROPPOINT = 'droppoint_to_droppoint';
    public const ROUTE_TYPE_DROPPOINT_TO_UDROP = 'droppoint_to_udrop';
    public const ROUTE_TYPE_DROPPOINT_TO_ADDRESS = 'droppoint_to_address';
    public const ROUTE_TYPE_OFFICE_TO_DROPPOINT = 'office_to_droppoint';
    public const ROUTE_TYPE_OFFICE_TO_ADDRESS = 'office_to_address';
    public const ROUTE_TYPE_OFFICE_TO_UDROP = 'office_to_udrop';

    protected $fillable = [
        'order',
        'type',
        'category',
        'route_type',
        'price_for',
        'label',
        'description',
        'min_value',
        'max_value',
        'price',
        'driver_price',
        'is_active'
    ];

    protected $casts = [
        'order' => 'integer',
        'min_value' => 'decimal:2',
        'max_value' => 'decimal:2',
        'price' => 'decimal:2',
        'driver_price' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    // Scope for active pricing
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Get weight-based pricing
    public static function getWeightPricing($category = 'drop_point')
    {
        return self::active()
            ->where('type', 'weight')
            ->where('category', $category)
            ->orderBy('order')
            ->get();
    }

    // Get size-based pricing
    public static function getSizePricing($category = 'udrop')
    {
        return self::active()
            ->where('type', 'size')
            ->where('category', $category)
            ->orderBy('order')
            ->get();
    }

    // Accessor for route_type display
    public function getRouteTypeDisplayAttribute()
    {
        return match ($this->route_type) {
            'droppoint_to_droppoint' => 'Drop Point → Drop Point',
            'droppoint_to_udrop' => 'Drop Point → LP EXPRESS',
            'droppoint_to_address' => 'Drop Point → Adresas',
            'office_to_droppoint' => 'Office → Drop Point',
            'office_to_udrop' => 'Office → LP EXPRESS',
            'office_to_address' => 'Office → Adresas',
            default => $this->route_type ?? 'Nenurodyta',
        };
    }

    // Accessor for price_for display
    public function getPriceForDisplayAttribute()
    {
        return match ($this->price_for) {
            'sender' => 'Siuntėjas',
            'driver' => 'Vairuotojas',
            'business_sender' => 'Verslo siuntėjas',
            default => $this->price_for,
        };
    }
}

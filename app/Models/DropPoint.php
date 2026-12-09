<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DropPoint extends Model
{
    use HasFactory;

    public const COL_USER_ID = 'user_id';
    public const COL_TYPE = 'type';
    public const COL_CITY = 'city';
    public const COL_ADDRESS = 'address';
    public const COL_ZIP_CODE = 'zip_code';
    public const COL_DROP_POINT_CODE = 'drop_point_code';
    public const COL_COORDINATES = 'coordinates';
    public const COL_WORK_HOURS = 'work_hours';
    public const COL_IS_ACTIVE = 'is_active';

    // Type constants
    public const TYPE_DROP_POINT = 'drop_point';
    public const TYPE_UDROP = 'udrop';

    // Priimamų siuntų tipai
    public const SHIPMENT_STANDARD = 'standard';
    public const SHIPMENT_NON_STANDARD = 'non_standard';
    public const SHIPMENT_TYPES = [self::SHIPMENT_STANDARD, self::SHIPMENT_NON_STANDARD];

    protected $fillable = [
        self::COL_USER_ID,
        self::COL_TYPE,
        self::COL_CITY,
        self::COL_ADDRESS,
        self::COL_ZIP_CODE,
        self::COL_DROP_POINT_CODE,
        self::COL_COORDINATES,
        self::COL_WORK_HOURS,
        self::COL_IS_ACTIVE,
        'receiver_collects_package_count',
        'sender_hands_over_package_count',
        'carrier_picks_up_package_count',
        'carrier_delivers_package_count',
        'coordinates_latitude',
        'coordinates_longitude',
        'accepted_shipment_types',
        'photo',
    ];

    protected $casts = [
        self::COL_IS_ACTIVE => 'boolean',
        'coordinates' => 'array',
        'work_hours' => 'array',
        'accepted_shipment_types' => 'array',
    ];

    /**
     * Priimamų siuntų tipai; kol punktas nieko nepasirinko – tik standartinės siuntos.
     *
     * @return array<int, string>
     */
    public function shipmentTypes(): array
    {
        $types = array_values(array_intersect(self::SHIPMENT_TYPES, (array) $this->accepted_shipment_types));

        return $types === [] ? [self::SHIPMENT_STANDARD] : $types;
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? '/storage/'.ltrim($this->photo, '/') : null;
    }

    /**
     * Ar LP Express paštomatai rodomi viešai (žemėlapyje ir užsakymo formose).
     */
    public static function lpExpressVisible(): bool
    {
        return (bool) config('services.lp_express.visible', false);
    }

    public function scopePubliclyVisible($query)
    {
        return static::lpExpressVisible() ? $query : $query->where('type', '!=', self::TYPE_UDROP);
    }

    public function cityRelation(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

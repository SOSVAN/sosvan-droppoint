<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use HasFactory;

    public const COL_USER_ID = 'user_id';
    public const COL_DRIVER_LICENSE_NUMBER = 'driver_license_number';
    public const COL_CAR_NUMBER = 'car_number';
    public const COL_PERSONAL_CODE = 'personal_code';
    public const COL_DRIVER_CODE = 'driver_code';
    public const COL_BONUS = 'bonus';
    public const COL_IS_DRIVER_LICENSE_VALID = 'is_driver_license_valid';
    public const COL_BANK_ACCOUNT_NUMBER = 'bank_account_number';

    protected $fillable = [
        self::COL_USER_ID,
        self::COL_DRIVER_LICENSE_NUMBER,
        self::COL_CAR_NUMBER,
        self::COL_PERSONAL_CODE,
        self::COL_DRIVER_CODE,
        self::COL_BONUS,
        self::COL_IS_DRIVER_LICENSE_VALID,
        self::COL_BANK_ACCOUNT_NUMBER,
        'is_blocked',
        'blocked_at',
        'blocked_count',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFilterByDriverCode($query, $driverCode)
    {
        return $query->where('driver_code', $driverCode);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(DriverSetting::class);
    }

    /**
     * Ryšys su mokėjimų istorija
     */
    public function payments(): HasMany
    {
        return $this->hasMany(DriverPayment::class);
    }

    /**
     * Gauti vairuotojo neapmokėtų pervežimų sumą
     */
    public function getUnpaidAmount(): float
    {
        return (float) Order::where('driver_id', $this->id)
            ->where('driver_payment_status', Order::DRIVER_PAYMENT_STATUS_PENDING)
            ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COLLECTED])
            ->sum('driver_payment_amount');
    }

    /**
     * Gauti vairuotojo neapmokėtų pervežimų skaičių
     */
    public function getUnpaidOrdersCount(): int
    {
        return Order::where('driver_id', $this->id)
            ->where('driver_payment_status', Order::DRIVER_PAYMENT_STATUS_PENDING)
            ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COLLECTED])
            ->count();
    }

    /**
     * Gauti bendrą sumokėtą sumą per visą laiką
     */
    public function getTotalPaidAmount(): float
    {
        return (float) \App\Models\DriverPayment::where('driver_id', $this->id)
            ->sum('total_amount');
    }

    /**
     * Gauti vairuotojo apmokėtų pervežimų sumą
     */
    public function getPaidAmount(): float
    {
        return (float) Order::where('driver_id', $this->id)
            ->where('driver_payment_status', Order::DRIVER_PAYMENT_STATUS_PAID)
            ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COLLECTED])
            ->sum('driver_payment_amount');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessSender extends Model
{
    use HasFactory;

    protected $table = 'business_senders';

    public const COL_USER_ID = 'user_id';
    public const COL_BUSINESS_NAME = 'business_name';
    public const COL_BUSINESS_CODE = 'business_code';
    public const COL_BUSINESS_PHONE = 'business_phone';
    public const COL_BUSINESS_ADDRESS = 'business_address';
    public const COL_BUSINESS_CITY = 'business_city';
    public const COL_BUSINESS_ZIP_CODE = 'business_zip_code';
    public const COL_VAT_NUMBER = 'vat_number';
    public const COL_COMPANY_REGISTRATION_NUMBER = 'company_registration_number';
    public const COL_BUSINESS_DESCRIPTION = 'business_description';
    public const COL_BUSINESS_TYPE = 'business_type';
    public const COL_IS_ACTIVE = 'is_active';
    public const COL_ADMIN_VERIFIED = 'admin_verified';
    public const COL_MONTHLY_BILLING_ENABLED = 'monthly_billing_enabled';
    public const COL_ADMIN_VERIFIED_AT = 'admin_verified_at';
    public const COL_VERIFIED_BY_ADMIN_ID = 'verified_by_admin_id';
    public const COL_BONUS = 'bonus';
    public const COL_PICKUP_PREFERENCE = 'pickup_preference';

    // Pickup preference constants
    public const PICKUP_OFFICE = 'office';
    public const PICKUP_DROP_POINT = 'drop_point';

    protected $fillable = [
        self::COL_USER_ID,
        self::COL_BUSINESS_NAME,
        self::COL_BUSINESS_CODE,
        self::COL_BUSINESS_PHONE,
        self::COL_BUSINESS_ADDRESS,
        self::COL_BUSINESS_CITY,
        self::COL_BUSINESS_ZIP_CODE,
        self::COL_VAT_NUMBER,
        self::COL_COMPANY_REGISTRATION_NUMBER,
        self::COL_BUSINESS_DESCRIPTION,
        self::COL_BUSINESS_TYPE,
        self::COL_IS_ACTIVE,
        self::COL_ADMIN_VERIFIED,
        self::COL_MONTHLY_BILLING_ENABLED,
        self::COL_ADMIN_VERIFIED_AT,
        self::COL_VERIFIED_BY_ADMIN_ID,
        self::COL_BONUS,
        self::COL_PICKUP_PREFERENCE,
        'notifications_enabled',
    ];

    protected $casts = [
        self::COL_IS_ACTIVE => 'boolean',
        self::COL_ADMIN_VERIFIED => 'boolean',
        self::COL_MONTHLY_BILLING_ENABLED => 'boolean',
        self::COL_ADMIN_VERIFIED_AT => 'datetime',
        self::COL_BONUS => 'decimal:2',
        'notifications_enabled' => 'boolean',
    ];

    /**
     * Get the user that owns the business sender.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin user who verified this business.
     */
    public function verifiedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_admin_id');
    }

    /**
     * Get the orders for this business sender.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'business_sender_id');
    }

    public function businessInvoices(): HasMany
    {
        return $this->hasMany(BusinessInvoice::class, 'business_sender_id');
    }

    /**
     * Get the warehouse addresses for this business sender.
     */
    public function warehouseAddresses(): HasMany
    {
        return $this->hasMany(DroppointWarehouseAddress::class, 'business_sender_id');
    }

    /**
     * Scope a query to only include active business senders.
     */
    public function scopeActive($query)
    {
        return $query->where(self::COL_IS_ACTIVE, true);
    }

    /**
     * Scope a query to only include admin verified business senders.
     */
    public function scopeVerified($query)
    {
        return $query->where(self::COL_ADMIN_VERIFIED, true);
    }

    /**
     * Scope a query to only include pending verification business senders.
     */
    public function scopePendingVerification($query)
    {
        return $query->where(self::COL_ADMIN_VERIFIED, false);
    }

    /**
     * Scope a query to filter by business type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where(self::COL_BUSINESS_TYPE, $type);
    }

    /**
     * Scope a query to filter by city.
     */
    public function scopeByCity($query, $city)
    {
        return $query->where(self::COL_BUSINESS_CITY, $city);
    }

    /**
     * Get the full business address.
     */
    public function getFullAddressAttribute(): string
    {
        return "{$this->business_address}, {$this->business_city} {$this->business_zip_code}";
    }

    /**
     * Check if business sender is active.
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Check if business sender is verified by admin.
     */
    public function isVerifiedByAdmin(): bool
    {
        return $this->admin_verified;
    }

    /**
     * Activate the business sender.
     */
    public function activate(): void
    {
        $this->update([self::COL_IS_ACTIVE => true]);
    }

    /**
     * Deactivate the business sender.
     */
    public function deactivate(): void
    {
        $this->update([self::COL_IS_ACTIVE => false]);
    }

    /**
     * Verify the business sender by admin.
     */
    public function verifyByAdmin(int $adminId): void
    {
        $this->update([
            self::COL_ADMIN_VERIFIED => true,
            self::COL_ADMIN_VERIFIED_AT => now(),
            self::COL_VERIFIED_BY_ADMIN_ID => $adminId,
        ]);
    }

    /**
     * Unverify the business sender.
     */
    public function unverifyByAdmin(): void
    {
        $this->update([
            self::COL_ADMIN_VERIFIED => false,
            self::COL_ADMIN_VERIFIED_AT => null,
            self::COL_VERIFIED_BY_ADMIN_ID => null,
        ]);
    }
}

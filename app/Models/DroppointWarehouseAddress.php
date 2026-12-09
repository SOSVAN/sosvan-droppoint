<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DroppointWarehouseAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_sender_id',
        'address',
        'city',
        'zip_code',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get the business sender that owns the warehouse address.
     */
    public function businessSender(): BelongsTo
    {
        return $this->belongsTo(BusinessSender::class, 'business_sender_id');
    }
}

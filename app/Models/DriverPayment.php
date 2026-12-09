<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DriverPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'total_amount',
        'orders_count',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Ryšys su vairuotoju
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Ryšys su mokėjimo užsakymų įrašais
     */
    public function paymentOrders(): HasMany
    {
        return $this->hasMany(DriverPaymentOrder::class, 'payment_id');
    }

    /**
     * Ryšys su užsakymais per pivot lentelę
     */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'driver_payment_orders', 'payment_id', 'order_id')
            ->withPivot('amount')
            ->withTimestamps();
    }
}

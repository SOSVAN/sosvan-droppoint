<?php

namespace App\Models;

use App\Services\Order\CreateOrderService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory;

    protected static function boot()
    {
        parent::boot();

        // When deleting an order, also delete related records
        static::deleting(function ($order) {
            if ($order->hasLockedBusinessInvoice()) {
                throw new \RuntimeException('Užsakymo negalima ištrinti, nes jis įtrauktas į išrašytą arba apmokėtą mėnesinę sąskaitą.');
            }

            $order->releaseFromEditableBusinessInvoices();

            // Delete order details
            if ($order->orderDetails) {
                $order->orderDetails->delete();
            }

            // Delete order codes
            if ($order->orderCodes) {
                $order->orderCodes->delete();
            }

            // Delete order reservation logs
            $order->orderReservationLog()->delete();

            // Delete associated file
            if ($order->file) {
                $order->file->delete();
            }
        });

        // When order status changes to DELIVERED or COLLECTED, calculate driver payment amount
        static::updating(function ($order) {
            $statusChanged = $order->isDirty('status');
            $newStatus = $order->status;
            
            // If status changed to DELIVERED or COLLECTED and driver_payment_amount is not set
            if ($statusChanged && 
                in_array($newStatus, [self::STATUS_DELIVERED, self::STATUS_COLLECTED]) &&
                $order->driver_id &&
                !$order->driver_payment_amount) {
                
                $order->driver_payment_amount = $order->getDriverPrice();
            }
        });
    }

    public $model_name = 'order';

    public const COL_ORDER_ID = 'id';
    public const COL_SENDER_ID = 'sender_id';
    public const COL_BUSINESS_SENDER_ID = 'business_sender_id';
    public const COL_PICKUP_CITY_ID = 'pickup_city_id';
    public const COL_DELIVERY_CITY_ID = 'delivery_city_id';
    public const COL_PRICE = 'price';
    public const COL_DRIVER_ID = 'driver_id';
    public const COL_RESERVATION_START = 'reservation_start';
    public const COL_RESERVATION_EXTENSION = 'reservation_extension';
    public const COL_RESERVATION_EXPIRES = 'reservation_expires';
    public const COL_DELIVERY_TYPE_ID = 'delivery_type_id';
    public const COL_PICKUP_TYPE = 'pickup_type';
    public const COL_STATUS = 'status';
    public const COL_PICKUP_ID = 'pickup_id';
    public const COL_PICKUP_ADDRESS = 'pickup_address';
    public const COL_PICKUP_ADDRESS_CITY = 'pickup_address_city';
    public const COL_PICKUP_ZIP_CODE = 'pickup_zip_code';
    public const COL_PICKUP_DEADLINE_NOTE = 'pickup_deadline_note';
    public const COL_DROP_OFF_ID = 'drop_off_id';
    public const COL_DROP_OFF_ADDRESS = 'drop_off_address';
    public const COL_DROP_OFF_APARTMENT = 'drop_off_apartment';
    public const COL_DROP_OFF_ADDRESS_CITY = 'drop_off_address_city';
    public const COL_DROP_OFF_ZIP_CODE = 'drop_off_zip_code';
    public const COL_RECIPIENT_PHONE = 'recipient_phone';
    public const COL_FRAGILE = 'fragile';
    public const COL_SHIPMENT_CODE = 'shipment_code';
    public const COL_SENDER_PHONE = 'sender_phone';
    public const COL_ORDER_REF = 'order_id';
    public const COL_DELIVERY_STARTED_AT = 'delivery_started_at';
    public const COL_DELIVERY_COMPLETED_AT = 'delivery_completed_at';
    public const COL_DELIVERY_DURATION_MINUTES = 'delivery_duration_minutes';
    public const COL_DRIVER_PAYMENT_AMOUNT = 'driver_payment_amount';
    public const COL_DRIVER_PAYMENT_STATUS = 'driver_payment_status';
    public const COL_DRIVER_PAID_AT = 'driver_paid_at';

    public const STATUS_UNPAYED = 'UNPAYED';
    public const STATUS_PENDING = 'PENDING';
    public const STATUS_READY_TO_PICK_UP = 'READY';
    public const STATUS_RESERVED = 'RESERVED';
    public const STATUS_SHIPPING = 'IN_TRANSIT';
    public const STATUS_DELIVERED = 'DELIVERED';
    public const STATUS_COLLECTED = 'COLLECTED';
    public const STATUS_HIDDEN = 'HIDDEN';

    // Driver Payment Status Constants
    public const DRIVER_PAYMENT_STATUS_PENDING = 'pending';
    public const DRIVER_PAYMENT_STATUS_PAID = 'paid';

    // Pickup Type Constants
    public const PICKUP_TYPE_DROP_POINT = 'drop_point';
    public const PICKUP_TYPE_OFFICE = 'office';

    protected $fillable = [
        self::COL_SENDER_ID,
        self::COL_BUSINESS_SENDER_ID,
        self::COL_PICKUP_CITY_ID,
        self::COL_DELIVERY_CITY_ID,
        self::COL_PRICE,
        self::COL_DRIVER_ID,
        self::COL_RESERVATION_START,
        self::COL_RESERVATION_EXTENSION,
        self::COL_RESERVATION_EXPIRES,
        self::COL_DELIVERY_TYPE_ID,
        self::COL_PICKUP_TYPE,
        self::COL_STATUS,
        self::COL_PICKUP_ID,
        self::COL_PICKUP_ADDRESS,
        self::COL_PICKUP_ADDRESS_CITY,
        self::COL_PICKUP_ZIP_CODE,
        self::COL_PICKUP_DEADLINE_NOTE,
        self::COL_DROP_OFF_ID,
        self::COL_DROP_OFF_ADDRESS,
        self::COL_DROP_OFF_APARTMENT,
        self::COL_DROP_OFF_ADDRESS_CITY,
        self::COL_DROP_OFF_ZIP_CODE,
        self::COL_RECIPIENT_PHONE,
        self::COL_FRAGILE,
        self::COL_SHIPMENT_CODE,
        self::COL_SENDER_PHONE,
        self::COL_ORDER_REF,
        self::COL_DELIVERY_STARTED_AT,
        self::COL_DELIVERY_COMPLETED_AT,
        self::COL_DELIVERY_DURATION_MINUTES,
        self::COL_DRIVER_PAYMENT_AMOUNT,
        self::COL_DRIVER_PAYMENT_STATUS,
        self::COL_DRIVER_PAID_AT
    ];

    protected $casts = [
        'delivery_started_at' => 'datetime',
        'delivery_completed_at' => 'datetime',
        'driver_paid_at' => 'datetime',
        'late_delivery_notification_sent_at' => 'datetime',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Sender::class);
    }

    public function businessSender(): BelongsTo
    {
        return $this->belongsTo(BusinessSender::class);
    }

    public function pickupCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'pickup_city_id');
    }

    public function deliveryCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'delivery_city_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function deliveryType(): BelongsTo
    {
        return $this->belongsTo(DeliveryType::class, 'delivery_type_id');
    }

    public function pickupDropPoint(): HasOne
    {
        return $this->hasOne(DropPoint::class, 'id', self::COL_PICKUP_ID);
    }

    public function dropOffDropPoint(): HasOne
    {
        return $this->hasOne(DropPoint::class, 'id', self::COL_DROP_OFF_ID);
    }

    public function file(): MorphOne
    {
        return $this->morphOne(File::class, 'model');
    }

    public function orderDetails(): HasOne
    {
        return $this->hasOne(OrderDetails::class);
    }

    public function orderCodes(): HasOne
    {
        return $this->hasOne(OrdersCodes::class);
    }

    public function scopeFilterByCities($query, $pickupCities, $deliveryCities)
    {
        if (!empty($pickupCities)) {
            $query->whereIn('pickup_city_id', $pickupCities);
        }

        if (!empty($deliveryCities)) {
            $query->where(function ($q) use ($deliveryCities) {
                // For drop point deliveries (delivery_city_id is not null)
                $q->whereIn('delivery_city_id', $deliveryCities)
                  // For address deliveries (delivery_city_id is null), filter by drop_off_address_city
                  ->orWhere(function ($subQ) use ($deliveryCities) {
                      $subQ->whereNull('delivery_city_id')
                           ->whereIn('drop_off_address_city', $deliveryCities);
                  });
            });
        }

        return $query;
    }

    public function scopeFilterByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeFilterByDeliveryType($query, $deliveryTypeIds)
    {
        return $query->whereIn('delivery_type_id', is_array($deliveryTypeIds) ? $deliveryTypeIds : [$deliveryTypeIds]);
    }

    public function scopeFilterByDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    public function scopeFilterBySender($query, $senderId)
    {
        return $query->where('sender_id', $senderId);
    }

    public function scopeFilterByShipmentCode($query, $shipmentCodes)
    {
        return $query->whereIn('shipment_code', is_array($shipmentCodes) ? $shipmentCodes : [$shipmentCodes]);
    }

    public function scopeFilterByPickup($query, $pickupId)
    {
        return $query->where('pickup_id', $pickupId);
    }

    /**
     * Orders where recipient_code is still reserved (not yet finished or awaiting drop point pickup).
     */
    public function scopeWhereRecipientCodeIsActive($query)
    {
        return $query->where('status', '!=', self::STATUS_COLLECTED)
            ->where(function ($query) {
                $query->where('status', '!=', self::STATUS_DELIVERED)
                    ->orWhereHas('deliveryType', function ($query) {
                        $query->where('name', DeliveryType::DELIVERY_TYPE_DROP_POINT);
                    });
            });
    }

    public function orderReservationLog(): HasMany
    {
        return $this->hasMany(OrderReservationLog::class);
    }

    public function businessInvoices(): BelongsToMany
    {
        return $this->belongsToMany(BusinessInvoice::class, 'business_invoice_orders')
            ->withPivot('amount')
            ->withTimestamps();
    }

    public function hasLockedBusinessInvoice(): bool
    {
        return $this->businessInvoices()
            ->whereIn(BusinessInvoice::COL_STATUS, [
                BusinessInvoice::STATUS_ISSUED,
                BusinessInvoice::STATUS_PAID,
            ])
            ->exists();
    }

    public function releaseFromEditableBusinessInvoices(): void
    {
        $invoices = $this->businessInvoices()
            ->whereNotIn(BusinessInvoice::COL_STATUS, [
                BusinessInvoice::STATUS_ISSUED,
                BusinessInvoice::STATUS_PAID,
            ])
            ->get();

        foreach ($invoices as $invoice) {
            $this->businessInvoices()->detach($invoice->id);
            $invoice->recalculateTotal();
        }
    }

    public function scopeOrderReservationLog($query)
    {
        return $query->whereDoesntHave('orderReservationLog');
    }

    public function getDriverPrice()
    {
        // Check if this is a udrop order FIRST (udrop has priority)
        if ($this->orderDetails && $this->orderDetails->udrop_size) {
            $routeType = $this->getRouteType();
            
            // For udrop orders, get driver_price from sender/business_sender pricing
            $pricing = \App\Models\Pricing::active()
                ->where('type', 'size')
                ->where('category', 'udrop')
                ->where('route_type', $routeType)
                ->whereIn('price_for', ['sender', 'business_sender'])
                ->where('id', $this->orderDetails->udrop_size)
                ->first();
            
            if ($pricing && $pricing->driver_price) {
                return $pricing->driver_price;
            }
        }
        
        // For weight-based orders, calculate price by weight using Pricing model
        if ($this->orderDetails && $this->orderDetails->order_weight && $this->orderDetails->order_weight > 0) {
            $weight = $this->orderDetails->{OrderDetails::COL_ORDER_WEIGHT};
            $routeType = $this->getRouteType();
            $category = $this->getCategoryFromRouteType($routeType);
            
            $pricing = \App\Models\Pricing::active()
                ->where('type', 'weight')
                ->where('category', $category)
                ->where('route_type', $routeType)
                ->whereIn('price_for', ['sender', 'business_sender'])
                ->where(function ($query) use ($weight) {
                    $query->where(function ($q) use ($weight) {
                        $q->where('min_value', '<=', $weight)
                          ->where('max_value', '>=', $weight);
                    });
                })
                ->orderBy('min_value', 'asc')  // Take smallest interval (e.g., 0-1 instead of 1-5 for weight=1)
                ->first();
                //->orderBy('min_value', 'desc')
            if ($pricing && $pricing->driver_price) {
                return $pricing->driver_price;
            }
            
            // If no exact match found, get the highest weight category (max_value = null or highest max_value)
            $pricing = \App\Models\Pricing::active()
                ->where('type', 'weight')
                ->where('category', $category)
                ->where('route_type', $routeType)
                ->whereIn('price_for', ['sender', 'business_sender'])
                ->orderBy('max_value', 'desc')
                ->first();
            
            if ($pricing && $pricing->driver_price) {
                return $pricing->driver_price;
            }
        }
        
        return '0.00';
    }

    /**
     * Get route type for this order
     */
    private function getRouteType(): string
    {
        $pickupType = $this->pickup_type ?? 'drop_point';
        $deliveryType = $this->deliveryType->name ?? 'drop_point';
        $isUdrop = $this->orderDetails && $this->orderDetails->udrop_size;

        return match (true) {
            $pickupType === 'office' && $deliveryType === 'drop_point' && $isUdrop => \App\Models\Pricing::ROUTE_TYPE_OFFICE_TO_UDROP,
            $pickupType === 'office' && $deliveryType === 'drop_point' => \App\Models\Pricing::ROUTE_TYPE_OFFICE_TO_DROPPOINT,
            $pickupType === 'office' && $deliveryType === 'address' => \App\Models\Pricing::ROUTE_TYPE_OFFICE_TO_ADDRESS,
            $pickupType === 'drop_point' && $deliveryType === 'drop_point' && $isUdrop => \App\Models\Pricing::ROUTE_TYPE_DROPPOINT_TO_UDROP,
            $pickupType === 'drop_point' && $deliveryType === 'drop_point' => \App\Models\Pricing::ROUTE_TYPE_DROPPOINT_TO_DROPPOINT,
            $pickupType === 'drop_point' && $deliveryType === 'address' => \App\Models\Pricing::ROUTE_TYPE_DROPPOINT_TO_ADDRESS,
            default => \App\Models\Pricing::ROUTE_TYPE_DROPPOINT_TO_DROPPOINT
        };
    }

    /**
     * Get category from route type
     */
    private function getCategoryFromRouteType(string $routeType): string
    {
        return match ($routeType) {
            \App\Models\Pricing::ROUTE_TYPE_DROPPOINT_TO_ADDRESS,
            \App\Models\Pricing::ROUTE_TYPE_OFFICE_TO_ADDRESS => 'address',
            \App\Models\Pricing::ROUTE_TYPE_DROPPOINT_TO_DROPPOINT,
            \App\Models\Pricing::ROUTE_TYPE_OFFICE_TO_DROPPOINT => 'drop_point',
            default => 'drop_point'
        };
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getFormattedDropOffAddressAttribute(): string
    {
        return collect([
            $this->drop_off_address,
            $this->drop_off_apartment ? 'Butas ' . $this->drop_off_apartment : null,
            $this->drop_off_address_city,
            $this->drop_off_zip_code,
        ])->filter()->implode(', ');
    }

    /**
     * Calculate delivery duration in minutes
     */
    public function calculateDeliveryDuration()
    {
        if ($this->delivery_started_at && $this->delivery_completed_at) {
            return $this->delivery_started_at->diffInMinutes($this->delivery_completed_at);
        }
        return null;
    }

    /**
     * Format delivery duration for display
     */
    public function formatDeliveryDuration($minutes = null)
    {
        $minutes = $minutes ?? $this->delivery_duration_minutes;
        
        if (!$minutes) {
            return null;
        }

        if ($minutes < 60) {
            return $minutes . ' min';
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        if ($remainingMinutes === 0) {
            return $hours . ' val';
        }
        
        return $hours . ' val ' . $remainingMinutes . ' min';
    }

    /**
     * Gauti pickup miesto pavadinimą
     * Veikia su business office (pickup_address_city) ir drop point (pickupCity->name)
     */
    public function getPickupCityName(): ?string
    {
        // Business office pickup - miestas įvestas ranka
        if ($this->business_sender_id && !$this->pickup_city_id) {
            return $this->pickup_address_city;
        }
        
        // Drop point pickup - miestas iš cities lentelės
        return $this->pickupCity?->name;
    }

    /**
     * Gauti delivery miesto pavadinimą
     * Veikia su address delivery (drop_off_address_city) ir drop point (deliveryCity->name)
     */
    public function getDeliveryCityName(): ?string
    {
        // Address delivery - miestas įvestas ranka
        if ($this->delivery_type_id == 2) {
            return $this->drop_off_address_city;
        }
        
        // Drop point delivery - miestas iš cities lentelės
        return $this->deliveryCity?->name;
    }

    /**
     * Gauti pilną maršruto aprašymą
     * Pvz: "Vilnius → Kaunas"
     */
    public function getRouteDescription(): string
    {
        $pickup = $this->getPickupCityName() ?? 'N/A';
        $delivery = $this->getDeliveryCityName() ?? 'N/A';
        
        return "{$pickup} → {$delivery}";
    }

    /**
     * Ryšys su vairuotojo mokėjimais per pivot lentelę
     */
    public function driverPayments(): BelongsToMany
    {
        return $this->belongsToMany(DriverPayment::class, 'driver_payment_orders', 'order_id', 'payment_id')
            ->withPivot('amount')
            ->withTimestamps();
    }
}

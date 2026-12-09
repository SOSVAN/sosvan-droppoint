<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\City\CityResource;
use App\Http\Resources\DeliveryType\DeliveryTypeResource;
use App\Http\Resources\Driver\DriverResource;
use App\Http\Resources\DropPoint\DropPointResource;
use App\Http\Resources\OrderDetails\OrderDetailsResource;
use App\Http\Resources\OrdersCodes\OrdersCodesResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $result = [
            'id' => $this->id,
            'price' => $this->getDriverPrice(),
            'images' => $this->file()->first() ? $this->file()->first()->images : null,
            'shipment_code' => $this->shipment_code,
            'status' => $this->getStatus(),
            'pickup_city' => $this->pickupCity ? new CityResource($this->pickupCity) : null,
            'pickup' => $this->pickupDropPoint ? new DropPointResource($this->pickupDropPoint) : null,
            'delivery_type' => $this->deliveryType ? new DeliveryTypeResource($this->deliveryType) : null,
            'created_at' => Carbon::parse($this->created_at)->format('Y-m-d H:i') ,
            'updated_at' => Carbon::parse($this->updated_at)->format('Y-m-d H:i'),
            'order_details' => new OrderDetailsResource($this->orderDetails),
            'fragile' => $this->fragile,
            'reservation_start' =>  $this->reservation_start ?  $this->reservation_start : null,
            'reservation_expires' =>  $this->reservation_expires ?  $this->reservation_expires : null,
            'reservation_extension' =>  $this->reservation_extension,
            'recipient_phone' => $this->recipient_phone,
            'sender_phone' => $this->sender_phone,
            'sender_code' => new OrdersCodesResource($this->orderCodes),
            'pickup_type' => $this->pickup_type,
            'delivery_started_at' => $this->delivery_started_at ? Carbon::parse($this->delivery_started_at)->format('Y-m-d H:i') : null,
            'delivery_completed_at' => $this->delivery_completed_at ? Carbon::parse($this->delivery_completed_at)->format('Y-m-d H:i') : null,
            'delivery_duration_minutes' => $this->delivery_duration_minutes,
            'delivery_duration_formatted' => $this->formatDeliveryDuration(),
        ];

        // Include office pickup address details when applicable
        if ($this->pickup_type === 'office') {
            $result['pickup_address'] = $this->pickup_address;
            $result['pickup_address_city'] = $this->pickup_address_city;
            $result['pickup_zip_code'] = $this->pickup_zip_code;
            $result['pickup_deadline_note'] = $this->pickup_deadline_note;
        }

        if ($this->driver) {
            $result['driver'] = new DriverResource($this->driver);
        }

        // Check if this is a udrop order
        if ($this->orderDetails && $this->orderDetails->udrop_size) {
            $result['is_udrop'] = true;
            $result['udrop_size'] = $this->orderDetails->udrop_size;
            
            // Get udrop pricing information for size and dimensions
            $udropPricing = \App\Models\Pricing::where('type', 'size')
                ->where('category', 'udrop')
                ->where('id', $this->orderDetails->udrop_size)
                ->where('is_active', true)
                ->first();
            
            if ($udropPricing) {
                $result['udrop_info'] = [
                    'label' => $udropPricing->label,
                    'description' => $udropPricing->description,
                    'dimensions' => $udropPricing->description
                ];
            }
        } else {
            $result['is_udrop'] = false;
            $result['udrop_size'] = null;
        }

        if ($this->deliveryType && $this->deliveryType->name === "drop_point") {
            $result['drop_off'] = new DropPointResource($this->dropOffDropPoint);
            $result['delivery_city'] = $this->deliveryCity ? new CityResource($this->deliveryCity) : null;
        }
        if ($this->deliveryType && $this->deliveryType->name === "address") {
            $result['drop_off'] = $this->formatted_drop_off_address;
            $result['drop_off_apartment'] = $this->drop_off_apartment;
            // For address delivery, create a delivery_city object so frontend can access delivery_city.name
            $result['delivery_city'] = [
                'id' => null,
                'name' => $this->drop_off_address_city
            ];
        }

        return $result;
    }
}

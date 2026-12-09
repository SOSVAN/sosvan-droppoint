<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\City\CityResource;
use App\Http\Resources\Driver\DriverResource;
use App\Http\Resources\DeliveryType\DeliveryTypeResource;
use App\Http\Resources\DropPoint\DropPointResource;
use App\Http\Resources\OrderDetails\OrderDetailsResource;
use App\Http\Resources\OrdersCodes\OrdersCodesResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class OrderResource extends JsonResource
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
            'price' => $this->price,
            'driver_price' => $this->getDriverPrice(),
            'images' => $this->file()->first() ? $this->file()->first()->images : null,
            'shipment_code' => $this->shipment_code,
            'status' => $this->status,
            'pickup_city' => new CityResource($this->pickupCity),
            'pickup' => new DropPointResource($this->pickupDropPoint),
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

        if ($this->driver) {
            $result['driver'] = new DriverResource($this->driver);
        }

        if ($this->deliveryType && $this->deliveryType->name === "drop_point") {
            $result['drop_off'] = new DropPointResource($this->dropOffDropPoint);
            $result['delivery_city'] = $this->deliveryCity ? new CityResource($this->deliveryCity) : null;
        }
        if ($this->deliveryType && $this->deliveryType->name === "address") {
            $result['drop_off'] = $this->formatted_drop_off_address;
            $result['drop_off_apartment'] = $this->drop_off_apartment;
            // For address delivery, create a delivery_city object so frontend can access delivery_city.name
            if ($this->drop_off_address_city) {
                $result['delivery_city'] = [
                    'id' => null,
                    'name' => $this->drop_off_address_city
                ];
            }
        }

        return $result;
    }
}

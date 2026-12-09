<?php

namespace App\Services\Order;

use App\Models\DriverSetting;
use App\Models\Order;

class GetOrdersBySettingsService
{
    public function handle($driverId)
    {
        return $this->getOrders($driverId);
    }

    private function getOrders($driverId)
    {
        $settings = DriverSetting::where('driver_id', $driverId)->first();
        
        if ($settings) {
            $pickupCities = $settings->pickup_cities;
            $deliveryCities = $settings->delivery_cities;
            
            // Naudoti delivery_type_ids, jei yra, kitaip delivery_type_id
            $deliveryTypes = $settings->delivery_type_ids ?? ($settings->delivery_type_id ? [$settings->delivery_type_id] : null);

            return $this->filterOrders($pickupCities, $deliveryCities, $deliveryTypes, $driverId);
        }

        return Order::with(['orderReservationLog', 'orderDetails'])->filterByStatus(Order::STATUS_READY_TO_PICK_UP)
            ->where(function ($query) use ($driverId) {
                $query->whereHas('orderReservationLog', function ($q) use ($driverId) {
                    $q->where('driver_id', $driverId)
                        ->where('status', '!=', 'cancelled');
                })
                    ->orWhereDoesntHave('orderReservationLog', function ($q) use ($driverId) {
                        $q->where('driver_id', $driverId);
                    });
            })
            ->orderBy('updated_at', 'DESC')
            ->get();
    }

    private function filterOrders($pickupCities, $deliveryCities, $deliveryTypes, $driverId)
    {
        $query = Order::with(['orderReservationLog', 'orderDetails'])
            ->filterByStatus(Order::STATUS_READY_TO_PICK_UP)
            ->where(function ($query) use ($driverId) {
                $query->whereHas('orderReservationLog', function ($q) use ($driverId) {
                    $q->where('driver_id', $driverId)
                        ->where('status', '!=', 'cancelled');
                })
                    ->orWhereDoesntHave('orderReservationLog', function ($q) use ($driverId) {
                        $q->where('driver_id', $driverId);
                    });
            });

        // Apply pickup cities filter
        if (!empty($pickupCities)) {
            $query->where(function ($q) use ($pickupCities) {
                $q->whereIn('pickup_city_id', $pickupCities)
                  // Include business office pickups (no pickup_city_id)
                  ->orWhere(function ($q2) {
                      $q2->whereNull('pickup_city_id')
                         ->whereNotNull('business_sender_id');
                  });
            });
        }

        // Apply delivery cities filter only for drop point deliveries
        // For address deliveries, we don't filter by delivery cities since they use drop_off_address_city
        if (!empty($deliveryCities)) {
            $query->where(function ($q) use ($deliveryCities) {
                $q->whereIn('delivery_city_id', $deliveryCities)
                  ->orWhereNull('delivery_city_id'); // Include address deliveries (delivery_city_id is null)
            });
        }

        // Apply delivery type filter
        if ($deliveryTypes) {
            if (is_array($deliveryTypes)) {
                $query->whereIn('delivery_type_id', $deliveryTypes);
            } else {
                $query->where('delivery_type_id', $deliveryTypes);
            }
        }

        return $query->orderBy('updated_at', 'DESC')->get();
    }
}

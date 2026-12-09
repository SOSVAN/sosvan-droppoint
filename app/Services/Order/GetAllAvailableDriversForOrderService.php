<?php

namespace App\Services\Order;

use App\Models\Driver;
use App\Models\DriverSetting;
use App\Models\User;

class GetAllAvailableDriversForOrderService
{
    public function handle($order)
    {
        return $this->getAvailableDrivers($order);
    }

    private function getAvailableDrivers($order)
    {
        $availableDrivers = DriverSetting::where('delivery_type_id', $order->delivery_type_id)
            ->whereRaw("JSON_CONTAINS(pickup_cities, ?)", json_encode((string)$order->pickup_city_id))
            ->whereRaw("JSON_CONTAINS(delivery_cities, ?)", json_encode((string)$order->delivery_city_id))
            ->get('id');

        $drivers = [];
        foreach ($availableDrivers as $driver) {
            $drivers[] = User::whereHas('driver', function($q) use ($driver) {
                $q->where('id', $driver->id);
            })->first();
        }

        return $drivers;
    }
}

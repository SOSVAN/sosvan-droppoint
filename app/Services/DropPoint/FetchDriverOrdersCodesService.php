<?php

namespace App\Services\DropPoint;

use App\Models\Order;
use App\Models\OrdersCodes;
use App\Models\Driver;
use Illuminate\Support\Facades\Auth;

class FetchDriverOrdersCodesService
{

    public function handle($driverCode)
    {
        return $this->fetchCodes($driverCode);
    }

    private function fetchCodes($driverCode)
    {
        $driverId = Driver::filterByDriverCode($driverCode)->value('id');
        $shipmentCodes = Order::filterByDriver($driverId)
            ->filterByStatus(Order::STATUS_RESERVED)
            ->filterByPickup(Auth::user()->dropPoint->id)
            ->get()
            ->map(function ($order) {
                return $order->orderCodes->sender_code;
            })
            ->toArray();

        $result = OrdersCodes::filterBySenderCode($shipmentCodes)->get();

        return $result;
    }
}

<?php

namespace App\Services\DropPoint;

use App\Models\Order;
use App\Models\OrdersCodes;
use App\Models\Driver;
use Illuminate\Support\Facades\Auth;


class PickupShipmentsService
{

    public function handle($driverCode)
    {
        return $this->pickup($driverCode);
    }

    private function pickup($driverCode)
    {
        $driverId = Driver::filterByDriverCode($driverCode)->value('id');

        return Order::filterByDriver($driverId)
            ->filterByStatus(Order::STATUS_RESERVED)
            ->filterByPickup(Auth::user()->dropPoint->id)
            ->get();
    }
}

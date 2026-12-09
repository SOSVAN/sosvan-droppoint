<?php

namespace App\Services\Order;

use App\Models\City;
use App\Models\Order;

class GetCityOrdersCountService
{
    public function handle()
    {
        return $this->getOrders();
    }

    private function getOrders()
    {
        $status = Order::STATUS_READY_TO_PICK_UP;

        return City::withCount(['orders' => function ($query) use ($status) {

            $query->filterByStatus($status);
        }])->get();
    }
}

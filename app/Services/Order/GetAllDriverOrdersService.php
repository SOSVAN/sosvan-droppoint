<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Traits\OrderFilterTrait;

class GetAllDriverOrdersService
{
    use OrderFilterTrait;

    public function handle($driverId, $filter=null, $statuses=null)
    {
        return $this->getAllDriverOrders($driverId, $filter, $statuses);
    }

    private function getAllDriverOrders($driverId, $filter, $statuses)
    {
        $orders = Order::filterByDriver($driverId);

        // Filter by statuses if provided
        if ($statuses && is_array($statuses) && count($statuses) > 0) {
            $orders = $orders->whereIn('status', $statuses);
        }

        if ($filter) {
            $orders = $this->getOrderQueryByFilter($orders, $filter);

            return $orders->orderBy('updated_at', 'DESC')->paginate(10);
        }

        return $orders->orderBy('updated_at', 'DESC')->paginate(10);
    }
}

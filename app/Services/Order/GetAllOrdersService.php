<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Traits\OrderFilterTrait;

class GetAllOrdersService
{
    use OrderFilterTrait;

    public function handle($filter = null)
    {
        return $this->getAllOrders($filter);
    }

    private function getAllOrders($filter)
    {
        $orders = Order::query();

        if ($filter) {
            $orders = $this->getOrderQueryByFilter($orders, $filter);

            return $orders->whereNot('status', Order::STATUS_UNPAYED)->orderBy('updated_at', 'DESC')->paginate(5);
        }

        return $orders->whereNot('status', Order::STATUS_UNPAYED)->orderBy('updated_at', 'DESC')->paginate(5);
    }
}

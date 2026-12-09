<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Traits\OrderFilterTrait;

class GetAllSenderOrdersService
{
    use OrderFilterTrait;

    public function handle($senderId, $filter=null)
    {
        return $this->getAllSenderOrders($senderId, $filter);
    }

    private function getAllSenderOrders($senderId, $filter)
    {
        $orders = Order::filterBySender($senderId);

        if ($filter) {
            $orders = $this->getOrderQueryByFilter($orders, $filter);

            return $orders->whereNot('status', Order::STATUS_UNPAYED)->orderBy('updated_at', 'DESC')->paginate(5);
        }

        return $orders->whereNot('status', Order::STATUS_UNPAYED)->orderBy('updated_at', 'DESC')->paginate(5);
    }
}

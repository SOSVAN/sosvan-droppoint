<?php

namespace App\Services\Order;

use App\Models\Order;

class GetAllOrdersByOrderIdService 
{

    public function handle($orderId) 
    {
        return $this->getAllOrdersByOrdersId($orderId);
    }

    private function getAllOrdersByOrdersId($orderId) 
    {
        $orders = Order::where('order_id', $orderId)
                       ->where('status', '!=', Order::STATUS_UNPAYED)
                       ->get();

        return $orders;
    }
}
<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\OrderDetails;

class Update
{
    public function handle($data, $order)
    {
        $this->update($data, $order);
    }

    private function update($data, $order): void
    {
        $this->orderUpdate($data, $order);
    }

    private function orderUpdate($data, $order): void
    {
        $updateData = [
            Order::COL_PICKUP_CITY_ID => $data->pickup_city_id,
            Order::COL_DELIVERY_CITY_ID => $data->delivery_city_id,
            Order::COL_PICKUP_ID => $data->pickup_id,
            Order::COL_DROP_OFF_ID => $data->drop_off_id,
            Order::COL_STATUS => $data->status,
        ];
    
        if (isset($data->drop_off_address)) {
            $updateData[Order::COL_DROP_OFF_ADDRESS] = $data->drop_off_address;
        }

        if (isset($data->drop_off_apartment)) {
            $updateData[Order::COL_DROP_OFF_APARTMENT] = $data->drop_off_apartment;
        }
    
        $order->update($updateData);
    }
}

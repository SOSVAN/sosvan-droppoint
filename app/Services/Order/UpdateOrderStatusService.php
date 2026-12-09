<?php

namespace App\Services\Order;

use App\Models\Order;

class UpdateOrderStatusService
{
    //TODO: overview service
    public function handle($request, $order): void
    {
        $this->updateStatus($request, $order);
    }

    private function updateStatus($request, $order): void
    {
        if ($request->input('status') == Order::STATUS_READY_TO_PICK_UP) {
            $order->driver_id = null;
            $order->reservation_start = null;
            $order->reservation_extension = 0;
        }

        if ($request->input('status') == Order::STATUS_RESERVED && $request->input('status') != $order->status) {
            $order->driver_id = $request->input('driver_id');
            $order->reservation_start = now();
        }

        $order->status = $request->input('status');
        $order->save();
    }
}

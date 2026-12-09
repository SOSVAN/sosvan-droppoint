<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\OrderReservationLog;
use App\Traits\AdminEmailTrait;
use App\Mail\Order\CancelledDriverOrderAdmin;
use Illuminate\Support\Facades\Mail;

class CancelReservationService
{
    use AdminEmailTrait;

    public function handle($order): void
    {
        $driverInfo = $order->driver;

        $this->cancelReservation($order);

        $admin = $this->getAdminEmail();

        Mail::to($admin)->queue(new CancelledDriverOrderAdmin(
            $order->shipment_code,
            $order->sender_phone,
            $order->recipient_phone,
            $order->pickupDropPoint,
            $order->pickupCity,
            $order->dropOffDropPoint,
            $order->deliveryCity,
            $order->orderCodes,
            $driverInfo,
            $order
        ));
    }

    private function cancelReservation($order): void
    {
        //

        OrderReservationLog::where('order_id', $order->id)->where('driver_id', $order->driver_id)->update([
            'status' => 'cancelled',
        ]);

        $order->driver_id = null;
        $order->reservation_start = null;
        $order->reservation_expires = null;
        $order->reservation_extension = 0;
        $order->status = Order::STATUS_READY_TO_PICK_UP;
        $order->save();
    }
}

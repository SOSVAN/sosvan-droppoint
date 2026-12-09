<?php

namespace App\Services\Order;

use App\Models\Order;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class ExtendReservationService
{
    public function handle($order): void
    {
        $this->extendReservation($order);
    }

    private function extendReservation($order): void
    {
        if ($order->status != Order::STATUS_RESERVED) {
            throw new BadRequestException("This order is not reserved.");
        } else if ($order->reservation_extension) {
            throw new BadRequestException("The reservation time has already been extended, it is possible only 1 time");
        }

        $currentReservationExpires = $order->reservation_expires;
        $newReservationExpires = date('Y-m-d H:i:s', strtotime($currentReservationExpires) + 30 * 60);

        $order->update([
            'reservation_extension' => 1,
            'reservation_expires' => $newReservationExpires,
        ]);
    }
}

<?php

namespace App\Services\Order;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class MarkUdropAsDeliveredService 
{
    public function handle($orderId): void 
    {
        $this->markAsDelivered($orderId);
    }

    private function markAsDelivered($orderId): void 
    {
        $order = Order::with(['deliveryType', 'orderDetails'])->where('id', $orderId)->first();
        
        if (!$order) {
            throw new BadRequestException('Užsakymas nerastas.');
        }

        // Check if order is assigned to current driver
        if ($order->driver_id !== Auth::user()->driver->id) {
            throw new BadRequestException('Šis užsakymas nepriskirtas jums.');
        }

        // Check if delivery type is drop_point (udrop)
        if (!$order->deliveryType || $order->deliveryType->name !== 'drop_point') {
            throw new BadRequestException('Šis užsakymas nėra pristatymas į drop point.');
        }

        // Check if this is a udrop order
        if (!$order->orderDetails || !$order->orderDetails->udrop_size) {
            throw new BadRequestException('Šis užsakymas nėra udrop tipo.');
        }

        // Check if order is in transit
        if ($order->status !== Order::STATUS_SHIPPING) {
            throw new BadRequestException('Užsakymas turi būti pervežimo būsenoje.');
        }

        // Update order status to delivered and record delivery completion time
        $order->update([
            'status' => Order::STATUS_DELIVERED,
            'delivery_completed_at' => now(),
            'delivery_duration_minutes' => $order->delivery_started_at 
                ? $order->delivery_started_at->diffInMinutes(now()) 
                : null
        ]);
    }
}

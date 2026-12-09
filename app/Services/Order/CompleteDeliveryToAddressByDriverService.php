<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\OrderCodes\RecipientCodeService;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class CompleteDeliveryToAddressByDriverService 
{
    public function __construct(
        private RecipientCodeService $recipientCodeService,
    ) {
    }

    public function handle($recipientCode): void 
    {
        $this->complete($recipientCode);
    }

    private function complete($recipientCode): void 
    {
        $record = $this->recipientCodeService->findActiveOrderCode($recipientCode);
        
        if (!$record) {
            throw new BadRequestException('Neteisingas gavėjo kodas. Patikrinkite ar teisingai įrašėte kodą.');
        }

        $order = $record->order;
        
        if (!$order) {
            throw new BadRequestException('Užsakymas nerastas.');
        }

        // Check if order is assigned to current driver
        if ($order->driver_id !== Auth::user()->driver->id) {
            throw new BadRequestException('Šis užsakymas nepriskirtas jums.');
        }

        // Check if delivery type is address (not drop point)
        if (!$order->deliveryType || $order->deliveryType->name !== 'address') {
            throw new BadRequestException('Šis užsakymas nėra pristatymas į adresą.');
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

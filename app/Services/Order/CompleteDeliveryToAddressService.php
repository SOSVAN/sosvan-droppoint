<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\OrderCodes\RecipientCodeService;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class CompleteDeliveryToAddressService 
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

        if (!$record || !$record->order) {
            throw new BadRequestException('Neteisingas gavėjo kodas. Patikrinkite ar teisingai įrašėte kodą.');
        }

        $order = $record->order;

        if (!$order->deliveryType || $order->deliveryType->name !== 'address') {
            throw new BadRequestException('Šis užsakymas nėra pristatymas į adresą.');
        }

        if ($order->status !== Order::STATUS_SHIPPING) {
            throw new BadRequestException('Užsakymas turi būti pervežimo būsenoje.');
        }

        $order->update([
            'status' => Order::STATUS_DELIVERED,
            'delivery_completed_at' => now(),
            'delivery_duration_minutes' => $order->delivery_started_at
                ? $order->delivery_started_at->diffInMinutes(now())
                : null,
        ]);
    }
}

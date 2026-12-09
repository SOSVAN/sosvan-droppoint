<?php

namespace App\Services\DropPoint;

use App\Jobs\UpdateDriverBonus;
use App\Mail\Order\Collected;
use App\Models\DeliveryType;
use App\Models\Order;
use App\Services\OrderCodes\RecipientCodeService;
use App\Traits\SenderEmailTrait;
use App\Traits\SmsTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CompletePickupService
{
    use SmsTrait, SenderEmailTrait;

    public function __construct(
        private RecipientCodeService $recipientCodeService,
    ) {
    }

    public function handle($recipientCode)
    {
        return $this->complete($recipientCode);
    }

    /**
     * @throws \Exception
     */
    private function complete($recipientCode)
    {
        $record = $this->recipientCodeService->findActiveOrderCode($recipientCode);
        if (!$record) {
            throw new \Exception('Tokio kodo nera. Prašome patikrinti ar teisingai įrašėte kodą.');
        }

        $order = $record->order;
        if (!$order) {
            throw new \Exception('Tokio užsakymo nera.');
        }

        if ($order->status === Order::STATUS_COLLECTED) {
            throw new \Exception('Ši siunta jau atsimta.');
        }

        if (!$order->deliveryType || $order->deliveryType->name !== DeliveryType::DELIVERY_TYPE_DROP_POINT) {
            throw new \Exception('Šis kodas nėra skirtas atsiėmimui drop point.');
        }

        if ($order->status !== Order::STATUS_DELIVERED) {
            throw new \Exception('Siunta dar nepasiekiama atsiėmimui.');
        }

        $user = Auth::user();
        $dropPoint = $user->dropPoint;
        $dropPoint->update([
            'receiver_collects_package_count' => $dropPoint->receiver_collects_package_count + 1,
        ]);

        $order->update(['status' => Order::STATUS_COLLECTED]);

        $email = $this->getSenderEmail($order);
        Mail::to($email)->queue(new Collected($order->shipment_code));

        UpdateDriverBonus::dispatch($order);

        return $order;
    }
}

<?php

namespace App\Services\DropPoint;

use App\Jobs\SmsJob;
use App\Models\Order;
use App\Traits\SmsTrait;
use App\Models\DeliveryType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class UpdatePickupShipmentsService
{
//    use SmsTrait;

    public function handle($list): void
    {
        $this->update($list);
    }

    /**
     * @throws \Symfony\Component\HttpFoundation\Exception\BadRequestException
     */
    private function update($list): void
    {
        foreach ($list as $item => $value) {
            $order = Order::with('deliveryType')->where('shipment_code', $value)->first();
            if(!$order) {
                throw new BadRequestException('Tokio užsakymo nėra.');
            }

            if($order->status == Order::STATUS_SHIPPING) {
                throw new BadRequestException('Siuntinys jau perduotas vežėjui.');
            }

            $user = Auth::user();
            $dropPoint = $user->dropPoint;
            $dropPoint->update([
                'carrier_picks_up_package_count' => $dropPoint->carrier_picks_up_package_count + 1,
            ]);

            $order->update([
                'status' => Order::STATUS_SHIPPING,
                'delivery_started_at' => now()
            ]);

            //Check if delivery type address than send message
            if ($order->deliveryType && $order->deliveryType->name === DeliveryType::DELIVERY_TYPE_ADDRESS) {
                $recipientCode = $order->orderCodes->recipient_code;
                dispatch(new SmsJob('Užsakymas nr.: '. $order->shipment_code .' yra vežamas ir su jumis susisieks vežėjas dėl pristatymo laiko. Jūsų atsiemimo kodas:' . $recipientCode, $order->recipient_phone));
                
                Log::info('SMS sent to recipient', [
                    'phone' => $order->recipient_phone,
                    'order_id' => $order->id,
                    'shipment_code' => $order->shipment_code,
                    'recipient_code' => $recipientCode
                ]);
                
//                $this->sendMessage('Užsakymas nr.: '. $order->shipment_code .' yra vežamas ir su jumis susisieks vežėjas dėl pristatymo laiko. Jūsų atsiemimo kodas:' . $recipientCode, $order->recipient_phone);
            }
        }
    }
}

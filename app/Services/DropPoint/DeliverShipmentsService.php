<?php

namespace App\Services\DropPoint;

use App\Jobs\SmsJob;
use App\Models\Order;
use App\Models\OrdersCodes;
use App\Traits\SmsTrait;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use App\Models\DeliveryType;

class DeliverShipmentsService
{
    use SmsTrait;

    public function handle($shipmentCodes)
    {
        return $this->deliver($shipmentCodes);
    }

    /**
     * @throws \Exception
     */
    private function deliver($shipmentCodes)
    {
        foreach ($shipmentCodes as $shipmentCode) {
            $order = Order::with(['deliveryType', 'deliveryCity', 'dropOffDropPoint', 'dropOffDropPoint.user'])->where('shipment_code', $shipmentCode)->first();
            if (!$order) {
                throw new \Exception('Neteisingas siuntos kodas. ' . $shipmentCode . '');
            }

            if($order->status === Order::STATUS_RESERVED) {
                throw new \Exception('Siuntinys jau rezervuotas vežėjo. Dar nepristatytas.');
            }

            if ($order->status === Order::STATUS_READY_TO_PICK_UP) {
                throw new \Exception('Ši siunta ' . $shipmentCode . ' dar nepaimta.');
            }

            if ($order->status === Order::STATUS_COLLECTED) {
                throw new \Exception('Ši siunta ' . $shipmentCode . ' jau atiduota.');
            }

            if ($order->status === Order::STATUS_DELIVERED) {
                throw new \Exception('Ši siunta ' . $shipmentCode . ' jau pristatyta.');
            }

            if ($order->drop_off_id != Auth::user()->dropPoint->id) {
                throw new \Exception("Pristatymo droppointas nesutampa su siuntos nurodytu pristatymo vieta. " . $shipmentCode);
            }
        }

        foreach ($shipmentCodes as $shipmentCode) {
            $order = Order::with(['deliveryType', 'deliveryCity', 'dropOffDropPoint', 'dropOffDropPoint.user'])->where('shipment_code', $shipmentCode)->first();


            if ($order) {
                // Check if the order's drop-off point matches with this drop point.
                //TODO Do we need to indicate the drop point off for these shipments here?

                $order->update([
                    'status' => Order::STATUS_DELIVERED,
                    'delivery_completed_at' => now(),
                    'delivery_duration_minutes' => $order->delivery_started_at 
                        ? $order->delivery_started_at->diffInMinutes(now()) 
                        : null
                ]);

                //Check if delivery type drop_point than send message
                if ($order->deliveryType && $order->deliveryType->name === DeliveryType::DELIVERY_TYPE_DROP_POINT) {
                    $workHours = $order->dropOffDropPoint->work_hours ?: null;
                    $workHoursString = $this->formatWorkHours($workHours);
                    $recipientCode = $order->orderCodes->recipient_code;
                    $address = $order->dropOffDropPoint->address;
                    $deliveryCity = $order->deliveryCity->name;
                    $dropOffPhone = $order->dropOffDropPoint->user->phone;


                    $user = Auth::user();
                    $dropPoint = $user->dropPoint;
                    $dropPoint->update([
                        'carrier_delivers_package_count' => $dropPoint->carrier_delivers_package_count + 1,
                    ]);

                    dispatch(new SmsJob('Sveiki siunta '. $shipmentCode .' Atsiimti adresu ' . $address . ', ' .
                        $deliveryCity . ', ' . $dropOffPhone .
                        ' Darbo valandos: ' . $workHoursString .
                        ' Atsiėmimo kodas:' . $recipientCode,
                        $order->recipient_phone));

                }
            }
        }
    }


    private function formatWorkHours($workHours) {
        if ($workHours === null) {
            return 'Nenurodyta';
        }

        $formatted = " I-V: " . ($workHours['mondayFriday'] ?? 'Nenurodyta') . "\n" .
                     " VI: " . ($workHours['saturday'] ?? 'Nenurodyta') . "\n" .
                    " VII: " . ($workHours['sunday'] ?? 'Nenurodyta');
        return $formatted;
    }
}

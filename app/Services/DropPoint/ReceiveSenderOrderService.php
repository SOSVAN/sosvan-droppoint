<?php

namespace App\Services\DropPoint;

use App\Mail\Order\ReadyToPickUp;
use App\Mail\Order\ReadyToPickUpAdmin;
use App\Models\Order;
use App\Models\OrdersCodes;
use App\Traits\SenderEmailTrait;
use App\Traits\AdminEmailTrait;
use App\Traits\SmsTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
//use Notification;
use App\Models\User;
use App\Jobs\SendOrderNotificationsJob;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class ReceiveSenderOrderService
{
    use SmsTrait, SenderEmailTrait, AdminEmailTrait;

    public function handle($shipmentCode)
    {
        $this->receiveOrder($shipmentCode);
    }

    /**
     * @throws \Symfony\Component\HttpFoundation\Exception\BadRequestException
     */
    private function receiveOrder($shipmentCode): void
    {
        $order = Order::where(Order::COL_SHIPMENT_CODE, $shipmentCode)->first();

        if(!$order) {
            throw new BadRequestException('Tokio užsakymo nera.');
        }

        if(!$order->shipment_code) {
            throw new BadRequestException('Tokio siuntinio nera.');
        }

        if($order->status === Order::STATUS_RESERVED) {
            throw new BadRequestException('Siuntinys jau rezervuotas vežėjo.');
        }

        if($order->status === Order::STATUS_SHIPPING) {
            throw new BadRequestException('Siuntinys jau pristatomas.');
        }

        if($order->status === Order::STATUS_READY_TO_PICK_UP) {
            throw new BadRequestException('Siuntinys jau atiduotas.');
        }

        if($order->status === Order::STATUS_DELIVERED) {
            throw new BadRequestException('Siuntinys jau pristatytas.');
        }

        if($order->status === Order::STATUS_COLLECTED) {
            throw new BadRequestException('Ši siunta jau atsimta.');
        }


        $this->checkOrderDropPoint($order);

        $order->update([
            'status' => Order::STATUS_READY_TO_PICK_UP
        ]);

        $user = Auth::user();
        $dropPoint = $user->dropPoint;
        $dropPoint->update([
            'sender_hands_over_package_count' => $dropPoint->sender_hands_over_package_count + 1,
        ]);

        $email = $this->getSenderEmail($order);
        $dropPointEmail = 'sosvandroppoint@gmail.com';

        Mail::to($email)->queue(new ReadyToPickUp($order->shipment_code));
        Mail::to($dropPointEmail)->queue(new ReadyToPickUpAdmin($order));

//        User::role('Driver')->chunk(100, function ($users) {
//            Notification::send($users, new OrderReceivedPush);
//        });

        // wtf...
               //Notification::send(User::all(), new OrderReceivedPush);
               SendOrderNotificationsJob::dispatch([$order]);

    }

    private function checkOrderDropPoint($order): void
    {
        // Update the 'pickup_id' of the order if it's different from the authenticated user's 'dropPoint' ID
        if ($order->pickup_id != Auth::user()->dropPoint->id) {
            $order->update(['pickup_id' => Auth::user()->dropPoint->id]);
        }
    }
}

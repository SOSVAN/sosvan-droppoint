<?php

namespace App\Services\Order;

use App\Jobs\ChangeOrderStatusJob;
use App\Models\Order;
use App\Models\OrderReservationLog;
use App\Traits\SenderEmailTrait;
use App\Traits\AdminEmailTrait;
use App\Mail\Order\ReservedOrderAdmin;
use App\Notifications\BusinessOrderReservedNotification;
use Illuminate\Support\Facades\Mail;
use Mockery\Exception;

class ReserveOrderService
{
    use AdminEmailTrait, SenderEmailTrait;

    public function handle($driver, $order): void
    {
        $this->reserveOrder($driver, $order);
    }

    /**
     * @throws \Exception
     */
    private function reserveOrder($driver, $order): void
    {

        if(auth()->user()->isSubscriptionExpired()) {
            throw new \Exception('Jūsų narystė pasibaigusi, prašome ją atnaujinti. Tada galėsite primti užsakymą.');
        }

        if(auth()->user()->isBanned()) {
            throw new \Exception('Jūsų paskyra užblokuota. Daugiau nebegalite rezervuoti siuntu. Prašome susisiekti su administratoriumi.');
        }

        if($driver->is_blocked) {
            throw new \Exception('Jūs esate blokuotas už nepasiėmimą siuntų. Susisiekite su administratoriumi.');
        }

        if(!$order) {
            throw new \Exception('Užsakymas nerastas.');
        }

        if($order->status === Order::STATUS_COLLECTED) {
            throw new \Exception('Ši siunta jau atsimta.');
        }

        if($order->status === Order::STATUS_RESERVED) {
            throw new \Exception('Ši siunta jau rezervuota.');
        }


        if($order->status !== Order::STATUS_READY_TO_PICK_UP) {
            throw new \Exception('Sis skelbimas nebera aktyvus.');
        }

        if($order->driver_id !== null) {
            throw new \Exception('Si siunta jau rezervuota.');
        }

        $order->driver_id = $driver->id;
        $order->reservation_start = now();
        $order->reservation_expires = now()->addHour();
        $order->status = Order::STATUS_RESERVED;
        $order->save();


        // @todo Check is time is ended and if ended block the user.


        $admin = $this->getAdminEmail();

        $this->createOrderReservationLog($order->id, $driver->id);

        ChangeOrderStatusJob::dispatch($order)->delay(now()->addHour());

        Mail::to($admin)->queue(new ReservedOrderAdmin(
            $order->shipment_code,
            $order->sender_phone,
            $order->recipient_phone,
            $order->pickupDropPoint,
            $order->pickupCity,
            $order->dropOffDropPoint,
            $order->deliveryCity,
            $order->orderCodes,
            $order->driver,
            $order
        ));

        // Siųsti notifikaciją business sender'iui jei tai business užsakymas
        if ($order->business_sender_id && $order->businessSender) {
            $businessSender = $order->businessSender;
            if ($businessSender->notifications_enabled) {
                $businessSender->user->notify(new BusinessOrderReservedNotification($order, $driver));
            }
        }
    }

    private function createOrderReservationLog($order_id, $driver_id): void
    {
        OrderReservationLog::create([
            OrderReservationLog::COL_ORDER_ID => $order_id,
            OrderReservationLog::COL_DRIVER_ID => $driver_id,
        ]);
    }
}

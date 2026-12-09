<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\OrderReservationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Traits\AdminEmailTrait;
use App\Mail\Order\CancelReservationOrderAdmin;
use App\Mail\DriverDidNotPickupOrder;
use Illuminate\Support\Facades\Mail;

class ChangeOrderStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, AdminEmailTrait;

    protected Order $order;

    /**
     * Create a new job instance.
     */
    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->order->status === Order::STATUS_RESERVED) {
            if ($this->order->reservation_extension === 0 && $this->order->reservation_expires <= now()) {
                // Pirmas bandymas - po 1 valandos
                $this->blockDriverAndResetOrder($this->order, 1);
                // Dispatch job po 30 minučių
                ChangeOrderStatusJob::dispatch($this->order)->delay(now()->addMinutes(30));
            } elseif ($this->order->reservation_extension === 1) {
                if ($this->order->reservation_expires <= now()) {
                    // Antras bandymas - po 1.5 valandos
                    $this->blockDriverAndResetOrder($this->order, 2);
                } else {
                    ChangeOrderStatusJob::dispatch($this->order)->delay(now()->addMinutes(30));
                }
            }
        }
    }

    private function resetOrder($order): void
    {
        $driverInfo = $order->driver()->first();


        OrderReservationLog::where('order_id', $order->id)->where('driver_id', $driverInfo->id)->update([
            'status' => 'cancelled',
        ]);


        $order->driver_id = null;
        $order->reservation_start = null;
        $order->reservation_expires = null;
        $order->reservation_extension = 0;
        $order->status = Order::STATUS_READY_TO_PICK_UP;
        $order->save();

        $admin = $this->getAdminEmail();

        Mail::to($admin)->queue(new CancelReservationOrderAdmin(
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

    private function blockDriverAndResetOrder($order, $attemptNumber): void
    {
        $driverInfo = $order->driver()->first();

        if (!$driverInfo) {
            return;
        }

        // Blokuoti vairuotoją
        $driverInfo->is_blocked = true;
        $driverInfo->blocked_at = now();
        $driverInfo->blocked_count = $driverInfo->blocked_count + 1;
        $driverInfo->save();

        // Atnaujinti reservation log
        OrderReservationLog::where('order_id', $order->id)->where('driver_id', $driverInfo->id)->update([
            'status' => 'cancelled',
        ]);

        // Grąžinti užsakymą į READY statusą
        $order->driver_id = null;
        $order->reservation_start = null;
        $order->reservation_expires = null;
        $order->reservation_extension = 0;
        $order->status = Order::STATUS_READY_TO_PICK_UP;
        $order->save();

        // Siųsti el. laišką administratoriui
        $admin = $this->getAdminEmail();
        Mail::to($admin)->queue(new DriverDidNotPickupOrder($order, $driverInfo, $attemptNumber));

        \Log::info('Driver blocked for not picking up order', [
            'driver_id' => $driverInfo->id,
            'driver_email' => $driverInfo->user->email,
            'order_id' => $order->id,
            'attempt_number' => $attemptNumber,
            'blocked_count' => $driverInfo->blocked_count
        ]);
    }
}

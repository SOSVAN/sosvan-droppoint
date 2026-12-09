<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Mail\Order\LateDeliveryNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Traits\AdminEmailTrait;
use Carbon\Carbon;

class CheckLateDeliveries extends Command
{
    use AdminEmailTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:check-late-deliveries';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tikrina ar vairuotojai pristatė siuntas per 5 valandas ir siunčia pranešimus administratoriui';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Tikrinami vėluojantys pristatymai...');

        // Rasti užsakymus, kurie yra IN_TRANSIT statusu
        // ir delivery_started_at buvo prieš daugiau nei 5 valandas
        // ir dar nėra delivery_completed_at (nepristatyti)
        $fiveHoursAgo = Carbon::now()->subHours(5);

        $lateOrders = Order::where('status', Order::STATUS_SHIPPING)
            ->whereNotNull('delivery_started_at')
            ->whereNull('delivery_completed_at')
            ->where('delivery_started_at', '<=', $fiveHoursAgo)
            ->whereNull('late_delivery_notification_sent_at') // Kad nesiunčiame kaskart
            ->with(['driver.user', 'pickupCity', 'deliveryCity', 'pickupDropPoint', 'dropOffDropPoint', 'deliveryType'])
            ->get();

        if ($lateOrders->isEmpty()) {
            $this->info('Vėluojančių pristatymų nerasta.');
            return;
        }

        $this->info("Rasta {$lateOrders->count()} vėluojančių pristatymų.");

        foreach ($lateOrders as $order) {
            try {
                $admin = $this->getAdminEmail();
                
                // Apskaičiuoti kiek valandų praėjo
                $hoursLate = $order->delivery_started_at->diffInHours(Carbon::now());
                
                Mail::to($admin)->queue(new LateDeliveryNotification($order, $hoursLate));

                // Pažymėti, kad pranešimas išsiųstas
                $order->late_delivery_notification_sent_at = Carbon::now();
                $order->save();

                $this->info("Išsiųstas pranešimas apie užsakymą #{$order->id} ({$order->shipment_code})");
                
                \Log::warning('Late delivery notification sent', [
                    'order_id' => $order->id,
                    'shipment_code' => $order->shipment_code,
                    'driver_id' => $order->driver_id,
                    'delivery_started_at' => $order->delivery_started_at,
                    'hours_late' => $hoursLate,
                ]);

            } catch (\Exception $e) {
                $this->error("Klaida siunčiant pranešimą apie užsakymą #{$order->id}: {$e->getMessage()}");
                \Log::error('Failed to send late delivery notification', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->info('Patikrinimas baigtas.');
    }
}


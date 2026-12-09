<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderReceivedPush;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendOrderNotificationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $orders;

    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    public function handle()
    {
        \Log::info('SendOrderNotificationsJob started', ['orders_count' => count($this->orders)]);

        // Gauti vairuotojus su įjungtais PWA pranešimais
        $drivers = User::role('Driver')
            ->whereHas('driver.settings', function ($query) {
                $query->where('pwa_notifications_enabled', true);
            })
            ->with(['driver.settings'])
            ->get();

        \Log::info('Drivers with PWA enabled found', ['drivers_count' => $drivers->count()]);

        foreach ($this->orders as $order) {
            \Log::info('Processing order', [
                'order_id' => $order->id,
                'pickup_city_id' => $order->pickup_city_id,
                'delivery_city_id' => $order->delivery_city_id
            ]);

            foreach ($drivers as $driver) {
                $settings = $driver->driver->settings;
                
                if (!$settings) {
                    \Log::warning('Driver has no settings', ['driver_id' => $driver->id]);
                    continue;
                }

                // Gauti miestų pavadinimus naudojant naujus metodus
                $pickupCity = $order->getPickupCityName();
                $deliveryCity = $order->getDeliveryCityName();

                // Jei business užsakymas, pickup_city_id gali būti null
                if($order->business_sender_id != null && $order->pickup_city_id == null){
                    // Business užsakymas - priimame visus pickup miestus
                    $pickupMatch = true;
                } else {
                    $pickupMatch = empty($settings->pickup_cities) || in_array($order->pickup_city_id, $settings->pickup_cities);
                }

                if($order->delivery_type_id == 2){
                    // Address delivery
                    $deliveryMatch = empty($settings->delivery_cities) || true;
                } else {
                    $deliveryMatch = empty($settings->delivery_cities) || in_array($order->delivery_city_id, $settings->delivery_cities);
                }

                // Paruošti delivery type filtrus (palaikomas masyvas)
                $deliveryTypeFilters = $settings->delivery_type_ids;
                if (empty($deliveryTypeFilters) && $settings->delivery_type_id) {
                    $deliveryTypeFilters = [$settings->delivery_type_id];
                }

                // Patikrinti ar vairuotojo nustatymai atitinka užsakymo tipą
                $typeMatch = empty($deliveryTypeFilters) || in_array($order->delivery_type_id, $deliveryTypeFilters);
                
                \Log::info('Driver settings check', [
                    'driver_id' => $driver->id,
                    'pickup_match' => $pickupMatch,
                    'delivery_match' => $deliveryMatch,
                    'type_match' => $typeMatch,
                    'order_pickup_city_id' => $order->pickup_city_id,
                    'order_delivery_city_id' => $order->delivery_city_id,
                    'settings_pickup_cities' => $settings->pickup_cities,
                    'settings_delivery_cities' => $settings->delivery_cities,
                    'settings_delivery_type_filters' => $deliveryTypeFilters
                ]);
                
                if ($pickupMatch && $deliveryMatch && $typeMatch) {
                    \Log::info('Sending notification', [
                        'driver_id' => $driver->id,
                        'pickup_city' => $pickupCity,
                        'delivery_city' => $deliveryCity
                    ]);
                    $driver->notify(new OrderReceivedPush($pickupCity, $deliveryCity));
                } else {
                    \Log::info('Driver does not match order criteria', ['driver_id' => $driver->id]);
                }
            }
        }

        \Log::info('SendOrderNotificationsJob completed');
    }
}

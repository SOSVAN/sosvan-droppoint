<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class OrderReceivedPush extends Notification implements ShouldQueue
{
    use Queueable;

    protected $pickupCity;
    protected $deliveryCity;

    public function __construct($pickupCity = null, $deliveryCity = null)
    {
        $this->pickupCity = $pickupCity;
        $this->deliveryCity = $deliveryCity;
    }

    public function via($notifiable)
    {
        return [WebPushChannel::class];
    }

    public function toWebPush($notifiable, $notification)
    {
        $url = rtrim(config("app.url"), '/') . '/driver/deliveries';
        
        // Sukurti pranešimo tekstą su miestų informacija
        $pickup = $this->pickupCity;
        $delivery = $this->deliveryCity;
        $body = "Naujas užsakymas: {$pickup} → {$delivery}";

        return (new WebPushMessage)
            ->title('Sosvan - Naujas užsakymas')
            ->icon('/images/icons/icon-72x72.png')
            ->body($body)
            ->action('Peržiūrėti', $url)
            ->data(['url' => $url]);
    }
}

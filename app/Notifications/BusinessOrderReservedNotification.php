<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\Driver;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class BusinessOrderReservedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $order;
    protected $driver;

    public function __construct(Order $order, Driver $driver)
    {
        $this->order = $order;
        $this->driver = $driver;
    }

    public function via($notifiable)
    {
        return [WebPushChannel::class];
    }

    public function toWebPush($notifiable, $notification)
    {
        $url = rtrim(config("app.url"), '/') . '/business-orders';
        
        $driverName = $this->driver->user->name . ' ' . $this->driver->user->surname;
        $body = "Laukite kurjerio siunta {$this->order->shipment_code}. Vairuotojas: {$driverName}";

        return (new WebPushMessage)
            ->title('Sosvan - Kurjeris rezervavo siuntą')
            ->icon('/images/icons/icon-72x72.png')
            ->body($body)
            ->action('Peržiūrėti', $url)
            ->data(['url' => $url]);
    }
}
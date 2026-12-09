<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Driver;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DriverDidNotPickupOrder extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $driver;
    public $attemptNumber;

    public function __construct(Order $order, Driver $driver, int $attemptNumber)
    {
        $this->order = $order;
        $this->driver = $driver;
        $this->attemptNumber = $attemptNumber;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vairuotojas nepaėmė rezervuotos siuntos',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.driverDidNotPickupOrder',
        );
    }
}

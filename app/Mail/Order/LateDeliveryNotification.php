<?php

namespace App\Mail\Order;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LateDeliveryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $hoursLate;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, int $hoursLate)
    {
        $this->order = $order;
        $this->hoursLate = $hoursLate;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'VĖLUOJANTIS PRISTATYMAS - ' . $this->order->shipment_code,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.order.lateDelivery',
        );
    }
}


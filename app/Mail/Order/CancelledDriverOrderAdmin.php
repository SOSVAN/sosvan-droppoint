<?php

namespace App\Mail\Order;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CancelledDriverOrderAdmin extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public ?string $shipmentCode,
        public string $senderPhone, 
        public string $recipientPhone, 
        public ?object $pickupDropPoint,
        public ?object $pickupCity,
        public ?object $deliveryDropPoint,
        public ?object $deliveryCity,
        public ?object $orderCodes,
        public ?object $driverInfo,
        public ?object $order = null
        )
    {
        //
        if ($this->pickupDropPoint && is_string($this->pickupDropPoint->work_hours)) {
            $this->pickupDropPoint->work_hours = json_decode($this->pickupDropPoint->work_hours, true) ?: null;
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vežėjas atšaukė užsakymo rezervaciją',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'email.cancelledDriverOrderAdmin',
            with: [
                'order_code' => $this->shipmentCode,
                'senderPhone' => $this->senderPhone,
                'recipientPhone' => $this->recipientPhone,
                'pickupInfo' => $this->pickupDropPoint,
                'pickupCity' => $this->pickupCity,
                'deliveryInfo' => $this->deliveryDropPoint,
                'deliveryCity' => $this->deliveryCity,
                'orderCodes' => $this->orderCodes,
                'driverInfo' => $this->driverInfo,
                'order' => $this->order,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

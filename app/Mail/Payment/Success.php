<?php

namespace App\Mail\Payment;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Success extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public string $shipmentCode,
        public string $code,
        public ?object $pickupInfo,
        public ?object $pickupCity,
        public ?object $deliveryInfo,
        public ?object $deliveryCity,
        public ?object $order = null
    )
    {
        if ($this->pickupInfo && is_string($this->pickupInfo->work_hours) && !empty($this->pickupInfo->work_hours)) {
            $this->pickupInfo->work_hours = json_decode($this->pickupInfo->work_hours, true) ?: null;
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Jūsų užsakymas priimtas sėkmingai',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'email.successPayment',
            with: [
                'shipmentCode' => $this->shipmentCode,
                'code' => $this->code,
                'pickupInfo' => $this->pickupInfo,
                'pickupCity' => $this->pickupCity,
                'deliveryInfo' => $this->deliveryInfo,
                'deliveryCity' => $this->deliveryCity,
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

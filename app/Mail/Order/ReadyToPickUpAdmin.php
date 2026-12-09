<?php

namespace App\Mail\Order;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReadyToPickUpAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public array $pickupInfo;
    public array $deliveryInfo;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Order $order
    )
    {
        // Load relationships
        $this->order->load([
            'pickupDropPoint', 
            'pickupCity', 
            'deliveryCity', 
            'dropOffDropPoint', 
            'orderCodes',
            'deliveryType'
        ]);

        // Prepare pickup information
        $this->pickupInfo = $this->preparePickupInfo();
        
        // Prepare delivery information
        $this->deliveryInfo = $this->prepareDeliveryInfo();
    }

    /**
     * Prepare pickup information based on pickup type
     */
    private function preparePickupInfo(): array
    {
        if ($this->order->pickup_type === 'office') {
            return [
                'type' => 'office',
                'address' => $this->order->pickup_address,
                'city' => $this->order->pickup_address_city,
                'zip_code' => $this->order->pickup_zip_code,
                'dropPoint' => null,
            ];
        }

        // Drop point pickup
        $dropPoint = $this->order->pickupDropPoint;
        if ($dropPoint && is_string($dropPoint->work_hours)) {
            $dropPoint->work_hours = json_decode($dropPoint->work_hours, true) ?: null;
        }

        return [
            'type' => 'drop_point',
            'address' => $dropPoint->address ?? null,
            'city' => $this->order->pickupCity->name ?? null,
            'zip_code' => $dropPoint->zip_code ?? null,
            'dropPoint' => $dropPoint,
        ];
    }

    /**
     * Prepare delivery information based on delivery type
     */
    private function prepareDeliveryInfo(): array
    {
        if ($this->order->deliveryType && $this->order->deliveryType->name === 'address') {
            return [
                'type' => 'address',
                'address' => $this->order->drop_off_address,
                'apartment' => $this->order->drop_off_apartment,
                'city' => $this->order->drop_off_address_city,
                'zip_code' => $this->order->drop_off_zip_code,
                'dropPoint' => null,
            ];
        }

        // Drop point or Udrop delivery
        $dropPoint = $this->order->dropOffDropPoint;
        if ($dropPoint && is_string($dropPoint->work_hours)) {
            $dropPoint->work_hours = json_decode($dropPoint->work_hours, true) ?: null;
        }

        return [
            'type' => 'drop_point',
            'address' => $dropPoint->address ?? null,
            'city' => $this->order->deliveryCity->name ?? null,
            'zip_code' => $dropPoint->zip_code ?? null,
            'dropPoint' => $dropPoint,
            'is_udrop' => $dropPoint && $dropPoint->type === 'udrop',
        ];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Naujas užsakymas sukurtas ir apmokėtas siuntėjo - ' . $this->order->shipment_code,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'email.orderReadyToPickUpAdmin',
            with: [
                'order' => $this->order,
                'order_code' => $this->order->shipment_code,
                'senderPhone' => $this->order->sender_phone,
                'recipientPhone' => $this->order->recipient_phone,
                'orderCodes' => $this->order->orderCodes,
                'pickupInfo' => $this->pickupInfo,
                'deliveryInfo' => $this->deliveryInfo,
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

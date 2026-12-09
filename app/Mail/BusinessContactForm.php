<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BusinessContactForm extends Mailable
{
    use Queueable, SerializesModels;

    public string $contactMessage;
    public string $phone;

    /**
     * Create a new message instance.
     */
    public function __construct(string $message, string $phone)
    {
        $this->contactMessage = $message;
        $this->phone = $phone;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nauja žinutė iš verslo kontaktų formos',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.business-contact',
            with: [
                'contactMessage' => $this->contactMessage,
                'phone' => $this->phone,
            ]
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

<?php

namespace App\Mail;

use App\Models\BusinessSender;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BusinessAccountVerificationRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $businessSender;

    /**
     * Create a new message instance.
     */
    public function __construct(BusinessSender $businessSender)
    {
        $this->businessSender = $businessSender;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nauja verslo paskyra reikalauja patvirtinimo',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.business-account-verification-request',
            with: [
                'businessSender' => $this->businessSender,
                'user' => $this->businessSender->user,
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

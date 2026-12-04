<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;
use InvalidArgumentException;

class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        if (! is_string($fromAddress) || trim($fromAddress) === '') {
            throw new InvalidArgumentException('Set MAIL_FROM_ADDRESS to your configured mail account.');
        }

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            replyTo: [new Address($this->data['sender_email'])],
            subject: $this->data['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invitation',
            with: ['data' => $this->data],
        );
    }
}

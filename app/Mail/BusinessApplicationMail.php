<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BusinessApplicationMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public string $emailSubject,
        public string $emailBody,
        public ?string $emailCc = null,
    ) {}

    public function envelope(): Envelope
    {
        $envelope = new Envelope(
            subject: $this->emailSubject,
        );

        if ($this->emailCc) {
            $envelope->cc($this->emailCc);
        }

        return $envelope;
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.business_application',
            with: [
                'subject' => $this->emailSubject,
                'body' => $this->emailBody,
            ],
        );
    }
}

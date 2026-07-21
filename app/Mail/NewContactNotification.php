<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewContactNotification extends Mailable
{
    use SerializesModels;

    public function __construct(
        public Contact $contact,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Contact Submission - {$this->contact->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.new_contact',
            with: [
                'contact' => $this->contact,
            ],
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\BusinessApplication;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewBusinessApplicationNotification extends Mailable
{
    use SerializesModels;

    public function __construct(
        public BusinessApplication $businessApplication,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Business Application - {$this->businessApplication->company_name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.new_business_application',
            with: [
                'application' => $this->businessApplication,
            ],
        );
    }
}

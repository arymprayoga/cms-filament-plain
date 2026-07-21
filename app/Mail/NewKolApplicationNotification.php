<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\KolApplication;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewKolApplicationNotification extends Mailable
{
    use SerializesModels;

    public function __construct(
        public KolApplication $kolApplication,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New KOL Application - {$this->kolApplication->full_name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.new_kol_application',
            with: [
                'application' => $this->kolApplication,
            ],
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\KolApplicationMail;
use App\Models\EmailSetting;
use App\Models\KolApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendKolApplicationEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public KolApplication $kolApplication,
        public EmailSetting $emailSetting,
    ) {}

    public function handle(): void
    {
        $variables = [
            'full_name' => $this->kolApplication->full_name,
            'email' => $this->kolApplication->email,
            'phone_number' => $this->kolApplication->phone_number,
            'country' => $this->kolApplication->country,
            'primary_platform' => $this->kolApplication->primary_platform,
            'profile_links' => $this->kolApplication->profile_links,
            'content_description' => $this->kolApplication->content_description,
            'audience_size' => $this->kolApplication->audience_size,
            'why_interested' => $this->kolApplication->why_interested,
            'domain_slug' => $this->kolApplication->domain_slug,
        ];

        $subject = $this->replaceVariables($this->emailSetting->subject, $variables);
        $body = $this->replaceVariables($this->emailSetting->body, $variables);

        $mailable = new KolApplicationMail($subject, $body, $this->emailSetting->cc);

        Mail::to($this->kolApplication->email)->send($mailable);
    }

    /**
     * @param  array<string, string|null>  $variables
     */
    private function replaceVariables(string $text, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $text = str_replace('{{'.$key.'}}', (string) $value, $text);
        }

        return $text;
    }
}

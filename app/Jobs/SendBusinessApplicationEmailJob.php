<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\BusinessApplicationMail;
use App\Models\BusinessApplication;
use App\Models\EmailSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendBusinessApplicationEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public BusinessApplication $businessApplication,
        public EmailSetting $emailSetting,
    ) {}

    public function handle(): void
    {
        $variables = [
            'company_name' => $this->businessApplication->company_name,
            'business_type' => $this->businessApplication->business_type,
            'contact_person' => $this->businessApplication->contact_person,
            'business_email' => $this->businessApplication->business_email,
            'country' => $this->businessApplication->country,
            'sales_channel' => $this->businessApplication->sales_channel,
            'company_website' => $this->businessApplication->company_website,
            'brands_carried' => $this->businessApplication->brands_carried,
            'domain_slug' => $this->businessApplication->domain_slug,
        ];

        $subject = $this->replaceVariables($this->emailSetting->subject, $variables);
        $body = $this->replaceVariables($this->emailSetting->body, $variables);

        $mailable = new BusinessApplicationMail($subject, $body, $this->emailSetting->cc);

        Mail::to($this->businessApplication->business_email)->send($mailable);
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

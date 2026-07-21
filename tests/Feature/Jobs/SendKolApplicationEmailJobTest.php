<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Jobs\SendKolApplicationEmailJob;
use App\Mail\KolApplicationMail;
use App\Models\EmailSetting;
use App\Models\KolApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendKolApplicationEmailJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_replaces_variables_and_sends_email(): void
    {
        Mail::fake();

        $kolApplication = KolApplication::factory()->create([
            'full_name' => 'John Doe',
            'email' => 'john@example.com',
            'primary_platform' => 'TikTok',
            'domain_slug' => 'global',
        ]);

        $emailSetting = EmailSetting::factory()->create([
            'subject' => 'Hello {{full_name}}',
            'body' => 'You will be invited on {{primary_platform}}',
            'cc' => 'cc@example.com',
            'type' => 'kol_application',
            'domain_slug' => 'global',
        ]);

        $job = new SendKolApplicationEmailJob($kolApplication, $emailSetting);
        $job->handle();

        Mail::assertSent(KolApplicationMail::class, function (KolApplicationMail $mail) {
            return $mail->emailSubject === 'Hello John Doe'
                && $mail->emailBody === 'You will be invited on TikTok'
                && $mail->emailCc === 'cc@example.com';
        });
    }

    public function test_job_sends_to_kol_email_address(): void
    {
        Mail::fake();

        $kolApplication = KolApplication::factory()->create([
            'email' => 'kol@example.com',
            'domain_slug' => 'global',
        ]);

        $emailSetting = EmailSetting::factory()->create([
            'subject' => 'Test',
            'body' => 'Body',
            'type' => 'kol_application',
            'domain_slug' => 'global',
        ]);

        $job = new SendKolApplicationEmailJob($kolApplication, $emailSetting);
        $job->handle();

        Mail::assertSent(KolApplicationMail::class, function (KolApplicationMail $mail) {
            return $mail->hasTo('kol@example.com');
        });
    }

    public function test_job_handles_null_values_in_variables(): void
    {
        Mail::fake();

        $kolApplication = KolApplication::factory()->create([
            'full_name' => 'Jane',
            'phone_number' => null,
            'domain_slug' => 'global',
        ]);

        $emailSetting = EmailSetting::factory()->create([
            'subject' => 'Hello {{full_name}}',
            'body' => 'Phone: {{phone_number}}',
            'type' => 'kol_application',
            'domain_slug' => 'global',
        ]);

        $job = new SendKolApplicationEmailJob($kolApplication, $emailSetting);
        $job->handle();

        Mail::assertSent(KolApplicationMail::class, function (KolApplicationMail $mail) {
            return $mail->emailSubject === 'Hello Jane'
                && $mail->emailBody === 'Phone: ';
        });
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Api\V1;

use App\Mail\NewKolApplicationNotification;
use App\Models\Domain;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class KolApplicationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_kol_application_and_sends_admin_notification_email(): void
    {
        Mail::fake();

        $adminEmail = 'admin@example.com';
        config(['mail.admin_notification_address' => $adminEmail]);

        $domain = Domain::create(['name' => 'Test Domain', 'slug' => 'test-domain']);

        $data = [
            'full_name' => 'John Doe',
            'email' => 'john@example.com',
            'phone_number' => '1234567890',
            'country' => 'United States',
            'primary_platform' => 'TikTok',
            'profile_links' => 'https://tiktok.com/@john',
            'content_description' => 'Tech reviews and tutorials',
            'audience_size' => '100K',
            'why_interested' => 'I love this brand',
        ];

        $response = $this->postJson("/api/v1/{$domain->slug}/kol-applications", $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'full_name' => 'John Doe',
                    'email' => 'john@example.com',
                ],
            ]);

        $this->assertDatabaseHas('kol_applications', [
            'full_name' => 'John Doe',
            'email' => 'john@example.com',
            'domain_slug' => $domain->slug,
        ]);

        Mail::assertQueued(NewKolApplicationNotification::class, function (NewKolApplicationNotification $mail) use ($adminEmail, $data) {
            return $mail->hasTo($adminEmail)
                && $mail->kolApplication->full_name === $data['full_name']
                && $mail->kolApplication->email === $data['email'];
        });
    }

    public function test_store_does_not_send_admin_email_when_config_is_null(): void
    {
        Mail::fake();

        config(['mail.admin_notification_address' => null]);

        $domain = Domain::create(['name' => 'Test Domain 2', 'slug' => 'test-domain-2']);

        $data = [
            'full_name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'country' => 'United States',
            'primary_platform' => 'Instagram',
            'profile_links' => 'https://instagram.com/@jane',
            'content_description' => 'Fashion content',
            'audience_size' => '50K',
            'why_interested' => 'Great opportunity',
        ];

        $response = $this->postJson("/api/v1/{$domain->slug}/kol-applications", $data);

        $response->assertStatus(201);

        Mail::assertNothingQueued();
    }
}

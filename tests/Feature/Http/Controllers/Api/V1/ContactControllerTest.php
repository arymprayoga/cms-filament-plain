<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Api\V1;

use App\Mail\NewContactNotification;
use App\Models\Domain;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_contact_and_sends_admin_notification_email(): void
    {
        Mail::fake();

        $adminEmail = 'admin@example.com';
        config(['mail.admin_notification_address' => $adminEmail]);

        $domain = Domain::create(['name' => 'Test Domain', 'slug' => 'test-domain']);

        $data = [
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone_number' => '0987654321',
            'inquiry_type' => 'general',
            'message' => 'I would like more information about your services.',
        ];

        $response = $this->postJson("/api/v1/{$domain->slug}/contacts", $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => 'Alice Smith',
                    'email' => 'alice@example.com',
                ],
            ]);

        $this->assertDatabaseHas('contacts', [
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'domain_slug' => $domain->slug,
        ]);

        Mail::assertQueued(NewContactNotification::class, function (NewContactNotification $mail) use ($adminEmail, $data) {
            return $mail->hasTo($adminEmail)
                && $mail->contact->name === $data['name']
                && $mail->contact->email === $data['email'];
        });
    }

    public function test_store_does_not_send_admin_email_when_config_is_null(): void
    {
        Mail::fake();

        config(['mail.admin_notification_address' => null]);

        $domain = Domain::create(['name' => 'Test Domain 2', 'slug' => 'test-domain-2']);

        $data = [
            'name' => 'Bob Jones',
            'email' => 'bob@example.com',
            'inquiry_type' => 'support',
            'message' => 'I need help with my account.',
        ];

        $response = $this->postJson("/api/v1/{$domain->slug}/contacts", $data);

        $response->assertStatus(201);

        Mail::assertNothingQueued();
    }
}

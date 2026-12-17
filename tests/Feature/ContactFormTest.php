<?php

namespace Tests\Feature;

use App\Mail\ContactNotificationMail;
use App\Models\ContactMessage;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(PortfolioSeeder::class);
    }

    public function test_valid_contact_submission_stores_message_and_sends_notification(): void
    {
        Mail::fake();

        $response = $this->postJson(route('contact.store'), [
            'name' => 'Sarah Ahmed',
            'email' => 'sarah@example.com',
            'subject' => 'Laravel Platform Consulting',
            'message' => 'Hello Nazmus, we would like to discuss a custom Laravel application.',
            'website' => '',
            'form_started_at' => time() - 10,
        ]);

        $response->assertCreated()
            ->assertJson([
                'status' => 'ok',
            ]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Sarah Ahmed',
            'email' => 'sarah@example.com',
            'subject' => 'Laravel Platform Consulting',
            'is_read' => false,
        ]);

        Mail::assertSent(ContactNotificationMail::class, function (ContactNotificationMail $mail): bool {
            return $mail->contactMessage->email === 'sarah@example.com';
        });
    }

    public function test_honeypot_and_fast_submission_are_rejected_as_spam(): void
    {
        Mail::fake();

        $this->postJson(route('contact.store'), [
            'name' => 'Bot User',
            'email' => 'bot@example.com',
            'subject' => 'Buy Crypto Now',
            'message' => 'Automated spam message content.',
            'website' => 'https://spam.example.com',
            'form_started_at' => time() - 20,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['website']);

        $this->postJson(route('contact.store'), [
            'name' => 'Instant Bot',
            'email' => 'instant@example.com',
            'subject' => 'Instant Submit',
            'message' => 'Submitted immediately without human delay.',
            'website' => '',
            'form_started_at' => time(),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['message']);

        $this->assertSame(0, ContactMessage::query()->count());
        Mail::assertNothingSent();
    }
}

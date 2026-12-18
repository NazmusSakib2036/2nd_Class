<?php

namespace Tests\Feature;

use App\Mail\ContactNotificationMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_valid_contact_submission_sends_notification_without_database(): void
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

        Mail::assertSent(ContactNotificationMail::class, function (ContactNotificationMail $mail): bool {
            return $mail->contactMessage->email === 'sarah@example.com'
                && $mail->contactMessage->name === 'Sarah Ahmed'
                && $mail->contactMessage->subject === 'Laravel Platform Consulting';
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

        Mail::assertNothingSent();
    }
}

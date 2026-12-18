<?php

namespace App\Services;

use App\Mail\ContactNotificationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Fluent;

class ContactService
{
    public function __construct(protected PortfolioDataService $portfolioData) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function storeAndNotify(array $data, ?string $ipAddress, ?string $userAgent): Fluent
    {
        $inquiry = new Fluent([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'subject' => trim($data['subject']),
            'message' => trim($data['message']),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent ? substr($userAgent, 0, 490) : null,
            'created_at' => now(),
        ]);

        Log::info('Portfolio contact inquiry received.', [
            'name' => $inquiry->name,
            'email' => $inquiry->email,
            'subject' => $inquiry->subject,
            'ip_address' => $inquiry->ip_address,
        ]);

        $settings = $this->portfolioData->getSettings();

        if ($settings->email_notifications_enabled && $settings->contact_notification_email) {
            try {
                Mail::to($settings->contact_notification_email)
                    ->send(new ContactNotificationMail($inquiry));
            } catch (\Throwable $e) {
                Log::warning('Failed to send contact notification email.', [
                    'email' => $inquiry->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $inquiry;
    }
}

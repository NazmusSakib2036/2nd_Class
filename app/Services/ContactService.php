<?php

namespace App\Services;

use App\Mail\ContactNotificationMail;
use App\Models\ContactMessage;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function storeAndNotify(array $data, ?string $ipAddress, ?string $userAgent): ContactMessage
    {
        $message = ContactMessage::query()->create([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'subject' => trim($data['subject']),
            'message' => trim($data['message']),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent ? substr($userAgent, 0, 490) : null,
        ]);

        $settings = WebsiteSetting::query()->first();

        if ($settings?->email_notifications_enabled && $settings->contact_notification_email) {
            try {
                Mail::to($settings->contact_notification_email)
                    ->send(new ContactNotificationMail($message));
            } catch (\Throwable $e) {
                Log::warning('Failed to send contact notification email.', [
                    'contact_message_id' => $message->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $message;
    }
}

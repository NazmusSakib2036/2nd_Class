<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Portfolio Inquiry</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0b0f17; color: #e2e8f0; padding: 32px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background: #111827; border: 1px solid #1e293b; border-radius: 12px; padding: 28px;">
        <p style="margin: 0 0 8px; font-size: 12px; text-transform: uppercase; letter-spacing: 0.1em; color: #38bdf8;">Portfolio Contact Notification</p>
        <h1 style="margin: 0 0 20px; font-size: 20px; color: #f8fafc;">{{ $contactMessage->subject }}</h1>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px 0; color: #94a3b8; width: 90px; font-size: 14px;">From:</td>
                <td style="padding: 8px 0; color: #f8fafc; font-size: 14px;">{{ $contactMessage->name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #94a3b8; font-size: 14px;">Email:</td>
                <td style="padding: 8px 0; color: #38bdf8; font-size: 14px;">{{ $contactMessage->email }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #94a3b8; font-size: 14px;">Received:</td>
                <td style="padding: 8px 0; color: #cbd5e1; font-size: 14px;">{{ $contactMessage->created_at?->format('M j, Y · g:i A') }}</td>
            </tr>
        </table>

        <div style="background: #0b0f17; border: 1px solid #1e293b; border-radius: 8px; padding: 16px; color: #e2e8f0; font-size: 15px; line-height: 1.6; white-space: pre-line;">{{ $contactMessage->message }}</div>

        <p style="margin: 20px 0 0; font-size: 13px; color: #64748b;">
            You can reply directly to this email or manage this inquiry inside your Admin Dashboard.
        </p>
    </div>
</body>
</html>

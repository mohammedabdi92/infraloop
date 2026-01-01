<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Contacting Infraloop</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%);
            color: white;
            padding: 40px 30px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        .content {
            background: #f8f9fa;
            padding: 40px 30px;
            border-radius: 0 0 8px 8px;
        }
        .message-box {
            background: white;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #0ea5e9;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0; font-size: 28px;">Thank You!</h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 16px;">We've received your message</p>
    </div>

    <div class="content">
        <p>Dear {{ $contactRequest->name }},</p>

        <div class="message-box">
            <p style="margin: 0 0 10px 0; font-size: 16px;"><strong>Your request has been successfully submitted!</strong></p>
            <p style="margin: 0; color: #666;">Our team will review your inquiry and get back to you as soon as possible, typically within 24-48 hours.</p>
        </div>

        <p><strong>Here's a summary of your contact request:</strong></p>

        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden;">
            <tr style="background: #f8f9fa;">
                <td style="padding: 12px; border-bottom: 1px solid #e0e0e0; font-weight: 600; width: 30%;">Name:</td>
                <td style="padding: 12px; border-bottom: 1px solid #e0e0e0;">{{ $contactRequest->name }}</td>
            </tr>
            <tr>
                <td style="padding: 12px; border-bottom: 1px solid #e0e0e0; font-weight: 600; background: #f8f9fa;">Email:</td>
                <td style="padding: 12px; border-bottom: 1px solid #e0e0e0;">{{ $contactRequest->email }}</td>
            </tr>
            <tr style="background: #f8f9fa;">
                <td style="padding: 12px; font-weight: 600;">Phone:</td>
                <td style="padding: 12px;">{{ $contactRequest->phone }}</td>
            </tr>
        </table>

        <div class="message-box" style="margin-top: 30px; border-left-color: #10b981;">
            <p style="margin: 0; color: #047857; font-weight: 600;">What happens next?</p>
            <ul style="margin: 10px 0 0 0; padding-left: 20px; color: #666;">
                <li>Our team will review your request</li>
                <li>We'll reach out to discuss your project requirements</li>
                <li>Together, we'll create a solution tailored to your needs</li>
            </ul>
        </div>

        <div class="footer">
            <p style="margin: 0 0 10px 0;"><strong>Infraloop</strong></p>
            <p style="margin: 0; font-size: 13px;">Your Technical Solutions Partner</p>
            <p style="margin: 10px 0 0 0; font-size: 13px;">If you have any immediate questions, feel free to reply to this email.</p>
        </div>
    </div>
</body>
</html>

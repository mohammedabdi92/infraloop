<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Request</title>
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
            padding: 30px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .info-row {
            margin: 15px 0;
            padding: 12px;
            background: white;
            border-radius: 4px;
        }
        .label {
            font-weight: 600;
            color: #0369a1;
            display: block;
            margin-bottom: 5px;
        }
        .value {
            color: #333;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0;">New Contact Request</h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9;">Infraloop</p>
    </div>

    <div class="content">
        <p>You have received a new contact request from your website:</p>

        <div class="info-row">
            <span class="label">Name:</span>
            <span class="value">{{ $contactRequest->name }}</span>
        </div>

        <div class="info-row">
            <span class="label">Email:</span>
            <span class="value"><a href="mailto:{{ $contactRequest->email }}">{{ $contactRequest->email }}</a></span>
        </div>

        <div class="info-row">
            <span class="label">Phone:</span>
            <span class="value"><a href="tel:{{ $contactRequest->phone }}">{{ $contactRequest->phone }}</a></span>
        </div>

        @if($contactRequest->message)
        <div class="info-row">
            <span class="label">Message:</span>
            <div class="value" style="white-space: pre-wrap;">{{ $contactRequest->message }}</div>
        </div>
        @endif

        @if($contactRequest->service_interest)
        <div class="info-row">
            <span class="label">Service Interest:</span>
            <span class="value">{{ ucfirst($contactRequest->service_interest) }}</span>
        </div>
        @endif

        <div class="info-row">
            <span class="label">Submitted:</span>
            <span class="value">{{ $contactRequest->created_at->format('F j, Y \a\t g:i A') }}</span>
        </div>

        <div class="footer">
            <p>This is an automated notification from your Infraloop website.</p>
        </div>
    </div>
</body>
</html>

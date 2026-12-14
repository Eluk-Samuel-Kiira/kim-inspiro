<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #2D2238; background: #FBF5F9; margin: 0; padding: 20px; }
        .wrap { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 10px; overflow: hidden; border: 1px solid #EADCE6; }
        .header { background: #5C2254; color: #fff; padding: 24px; text-align: center; }
        .header h1 { margin: 0; font-size: 20px; }
        .body { padding: 28px; }
        .row { margin-bottom: 14px; border-bottom: 1px solid #F0E6EE; padding-bottom: 10px; }
        .label { font-size: 12px; text-transform: uppercase; color: #B45C9E; font-weight: bold; display: block; margin-bottom: 4px; }
        .value { font-size: 15px; color: #2D2238; }
        .footer { background: #FBF5F9; padding: 16px; text-align: center; font-size: 12px; color: #7A6B85; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="header">
            <h1>New Booking Request</h1>
        </div>
        <div class="body">
            <div class="row">
                <span class="label">Client Name</span>
                <span class="value">{{ $booking->full_name }}</span>
            </div>
            <div class="row">
                <span class="label">Organization</span>
                <span class="value">{{ $booking->organization ?? 'Individual' }}</span>
            </div>
            <div class="row">
                <span class="label">Email</span>
                <span class="value">{{ $booking->email }}</span>
            </div>
            <div class="row">
                <span class="label">Phone</span>
                <span class="value">{{ $booking->phone }}</span>
            </div>
            <div class="row">
                <span class="label">Service Interested In</span>
                <span class="value">{{ $booking->service_interested_in ?? 'General Inquiry' }}</span>
            </div>
            <div class="row">
                <span class="label">Preferred Date</span>
                <span class="value">{{ $booking->preferred_date ? $booking->preferred_date->format('D, j M Y') : 'Any date' }}</span>
            </div>
            <div class="row" style="border-bottom:none;">
                <span class="label">Message</span>
                <span class="value">{{ $booking->message ?? 'No message provided' }}</span>
            </div>
        </div>
        <div class="footer">
            Kim Inspirations · Because Mental Health Matters
        </div>
    </div>
</body>
</html>
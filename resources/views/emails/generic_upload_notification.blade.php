<!DOCTYPE html>
<html>
<head>
    <title>Upload Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <div style="border: 1px solid #ccc; padding: 20px;">
        {{-- Inline logo using $message->embed() --}}
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="{{ $message->embed(public_path('assets/img/logo1.png')) }}" alt="GreenTick HR Logo" style="height: 50px;">
        </div>

        <p>Dear {{ $userName ?? 'User' }},</p>

        <p>{!! nl2br(e($bodyText)) !!}</p>

        <p>Thank you and Regards,<br><br>
            GreenTick HR Solutions<br>
            <strong>Tech Team</strong>
        </p>
    </div>
</body>
</html>

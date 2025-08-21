<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to GreenTick HR</title>
    <style>
        .email-header {
            background-color: #002147;
            color: white;
            padding: 10px;
            text-align: center;
        }
        .email-body {
            font-family: Arial, sans-serif;
            padding: 24px;
            line-height: 1.6;
        }
        .email-footer {
            background-color: #f1f1f1;
            color: #333;
            text-align: center;
            padding: 10px;
            font-size: 12px;
        }
        .logo {
            height: 48px;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 10px 24px;
            background: #33CC33;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 18px;
        }
    </style>
</head>
<body>
    <div class="email-header">
        <img src="{{ $message->embed(public_path('assets/img/logo1.png')) }}" alt="GreenTick HR Logo" class="logo">
    </div>
    <div class="email-body">
        <p>Hi <b>{{ $name }}</b>,</p>
        <p>Welcome to GreenTick HR! Here is your password and login URL:</p>
        <p><b>Password:</b> <span style="font-family:monospace;">{{ $password }}</span></p>
        <p>
            <a href="{{ url('/') }}" class="btn">Login to GreenTick HR</a>
        </p>
        <p style="margin-top:24px;">If you have any questions, feel free to contact us at <a href="mailto:info@greentickhr.com">info@greentickhr.com</a>.</p>
    </div>
    <div class="email-footer">
        &copy; {{ date('Y') }} GreenTick HR Solutions. All rights reserved.
    </div>
</body>
</html>

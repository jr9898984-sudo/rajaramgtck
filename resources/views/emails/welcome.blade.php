<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <style>
        .email-header {
            background-color: #002147;
            color: white;
            padding: 10px;
            text-align: center;
        }
        .email-footer {
            background-color: #f1f1f1;
            color: #333;
            text-align: center;
            padding: 10px;
            font-size: 12px;
        }
        .email-body {
            font-family: Arial, sans-serif;
            padding: 20px;
            line-height: 1.6;
        }
        .email-body img {
            max-width: 100%;
            height: auto;
        }
        .email-body video {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>

<div class="email-header" style="display: flex; align-items: center; justify-content: space-between;">
    <img src="cid:logo1.png" alt="GreenTick HR Logo" class="img-fluid" style="height: 50px; margin-right: 10px;">
    <div style="text-align: left;">
        <h1 style="margin: 0; font-size: 1.5em;">GreenTick HR Solutions</h1>
        <p style="margin: 0; font-size: 1em;">{{ $subject }}</p>
    </div>
</div>

    <div class="email-body">
        <p>{{ $msg }}</p>
        
        <img src="cid:new_year_image_2025.png" alt="New Year Image" class="img-fluid" style="height: 200px;">

        <!-- Logo Image -->
        
       
    </div>
    
    <div class="email-footer">
        <p>Thank you and Regards,<br>GreenTick HR Solutions<br>
        GreenTick HR Solutions | Contact Us: info@greentickhr.com</p>
    </div>
</body>
</html>

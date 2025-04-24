<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bulk Document Download</title>
    <style>
        /* Reset default margins and paddings */
        body, table, td, p {
            margin: 0;
            padding: 0;
        }
        /* Optional: Ensure tables collapse borders */
        table {
            border-collapse: collapse;
        }
    </style>
</head>
<body style="font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background: #ffffff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <tr>
            <td>
                <h3 style="color: #2a9d8f;">Hi Sir and Madam,</h3>
                <p style="font-size: 16px; line-height: 1.6;">
                    {!! nl2br(e($messageContent)) !!}
                </p>
                <p style="font-size: 16px; line-height: 1.6;">
                    Attached to this email are the requested bulk documents in ZIP format.
                </p>
                <br>
                <p style="font-size: 16px;">
                    Regards,<br>
                    <strong>Greentick HR Team</strong><br>
                    <img src="{{ $message->embed(public_path('assets/img/logo1.png')) }}" alt="Logo" style="width: 100px; height: auto;">

                </p>

            </td>
        </tr>
    </table>
</body>
</html>

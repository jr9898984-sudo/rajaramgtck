<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bulk Report - {{ $branchName }} - {{ $formattedMonthYear }}</title>
    <style>
        body, table, td, p {
            margin: 0;
            padding: 0;
        }
        table {
            border-collapse: collapse;
        }
    </style>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 8px;">
        <tr>
            <td style="padding: 20px;">
                <h3 style="color: #2a9d8f;">Hi Sir/Madam,</h3>

                <p style="font-size: 16px; line-height: 1.6;">
                    Please find attached the bulk reports for <strong>{{ $branchName }}</strong>,
                    <strong>{{ $stateName }}</strong> for <strong>{{ $formattedMonthYear }}</strong>.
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

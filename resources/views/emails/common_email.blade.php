<!DOCTYPE html>
<html>
<head>
    <title>Payment & Calendar Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        h2, h3 {
            text-align: center;
            padding: 10px;
            border-radius: 5px;
        }
        h2 {
            background-color: #FFCDCC;
            color: black;
        }
        h3 {
            background-color: #CCFEFF;
            color: black;
        }
        p {
            font-size: 16px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 10px;
        }
        th {
            background-color: #0073e6;
            color: white;
        }
        .footer {
            font-size: 14px;
            color: #555;
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">

        <h2>Upcoming Payment Due Reminders</h2>

        <h3>State Name: {{ $paymentCalendarData['state_name'] ?? 'N/A' }}</h3>      

        <table>
            <thead>
                <tr>
                    <th>Name of Act</th>
                    <th>Type of Act</th>
                    <th>Description</th>
                    <th>Form Name/Number</th>
                    <th>Activity Type</th>
                    <th>Frequency</th>
                    <th>Period</th>
                    <th>Due Date</th>
                    <th>Applicability</th>
                    <th>Payment Mode</th>
                    <th>Type</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($paymentCalendarData['events']) && count($paymentCalendarData['events']) > 0)
                    @foreach($paymentCalendarData['events'] as $event)
                        <tr>
                            <td>{{ $event['name_of_act'] ?? 'N/A' }}</td>
                            <td>{{ $event['type_of_act'] ?? 'N/A' }}</td>
                            <td>{{ $event['description'] ?? 'N/A' }}</td>
                            <td>{{ $event['form_name_number'] ?? 'N/A' }}</td>
                            <td>{{ $event['activity_type'] ?? 'N/A' }}</td>
                            <td>{{ $event['frequency'] ?? 'N/A' }}</td>
                            <td>{{ $event['period'] ?? 'N/A' }}</td>
                            <td>{{ $event['due_date'] ?? 'N/A' }}</td>
                            <td>{{ $event['applicability'] ?? 'N/A' }}</td>
                            <td>{{ $event['payment_mode'] ?? 'N/A' }}</td>
                            <td>{{ $event['type'] ?? 'N/A' }}</td>
                            <td>{{ $event['remarks'] ?? 'N/A' }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" style="text-align: center;">No upcoming payments due.</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <p>Best regards,</p>
        <p><strong>GreenTickHR</strong></p>

        <div class="footer">
            <p><small>Secure Token: {{ $tokenKey }}</small></p>
        </div>
    </div>
</body>
</html>

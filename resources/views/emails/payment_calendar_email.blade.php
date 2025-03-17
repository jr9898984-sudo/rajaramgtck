<!DOCTYPE html>
<html>
<head>
    <title>Payment & Calendar Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #0073e6;
            color: white;
        }
        h2 {
            background-color: #0073e6;
            color: white;
            padding: 10px;
            text-align: center;
        }
        p {
            font-size: 16px;
        }
    </style>
</head>
<body>
<h2 style="background-color: #FFCDCC; color: black; padding: 10px; text-align: center;">
    Upcoming Payment Due Reminders
</h2>
    @foreach($paymentCalendarData as $state)
                <h3 style="background-color: #CCFEFF; color: black; padding: 8px;">
                State Name: {{ $state['state_name'] }}
            </h3>      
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
                @foreach($state['events'] as $event)
                    <tr>
                        <td>{{ $event->name_of_act }}</td>
                        <td>{{ $event->type_of_act }}</td>
                        <td>{{ $event->description }}</td>
                        <td>{{ $event->form_name_number }}</td>
                        <td>{{ $event->activity_type }}</td>
                        <td>{{ $event->frequency }}</td>
                        <td>{{ $event->period }}</td>
                        <td>{{ $event->due_date }}</td>
                        <td>{{ $event->applicability }}</td>
                        <td>{{ $event->payment_mode }}</td>
                        <td>{{ $event->type }}</td>
                        <td>{{ $event->remarks }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <p>Best regards,</p>
    <p><strong>GreenTickHR</strong></p>

    <p><small>Secure Token: {{ $tokenKey }}</small></p>
</body>
</html>

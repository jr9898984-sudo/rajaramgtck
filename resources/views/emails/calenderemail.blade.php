<!DOCTYPE html>
<html>
<head>
    <title>Upcoming Calendar Events</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Upcoming Calendar Events</h2>
    <p>Hello,</p>
    <p>Here are the upcoming events from the calendar:</p>

    <table>
        <thead>
            <tr>
                <th>Type of Act</th>
                <th>State</th>
                <th>Activity Type</th>
                <th>Period</th>
                <th>Due Date</th>
                <th>Type</th>
            </tr>
        </thead>
        <tbody>
            @foreach($calendarData as $event)
                <tr>
                    <td>{{ $event->type_of_act }}</td>
                    <td>{{ $event->stateId }}</td>
                    <td>{{ $event->activity_type }}</td>
                    <td>{{ $event->period }}</td>
                    <td>{{ $event->due_date }}</td>
                    <td>{{ $event->type }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Best Regards,</p>
    <p>GreenTick HR Solutions</p>

</body>
</html>

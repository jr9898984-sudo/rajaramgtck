<!DOCTYPE html>
<html>
<head>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <table style="width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th colspan="7" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                    Form " B "<br>(See rule 29) <br>
                    Register of wages <br>
                    <span style="font-size: 14px;">
                        The Tamil Nadu Labour Welfare Fund Act, 1972 and Rules, 1973
                    </span>
                </th>
            </tr>
            <tr>
                <th colspan="2" style="text-align: left;">Name and Address of the establishment</th>
                <td colspan="5" style="text-align: left;">
                    {{ $common_info['company_name'] ?? 'Nil' }},
                    <br>{{ $common_info['branch_address'] ?? 'Nil' }} - {{ $common_info['location_code'] ?? 'Nil' }},
                    {{ $common_info['state_name'] ?? 'Nil' }}
                </td>
            </tr>
            <tr>
                <th colspan="2" style="text-align: left;">For the year of</th>
                <td colspan="5" style="text-align: left;">
                    {{ $common_info['year'] ?? 'Nil' }}
                </td>
            </tr>
            <tr>
                <th rowspan="3">For the period of</th>
                <th rowspan="3">Total number of employees</th>
                <th rowspan="3">Total emoluments payable during the month including basic wages, D.A, O.T., and bonus</th>
                <th colspan="2">Amounts deducted during the month</th>
                <th rowspan="3">Amount actually paid during the month</th>
                <th rowspan="3">Balance due to the employees</th>
            </tr>
            <tr>
                <th>Fine</th>
                <th>Other deductions</th>
            </tr>
            <tr>
                <th>(a)</th>
                <th>(b)</th>
            </tr>
            <tr>
                <th>(1)</th>
                <th>(2)</th>
                <th>(3)</th>
                <th colspan="2">(4)</th>
                <th>(5)</th>
                <th>(6)</th>
            </tr>
        </thead>
        <tbody>
            @if (isset($month_data) && count($month_data))
                @foreach ($month_data as $month => $data)
                    @php
                        $monthName = ucfirst($month); // e.g., Jul, Aug
                        $year = $common_info['year'] ?? date('Y');
                    @endphp
                    <tr>
                        <td style="text-align: left;">{{ $monthName }} - {{ $year }}</td>
                        <td>{{ $data['unique_employee_count'] ?? 'NIL' }}</td>
                        <td>{{ $data['total_gross'] ?? 'NIL' }}</td>
                        <td>{{ $data['total_fines'] ?? 'NIL' }}</td>
                        <td>{{ $data['total_deduction'] ?? 'NIL' }}</td>
                        <td>{{ $data['next_wages'] ?? 'NIL' }}</td>
                        <td>{{  $data['balance_Due'] ?? 'NIL'}}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="7" style="text-align: center;">No data available</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>

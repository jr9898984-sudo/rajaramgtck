<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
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
                        <!-- Wage Register Table -->
                        <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%; font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th colspan="16" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            Form IV <br>&nbsp;[Rule 26 (2)] <br>
                                            Overtime Register for Workers <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            The Minimum Wages (Tamil Nadu) Rules, 1953
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th colspan="6" style="text-align: left;">Name of Establishment</th>
                                        <td colspan="10" style="text-align: left;">
                                            @if (isset($details) && count($details))
                                                {{ $details[0]['company_name'] ?? 'No company name available' }},<br>
                                                {{ $details[0]['branch_address'] ?? 'No branch name available' }} - {{ $details[0]['location_code'] ?? 'No location code available' }}, 
                                                {{ $details[0]['state_name'] ?? 'No State available'}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="6" style="text-align: left;">Monthly ending</th>
                                        <td colspan="10" style="text-align: left;">
                                            @if (isset($details) && count($details))
                                                {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? 'No registered available')->format('M') }}
                                            @endif
                                        </td>
                                    </tr>

                                    <tr style="text-align: center;">
                                        <th>SL No.</th>
                                        <th>Emp. ID</th>
                                        <th>Name</th>
                                        <th>Father's / Husband's Name</th>
                                        <th>Sex</th>
                                        <th>Designation and Department</th>
                                        <th>Dates on which overtime worked</th>
                                        <th>Extent of overtime on each occasion</th>
                                        <th>Total overtime worked</th>
                                        <th>Normal hours</th>
                                        <th>Normal rate</th>
                                        <th>Overtime rate</th>
                                        <th>Normal earnings</th>
                                        <th>Overtime earnings</th>
                                        <th>Total earnings</th>
                                        <th>Dates on which overtime payments</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr style="text-align: center;">
                                            <th colspan="1">1</th>
                                            <th colspan="1">1A</th>
                                            <th>2</th>
                                            <th>3</th>
                                            <th>4</th>
                                            <th>5</th>
                                            <th>6</th>
                                            <th>7</th>
                                            <th>8</th>
                                            <th>9</th>
                                            <th>10</th>
                                            <th>11</th>
                                            <th>12</th>
                                            <th>13</th>
                                            <th>14</th>
                                            <th>15</th>
                                        </tr>
                                    @if (isset($details) && count($details))
                                        @foreach ($details as $index => $item)
                                            @php
                                                // Ensure all values are numeric to prevent errors
                                                $earned_wages_total = (float) ($item['earned_wages_total'] ?? 0);
                                                $no_of_payable_days = (float) ($item['no_of_payable_days'] ?? 1); // Avoid division by zero
                                                $total_ot_hours_worked = (float) ($item['total_ot_hours_worked'] ?? 0);

                                                // Calculate normal rate and overtime rate
                                                $normalrate = $earned_wages_total / ($no_of_payable_days * 8);
                                                $overtimerate = ($earned_wages_total * 2) / ($no_of_payable_days * 8);

                                                // Calculate earnings
                                                $normalearnings = $normalrate * 8;
                                                $overtimeearnings = $overtimerate * $total_ot_hours_worked;
                                                $totalearnings = $overtimeearnings;
                                            @endphp

                                            <tr style="text-align: center;">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item['employee_id'] }}</td>
                                                <td>{{ $item['fullname'] }}</td>
                                                <td>{{ $item['father_name'] }}</td>
                                                <td>{{ $item['gender'] }}</td>
                                                <td>{{ $item['designation_name'] }} & {{ $item['department_name'] }}</td>
                                                <td>
                                                    @if(!empty($item['ot_dates']))
                                                        @foreach($item['ot_dates'] as $date)
                                                            {{ \Carbon\Carbon::parse($date)->format('d, M Y') }}<br>
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td>{{ $total_ot_hours_worked }}</td>
                                                <td>{{ $total_ot_hours_worked }}</td>
                                                <td>8</td>
                                                <td>{{ number_format($normalrate, 2) }}</td>
                                                <td>{{ number_format($overtimerate, 2) }}</td>
                                                <td>{{ number_format($normalearnings, 2) }}</td>
                                                <td>{{ number_format($overtimeearnings, 2) }}</td>
                                                <td>{{ number_format($totalearnings, 2) }}</td>
                                                <td>{{ $item['date_of_payment'] }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div> <!-- Table Responsive -->
                    </div> <!-- Card Body -->
                </div> <!-- Card -->
            </div> <!-- Column -->
        </div> <!-- Row -->
    </div> <!-- Container -->
</div> <!-- Wrapper -->

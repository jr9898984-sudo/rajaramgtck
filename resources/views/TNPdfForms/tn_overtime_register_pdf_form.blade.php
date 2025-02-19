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
                                                @if (isset($details) && count($details) && isset($details[0]['monthly_start_date']))
                                                    @php
                                                        $monthlyStartDate = $details[0]['monthly_start_date'] ?? 'No registered available';
                                                        try {
                                                            // Attempt to parse the date and format it
                                                            $formattedDate = \Carbon\Carbon::parse($monthlyStartDate)->format('M Y');
                                                        } catch (\Exception $e) {
                                                            // If parsing fails, use a fallback value
                                                            $formattedDate = 'Invalid Date';
                                                        }
                                                    @endphp
                                                    {{ $formattedDate }}
                                                @else
                                                    NILs
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Display employee columns once -->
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
                                        <tr style="text-align: center;">
                                            <th>1</th>
                                            <th>1A</th>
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $employeeWithPOT = null; // Variable to store employee with P/OT data
                                            $counter = 1; // Counter for employee number
                                        @endphp

                                        @if (isset($details) && count($details))
                                            @foreach ($details as $index => $item)
                                                @php
                                                    // Check if the employee has P/OT data
                                                    if (!empty($item['ot_dates'])) {
                                                        $employeeWithPOT = $item; // Store the employee with P/OT
                                                    }
                                                @endphp
                                            @endforeach
                                        @endif

                                        @if ($employeeWithPOT)
                                            @php
                                                // Process the employee with P/OT data
                                                $earned_wages_total = (float) ($employeeWithPOT['earned_wages_total'] ?? 0);
                                                $no_of_payable_days = (float) ($employeeWithPOT['no_of_payable_days'] ?? 1); // Default to 1 if zero to avoid division by zero
                                                $total_ot_hours_worked = (float) ($employeeWithPOT['total_ot_hours_worked'] ?? 0);

                                                    // If no payable days, set normal rate, overtime rate, and earnings to NIL to avoid division by zero
                                                    if ($no_of_payable_days <= 0) {
                                                        $normalrate = $overtimerate = $normalearnings = $overtimeearnings = $totalearnings = 'NIL';
                                                    } else {
                                                        // Calculate normal rate and overtime rate
                                                        $normalrate = $earned_wages_total / ($no_of_payable_days * 8);
                                                        $overtimerate = ($earned_wages_total * 2) / ($no_of_payable_days * 8);

                                                    // Calculate earnings
                                                    $normalearnings = $normalrate * 8;
                                                    $overtimeearnings = $overtimerate * $total_ot_hours_worked;
                                                    $totalearnings = $overtimeearnings;
                                                } else {
                                                    // If no payable days, set all OT-related values to NIL
                                                    $normalrate = $overtimerate = $normalearnings = $overtimeearnings = $totalearnings = 'NIL';
                                                }

                                                // Set employee data from actual OT data
                                                $employeeData = [
                                                    'employee_id' => $employeeWithPOT['employee_id'] ?? 'NIL',
                                                    'fullname' => $employeeWithPOT['fullname'] ?? 'NIL',
                                                    'father_name' => $employeeWithPOT['father_name'] ?? 'NIL',
                                                    'gender' => $employeeWithPOT['gender'] ?? 'NIL',
                                                    'designation_name' => $employeeWithPOT['designation_name'] ?? 'NIL',
                                                    'department_name' => $employeeWithPOT['department_name'] ?? 'NIL',
                                                    'ot_dates' => implode(", ", $employeeWithPOT['ot_dates']) ?? 'NIL',
                                                    'total_ot_hours_worked' => $total_ot_hours_worked ?: 'NIL',
                                                    'normalrate' => number_format($normalrate, 2) ?? 'NIL',
                                                    'overtimerate' => number_format($overtimerate, 2) ?? 'NIL',
                                                    'normalearnings' => number_format($normalearnings, 2) ?? 'NIL',
                                                    'overtimeearnings' => number_format($overtimeearnings, 2) ?? 'NIL',
                                                    'totalearnings' => number_format($totalearnings, 2) ?? 'NIL',
                                                    'date_of_payment' => $employeeWithPOT['date_of_payment'] ?? 'NIL',
                                                ];
                                            @endphp

                                            <tr style="text-align: center;">
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $employeeData['employee_id'] }}</td>
                                                <td>{{ $employeeData['fullname'] }}</td>
                                                <td>{{ $employeeData['father_name'] }}</td>
                                                <td>{{ $employeeData['gender'] }}</td>
                                                <td>{{ $employeeData['designation_name'] }} & {{ $employeeData['department_name'] }}</td>
                                                <td>{{ $employeeData['ot_dates'] }}</td>
                                                <td>{{ $employeeData['total_ot_hours_worked'] }}</td>
                                                <td>{{ $employeeData['total_ot_hours_worked'] }}</td>
                                                <td>8</td>
                                                <td>{{ $employeeData['normalrate'] }}</td>
                                                <td>{{ $employeeData['overtimerate'] }}</td>
                                                <td>{{ $employeeData['normalearnings'] }}</td>
                                                <td>{{ $employeeData['overtimeearnings'] }}</td>
                                                <td>{{ $employeeData['totalearnings'] }}</td>
                                                <td>{{ $employeeData['date_of_payment'] }}</td>
                                            </tr>
                                        @else
                                            <!-- If no employee with OT data, show a NIL row -->
                                            <tr style="text-align: center;">
                                                <td colspan="16" style="font-weight: bold;">NIL</td>
                                            </tr>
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
</div>  <!-- Page Wrapper -->

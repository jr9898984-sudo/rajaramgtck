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
                                                {{ isset($details[0]) ? ($details[0]['company_name'] ?? 'No company name available') : 'No company name available' }},
                                                <br>
                                                {{ isset($details[0]) ? ($details[0]['branch_address'] ?? 'No branch name available') : 'No branch name available' }} - 
                                                {{ isset($details[0]) ? ($details[0]['location_code'] ?? 'No location code available') : 'No location code available' }},
                                                {{ isset($details[0]) ? ($details[0]['state_name'] ?? 'No state available') : 'No state available' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th colspan="6" style="text-align: left;">Monthly ending</th>
                                            <td colspan="10" style="text-align: left;">
                                                @if (isset($details[0]['monthly_start_date']))
                                                    @php
                                                        try {
                                                            $formattedDate = \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('M Y');
                                                        } catch (\Exception $e) {
                                                            $formattedDate = 'Invalid Date';
                                                        }
                                                    @endphp
                                                    {{ $formattedDate }}
                                                @else
                                                    NIL
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Table Headers -->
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
                                            <th>15</th>

                                        </tr>
                                    </thead>

                                    <tbody>
                                        @php
                                            $hasOTData = false;
                                            if (isset($details) && count($details)) {
                                                foreach ($details as $item) {
                                                    if (!empty($item['ot_dates'])) {
                                                        $hasOTData = true;
                                                        break;
                                                    }
                                                }
                                            }
                                        @endphp

                                        @if ($hasOTData)
                                            @foreach ($details as $index => $item)
                                                @if (!empty($item['ot_dates']))
                                                    @php
                                                        $earned_wages_total = (float) ($item['earned_wages_total'] ?? 0);
                                                        $no_of_payable_days = (float) ($item['no_of_payable_days'] ?? 0);
                                                        $total_ot_hours_worked = (float) ($item['total_ot_hours_worked'] ?? 0);

                                                        if ($no_of_payable_days <= 0) {
                                                            $normalrate = $overtimerate = $normalearnings = $overtimeearnings = $totalearnings = 'NIL';
                                                        } else {
                                                            $normalrate = $earned_wages_total / ($no_of_payable_days * 8);
                                                            $overtimerate = ($earned_wages_total * 2) / ($no_of_payable_days * 8);
                                                            $normalearnings = $normalrate * 8;
                                                            $overtimeearnings = $overtimerate * $total_ot_hours_worked;
                                                            $totalearnings = $overtimeearnings;
                                                        }
                                                    @endphp

                                                    <tr style="text-align: center;">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $item['employee_id'] }}</td>
                                                        <td>{{ $item['fullname'] }}</td>
                                                        <td>{{ $item['father_name'] }}</td>
                                                        <td>{{ $item['gender'] }}</td>
                                                        <td>{{ $item['designation_name'] }} & {{ $item['department_name'] }}</td>
                                                        <td>
                                                            @foreach ($item['ot_dates'] as $date)
                                                                {{ \Carbon\Carbon::parse($date)->format('d, M Y') }}<br>
                                                            @endforeach
                                                        </td>
                                                        <td>{{ $total_ot_hours_worked ?: 'NIL' }}</td>
                                                        <td>{{ $total_ot_hours_worked ?: 'NIL' }}</td>
                                                        <td>8</td>
                                                        <td>{{ ($normalrate == 'NIL') ? 'NIL' : number_format($normalrate, 2) }}</td>
                                                        <td>{{ ($overtimerate == 'NIL') ? 'NIL' : number_format($overtimerate, 2) }}</td>
                                                        <td>{{ ($normalearnings == 'NIL') ? 'NIL' : number_format($normalearnings, 2) }}</td>
                                                        <td>{{ ($overtimeearnings == 'NIL') ? 'NIL' : number_format($overtimeearnings, 2) }}</td>
                                                        <td>{{ ($totalearnings == 'NIL') ? 'NIL' : number_format($totalearnings, 2) }}</td>
                                                        <td>{{ $item['date_of_payment'] ?? 'NIL' }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                                @else
                                                    <!-- Show NIL row if no employees have OT -->
                                                    <tr style="text-align: center;">
                                                        <td>1</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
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

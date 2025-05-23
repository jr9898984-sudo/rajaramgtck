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
                                        @php
                                                $columns = [1, '1A'];
                                                for ($i = 2; $i <= 15; $i++) {
                                                    $columns[] = $i;
                                                }
                                            @endphp

                                            <tr style="text-align: center;">
                                                @foreach ($columns as $col)
                                                    <th>{{ $col }}</th>
                                                @endforeach
                                            </tr>


                                    </thead>
                                    <tbody>
                                        @php $hasData = false; @endphp

                                        @foreach ($details as $index => $item)
                                            @if (isset($item['ot_dates']) && !empty($item['ot_dates']))
                                                @php
                                                    $hasData = true;

                                                    $earned_wages_total = isset($item['earned_wages_total']) ? (float) $item['earned_wages_total'] : 0;
                                                    $no_of_payable_days = isset($item['payable_days']) ? (float) $item['payable_days'] : 0;
                                                    $total_ot_hours_worked = isset($item['ot_hours']) ? (float) $item['ot_hours'] : 0;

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
                                                    <td>{{ isset($item['employee_id']) ? $item['employee_id'] : 'NIL' }}</td>
                                                    <td style="text-align: center;">{{ isset($item['employee_name']) ? $item['employee_name'] : 'NIL' }}</td>
                                                    <td style="text-align: center;">{{ isset($item['father_name']) ? $item['father_name'] : 'NIL' }}</td>
                                                    <td style="text-align: center;">{{ isset($item['gender']) ? $item['gender'] : 'NIL' }}</td>
                                                    <td style="text-align: center;">
                                                        {{ isset($item['designation']) ? $item['designation'] : 'NIL' }} & {{ isset($item['department']) ? $item['department'] : 'NIL' }}
                                                    </td>

                                                    <td>
                                                        @foreach ($item['ot_dates'] as $date)
                                                            {{ \Carbon\Carbon::parse($date)->format('d, M Y') }}<br>
                                                        @endforeach
                                                    </td>
                                                    <td>{{ $total_ot_hours_worked ?: 'NIL' }}</td>
                                                    <td>{{ $total_ot_hours_worked ?: 'NIL' }}</td>
                                                    <td>8</td>
                                                    <td>{{ is_numeric($normalrate) ? number_format($normalrate, 2) : 'NIL' }}</td>
                                                    <td>{{ is_numeric($overtimerate) ? number_format($overtimerate, 2) : 'NIL' }}</td>
                                                    <td>{{ is_numeric($normalearnings) ? number_format($normalearnings, 2) : 'NIL' }}</td>
                                                    <td>{{ is_numeric($overtimeearnings) ? number_format($overtimeearnings, 2) : 'NIL' }}</td>
                                                    <td>{{ is_numeric($totalearnings) ? number_format($totalearnings, 2) : 'NIL' }}</td>
                                                    <td>-</td> <!-- date_of_payment not returned -->
                                                </tr>
                                            @endif
                                        @endforeach

                                        @if (!$hasData)
                                            <tr style="text-align: center;">
                                                <td>1</td>
                                                <td>NIL</td>
                                                <td style="text-align: center;">NIL</td>
                                                <td style="text-align: center;">NIL</td>
                                                <td style="text-align: center;">NIL</td>
                                                <td style="text-align: center;">NIL & NIL</td>
                                                <td>NIL</td>
                                                <td>NIL</td>
                                                <td>NIL</td>
                                                <td>8</td>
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

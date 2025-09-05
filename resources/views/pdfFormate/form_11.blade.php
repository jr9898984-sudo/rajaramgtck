<style>
    .page-break {
        page-break-after: always;
    }
</style>
@php
    $i = 0;
@endphp
@foreach ($details as $key => $detaill)
    <div class="wrapper">
        <div class="content-page">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Wage Register Table -->
                                <div class="table-responsive">
                                    <table border="1" style="border-collapse: collapse; width: 100%; font-size: 12px;">
                                        <thead>
                                            <tr>
                                                <th colspan="16"
                                                    style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                    FORM H <br>&nbsp; (See Rule 9) <br>
                                                    <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                                        The Karnataka Shops and Commercial Establishments Rules, 1963 <br>
                                                        Leave with wage Book
                                                    </span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">Name and address of the Establishment</td>
                                                <th colspan="12" style="text-align: left;">
                                                    @if (isset($details) && count($details) > 0)
                                                        {{ isset($details[$key]['branch_name']) ? $details[$key]['branch_name'] : 'Nill' }},
                                                        <br>
                                                        {{ isset($details[$key]['branch_address']) ? $details[$key]['branch_address'] : 'Nill' }}
                                                        -
                                                        {{ isset($details[$key]['location_code']) ? $details[$key]['location_code'] : 'Nill' }},
                                                        {{ isset($details[$key]['state_name']) ? $details[$key]['state_name'] : 'Nill' }}
                                                    @endif

                                                </th>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">1. Sl. No. in the register of adult /
                                                    young person</td>
                                                <td colspan="4" class="text-left"> @if (isset($details) && count($details))
                                                    {{ isset($details[$key]['employee_id']) ? $details[$key]['employee_id'] : 'Nill' }}
                                                    <br>
                                                @endif
                                                </td>
                                                <td colspan="3" class="text-left">3. Name of the person</td>
                                                <td colspan="5" class="text-left"> @if (isset($details[$key]['fullname']))
                                                    {{ isset($details[$key]['fullname']) ? $details[$key]['fullname'] : 'Nill' }}
                                                @else
                                                        Nill
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">2. Date of entry into service</td>
                                                <td colspan="4" class="text-left">
                                                    @if (isset($details[0]['group_date_of_joining']))
                                                        {{ isset($details[$key]['group_date_of_joining']) ? \Carbon\Carbon::parse($details[$key]['group_date_of_joining'])->format('d M Y') : 'Nill' }}
                                                    @else
                                                        Nill
                                                    @endif

                                                </td>
                                                <td colspan="3" class="text-left">4. Father's / Husband's name</td>
                                                <td colspan="5" class="text-left">@if (isset($details[$key]['father_name']))
                                                    {{ isset($details[$key]['father_name']) ? $details[$key]['father_name'] : 'Nill' }}
                                                @else
                                                        Nill
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="13" style="text-align: center;">PART-I Earned Leave</td>
                                                <td colspan="3" style="text-align: center;">PART-II Sick / Accident Leave
                                                    (with pay)</td>
                                            </tr>


                                        </thead>
                                        <tbody>
                                            <tr style="text-align: center;">
                                                <td rowspan="2">S.No</td>
                                                <td colspan="3">No. of days worked for the year</td>
                                                <td rowspan="2">Leave earned</td>
                                                <td rowspan="2">Leave at credit (including balance, if any, on return from
                                                    leave on last occasion)</td>
                                                <td rowspan="2">Date of leave availed</td>
                                                <td rowspan="2">No. of days</td>
                                                <td rowspan="2">Earned Leave</td>
                                                <td rowspan="2">Balance on return from leave</td>
                                                <td rowspan="2">Date on which wages for leave paid and amount paid</td>
                                                <td rowspan="2">Year</td>
                                                <td rowspan="2">of Credit</td>
                                                <td rowspan="2">Date of leave availed</td>
                                                <td rowspan="2">Balance at the end of the year</td>
                                                <td rowspan="2">Remarks</td>
                                            </tr>
                                            <tr style="text-align: center;">
                                                <td>From</td>
                                                <td>To</td>
                                                <td>Total days worked</td>
                                            </tr>

                                            <tr style="text-align: center;">
                                                @for ($i = 1; $i <= 16; $i++)
                                                    <td>[{{ $i }}]</td>
                                                @endfor
                                            </tr>

                                          @php
                                                // Initialize cumulative totals for all months
                                                $totalWorkedDaysSum = 0;
                                                $totalPLDaysSum = 0;
                                                $totalLeaveEarnedSum = 0;
                                                $leaveBalancedSum = 0;

                                                // Previous month's balanced leaves carry-forward
                                                $previousBalancedLeaves = 0;

                                                // SL/CL (Sick Leave/Casual Leave) carry-forward balance
                                                $remainingSLCL = 0;

                                                $groupCount = isset($detaill['attendance_records']) ? count($detaill['attendance_records']) + 1 : 0;
                                            @endphp
                                            @if(isset($attendanceRecords) && count($attendanceRecords) > 0)

                                            @foreach ($detaill['attendance_records'] as $index => $detail)
                                                @php
                                                    // Decode employee daily attendance JSON if exists
                                                    $empDetails = isset($detail['emp_details']) ? json_decode($detail['emp_details'], true) : [];

                                                    // Reset monthly counters
                                                    $totalDaysWorked = 0;
                                                    $totalPLDays = 0; // Privilege leave days taken
                                                    $totalLeaveDays = 0; // SL/CL leave days taken
                                                    $plDays = [];
                                                    $leaveDays = [];

                                                    // Parse important dates safely
                                                    $startDate = isset($detail['monthly_start_date']) ? new DateTime($detail['monthly_start_date']) : null;
                                                    $endDate = isset($detail['monthly_end_date']) ? new DateTime($detail['monthly_end_date']) : null;
                                                    $joiningDate = isset($detaill['group_date_of_joining']) ? new DateTime($detaill['group_date_of_joining']) : null;

                                                    // Only proceed if both start and end dates are valid
                                                    if ($startDate && $endDate) {

                                                        // Generate daily date range from start to end date (inclusive)
                                                        $interval = new DateInterval('P1D');
                                                        $dateRange = new DatePeriod($startDate, $interval, (clone $endDate)->modify('+1 day'));

                                                        // Calculate months worked for leave entitlement logic
                                                        $joiningYear = $joiningDate ? (int) $joiningDate->format('Y') : null;
                                                        $startYear = (int) $startDate->format('Y');
                                                        $endYear = (int) $endDate->format('Y');

                                                        if ($joiningYear && $joiningYear == $endYear) {
                                                            // Months from joining date to end date in same year
                                                            $monthsWorked = max(0, $joiningDate->diff($endDate)->m + 1);
                                                        } else {
                                                            // Months between start and end date if crossing years
                                                            $monthsWorked = ($endDate->format('m') == '01') ? 1 : max(0, $startDate->diff($endDate)->m);
                                                        }

                                                        // Leave entitlement based on months worked
                                                        $leaveEntitlement = $monthsWorked;

                                                        // Loop through each day to analyze attendance status
                                                        foreach ($dateRange as $date) {
                                                            $formattedDate = $date->format('d-m-Y');
                                                            if (isset($empDetails[$formattedDate])) {
                                                                $status = trim($empDetails[$formattedDate]);

                                                                // Define non-payable and half-day status codes
                                                                $nonPayable = ['A', 'L', '0', 'E']; // Absent, Leave, etc.
                                                                $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];

                                                                // Count worked days, half day = 0.5, full day = 1
                                                                if (!in_array($status, $nonPayable)) {
                                                                    $totalDaysWorked += in_array($status, $halfDayStatuses) ? 0.5 : 1;
                                                                }

                                                                // Track Privilege Leave days and others (SL/CL)
                                                                if ($status === 'PL') {
                                                                    $totalPLDays++;
                                                                    $plDays[] = $date->format('d');
                                                                } elseif ($status === 'CL' || $status === 'SL') {
                                                                    $totalLeaveDays++;
                                                                    $leaveDays[] = $date->format('d');
                                                                }
                                                            }
                                                        }
                                                    }

                                                    // Company-specific leave logic based on prefix
                                                    $companyPrefix = isset($detaill['prefix']) ? substr($detaill['prefix'], 0, 4) : '';

                                                    if ($companyPrefix === 'CIPL') {
                                                        $leaveEarned = 0;
                                                        // January always gives 18 days, else carry previous balance
                                                        $leaveAtCredit = ($startDate && $startDate->format('m') == '01') ? 18 : $previousBalancedLeaves;
                                                    } else {
                                                        // Normal leave earned: 1.5 if worked >= 20 days, else 1 or 0
                                                        $leaveEarned = ($totalDaysWorked >= 20) ? 1.5 : (($totalDaysWorked > 0) ? 1 : 0);
                                                        $leaveAtCredit = $previousBalancedLeaves;
                                                    }

                                                    // Calculate balanced leaves: earned + carried forward - leaves taken
                                                    $balancedLeaves = $leaveEarned + $leaveAtCredit - $totalPLDays;

                                                    // Calculate cumulative earned leaves so far
                                                    $cumulativeEarnedLeave = ($index > 0 ? $detaill['attendance_records'][$index - 1]['cumulative_leave'] : 0) + $leaveEarned;

                                                    // Update cumulative totals for all months
                                                    $totalWorkedDaysSum += $totalDaysWorked;
                                                    $totalPLDaysSum += $totalPLDays;
                                                    $totalLeaveEarnedSum += $leaveEarned;
                                                    $leaveBalancedSum += $balancedLeaves;

                                                    // Save balanced leaves for next iteration carry-forward
                                                    $previousBalancedLeaves = $balancedLeaves;

                                                    // Store cumulative leave for current month in original array (optional)
                                                    $detaill['attendance_records'][$index]['cumulative_leave'] = $cumulativeEarnedLeave;

                                                    // SL/CL leave accumulation logic (simplified)
                                                    $remainingSLCL += 1;           // 1 leave credited per month
                                                    $remainingSLCL -= $totalLeaveDays; // Deduct SL/CL used this month
                                                    $remainingSLCL = max(0, $remainingSLCL); // Avoid negative balance

                                                    // Reset SL/CL balance at January start (optional business rule)
                                                    if ($startDate && $startDate->format('m') == '01') {
                                                        $remainingSLCL = 1 - $totalLeaveDays;
                                                    }

                                                    // Calculate remaining leaves for display or other logic
                                                    $remainingLeaves = $leaveEntitlement - $totalLeaveDays;
                                                @endphp

                               


                                                <tr style="text-align: center;">
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        @if(isset($detail['monthly_start_date']))
                                                            {{ isset($detail['monthly_start_date']) ? \Carbon\Carbon::parse($detail['monthly_start_date'])->format('d-m-Y') : 'Nill' }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(isset($detail['monthly_end_date']))
                                                            {{ isset($detail['monthly_end_date']) ? \Carbon\Carbon::parse($detail['monthly_end_date'])->format('d-m-Y') : 'Nill' }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>{{ number_format($totalDaysWorked, 1) }}</td>
                                                    <td>{{ number_format($leaveEarned, 1) }}</td>
                                                    <td>{{ number_format(min(45, $leaveAtCredit), 1) }}</td>
                                                    <td>{{ !empty($plDays) ? implode(', ', $plDays) : '-' }}</td>
                                                    <td>{{ $totalPLDays }}</td>
                                                    <td>{{ number_format($leaveEarned, 1) }}</td>
                                                    <td>{{ number_format($balancedLeaves, 1) }}</td>

                                                    @if($index % 12 == 0)
                                                        <td rowspan="{{ $groupCount }}">Leave wages paid along with salary</td>
                                                        <td rowspan="{{ $groupCount }}">
                                                            @if(isset($detail['monthly_start_date']))
                                                                {{ \Carbon\Carbon::parse($detail['monthly_start_date'])->format('Y') }}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td rowspan="{{ $groupCount }}">12</td>
                                                    @endif

                                                    <td>{{ implode(', ', $leaveDays) }}</td>
                                                    <td>{{ number_format($remainingSLCL, 1) }}</td>
                                                    <td></td>
                                                </tr>
                                            @endforeach



                                            <!-- Add a final row for the totals -->
                                            <tr style="text-align: center;">
                                                <td colspan="4">Total</td>
                                                <td>{{ max(0, $totalLeaveEarnedSum) }}</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>{{ max(0, $totalPLDaysSum) }}</td>
                                                <!-- For merged columns like PL Days -->
                                                <td>{{ max(0, $totalLeaveEarnedSum) }}</td> <!-- Leave Earned Again -->
                                                <td>{{ max(0, $balancedLeaves) }}</td>
                                                <td>-</td>
                                                <td>{{ max(0, $remainingSLCL) }}</td>
                                                <td>-</td>
                                            </tr>
                                              @else
                                                <!-- NIL Row when no records exist -->
                                                <tr style="text-align: center;">
                                                    @for($i = 0; $i < 16; $i++)
                                                        <td>NIL</td>
                                                    @endfor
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
        </div> <!-- Content Page -->
    </div>
    <div class="page-break"></div>
@endforeach
<!-- Wrapper -->

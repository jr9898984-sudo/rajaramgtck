<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                        <thead>
                                            <tr>
                                            <th colspan="16" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                    <div style="display: inline-block;">
                                                        FORM F &nbsp; <br>[See Rule 8] <br>
                                                        The Karnataka Shops and Commercial Establishments Rules, 1963 <br>
                                                        Register of leave with wages
                                                        
                                                    
                                                    </div>
                                                </th>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">Name and address of the Establishment</td>
                                                <th colspan="12" class="text-left">
                                                @if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif
                                                </th>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">1. Sl. No. in the register of adult / young person</td>
                                                <td colspan="4" class="text-left"> @if (isset($details) && count($details))
                                                    {{ $details[0]['employee_id'] }}<br>
                                                @endif</td>
                                                <td colspan="3" class="text-left">3. Name of the person</td>
                                                <td colspan="5" class="text-left"> @if (isset($details) && count($details))
                                                    {{ $details[0]['fullname'] }}<br>
                                                @endif</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">2. Date of entry into service</td>
                                                <td colspan="4" class="text-left"> @if (isset($details) && count($details))
                                                        {{ \Carbon\Carbon::parse($details[0]['group_date_of_joining'])->format('d M Y') }}<br>
                                                    @endif
                                                    </td>
                                                <td colspan="3" class="text-left">4. Father's / Husband's name</td>
                                                <td colspan="5" class="text-left">@if (isset($details) && count($details))
                                                    {{ $details[0]['father_name'] }}<br>
                                                @endif</td>
                                            </tr>
                                            <tr>
                                                <td colspan="13" class="center-align">PART-I Earned Leave</td>
                                                <td colspan="3" class="center-align">PART-II Sick / Accident Leave (with pay)</td>
                                            </tr>

                                           
                                        </thead>
                                        <tbody>
                                        
                                                
                                           <tr>
                                                <td rowspan="2">S.No</td>
                                                <td colspan="3">No. of days worked for the year</td>
                                                <td rowspan="2">Leave earned</td>
                                                <td rowspan="2">Leave at credit (including balance, if any, on return from leave on last occasion)</td>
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

                                            <tr>
                                                <td>From</td>
                                                <td>To</td>
                                                <td>Total days worked</td>
                                            </tr>

                                            <tr>
                                                <td>[1]</td>
                                                <td>[2]</td>
                                                <td>[3]</td>
                                                <td>[4]</td>
                                                <td>[5]</td>
                                                <td>[6]</td>
                                                <td>[7]</td>
                                                <td>[8]</td>
                                                <td>[9]</td>
                                                <td>[10]</td>
                                                <td>[11]</td>
                                                <td>[12]</td>
                                                <td>[13]</td>
                                                <td>[14]</td>
                                                <td>[15]</td>
                                                <td>[16]</td>
                                            </tr>
                                            @php
                                                // Initialize cumulative totals for summation
                                                $totalWorkedDaysSum = 0;
                                                $totalPLDaysSum = 0;
                                                $totalLeaveEarnedSum = 0;
                                                $leaveBalancedSum = 0;

                                                // Initialize previous month's balanced leaves to 0
                                                $previousBalancedLeaves = 0;
                                                $groupCount = count($details) + 1; // Assuming 3 rows per group
                                            @endphp

                                            @foreach ($details as $index => $detail)
                                                @php
                                                    // Decode employee details from JSON
                                                    $empDetails = json_decode($detail['emp_details'], true);
                                                    
                                                    // Initialize counters
                                                    $totalDaysWorked = 0;
                                                    $totalPLDays = 0;
                                                    $totalLeaveDays = 0;
                                                    $plDays = [];
                                                    $leaveDays = [];
                                                    
                                                    // Define start and end dates
                                                    $startDate = new DateTime($detail['monthly_start_date']);
                                                    $endDate = new DateTime($detail['monthly_end_date']);
                                                    $joiningDate = new DateTime($detail['group_date_of_joining']);
                                                    
                                                    // Get total days in the month
                                                    $interval = new DateInterval('P1D');
                                                    $dateRange = new DatePeriod($startDate, $interval, $endDate->modify('+1 day')); // Include the last date

                                                    // Calculate months worked since joining
                                                    // Extract years
                                                        $joiningYear = (int) $joiningDate->format('Y');
                                                        $startYear = (int) $startDate->format('Y');
                                                        $endYear = (int) $endDate->format('Y');

                                                        // If the joining year and the current year are the same, count months normally
                                                        if ($joiningYear == $endYear) {
                                                            $monthsWorked = max(0, $joiningDate->diff($endDate)->m + 1);
                                                        } else {
                                                            // If transitioning to a new year (January), reset leave entitlement
                                                            if ($endDate->format('m') == '01') {
                                                                $monthsWorked = 1; // Start fresh for the new year
                                                            } else {
                                                                // For months within the same new year, count from Jan
                                                                $monthsWorked = max(0, $startDate->diff($endDate)->m + 1);
                                                            }
                                                        }

                                                        $leaveEntitlement = $monthsWorked;


                                                    // Loop through all dates in the range to ensure complete processing
                                                    foreach ($dateRange as $date) {
                                                        $formattedDate = $date->format('d-m-Y');
                                                        if (isset($empDetails[$formattedDate])) {
                                                            $status = $empDetails[$formattedDate];
                                                            $nonPayable = ['A', 'L', '0', 'E'];
                                                            $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];

                                                            $cleanStatus = trim($status);

                                                            // Count total days worked
                                                            if (!in_array($cleanStatus, $nonPayable)) {
                                                                if (in_array($cleanStatus, $halfDayStatuses)) {
                                                                    $totalDaysWorked += 0.5;
                                                                } else {
                                                                    $totalDaysWorked += 1;
                                                                }
                                                            }

                                                            // Count leave types
                                                            if ($cleanStatus === 'PL') {
                                                                $totalPLDays++;
                                                                $plDays[] = $date->format('d');
                                                            } elseif ($cleanStatus === 'CL' || $cleanStatus === 'SL') {
                                                                $totalLeaveDays++;
                                                                $leaveDays[] = $date->format('d');
                                                            }

                                                        }
                                                    }

                                                    // Calculate leave earned
                                                    $leaveEarned = ($totalDaysWorked >= 20) ? 1.5 : (($totalDaysWorked <= 20) ? 1 : 0);
                                                    $cumulativeEarnedLeave = ($index > 0 ? $details[$index - 1]['cumulative_leave'] : 0) + $leaveEarned;

                                                    // Leave at credit for the current month
                                                    $leaveAtCredit = $previousBalancedLeaves;

                                                    // Calculate balanced leaves
                                                    $balancedLeaves = $leaveEarned + $leaveAtCredit - $totalPLDays;

                                                    // Update cumulative totals
                                                    $totalWorkedDaysSum += $totalDaysWorked;
                                                    $totalPLDaysSum += $totalPLDays;
                                                    $totalLeaveEarnedSum += $leaveEarned;
                                                    $leaveBalancedSum += $balancedLeaves;

                                                    // Store balanced leaves for the next month
                                                    $previousBalancedLeaves = $balancedLeaves;

                                                    // Update cumulative leave for the current month
                                                    $details[$index]['cumulative_leave'] = $cumulativeEarnedLeave;

                                                    // Calculate remaining leaves
                                                    $remainingLeaves = $leaveEntitlement - $totalLeaveDays;
                                                @endphp

                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($detail['monthly_start_date'])->format('d-m-Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($detail['monthly_end_date'])->format('d-m-Y') }}</td>
                                                    <td>{{ max(0, $totalDaysWorked) }}</td>
                                                    <td>{{ max(0, $leaveEarned) }}</td>
                                                    <td>{{ min(45, max(0, $leaveAtCredit)) }}</td>
                                                    <td>{{ implode(', ', $plDays) }}</td>
                                                    <td>{{ max(0, $totalPLDays) }}</td>
                                                    <td>{{ max(0, $leaveEarned) }}</td>
                                                    <td>{{ max(0, $balancedLeaves) }}</td>

                                                    <!-- Display these only on the first row of a group -->
                                                    @if($index % 12 == 0)
                                                        <td rowspan="{{ $groupCount }}">Leave wages paid along with salary</td>
                                                        <td rowspan="{{ $groupCount }}">{{ \Carbon\Carbon::parse($detail['monthly_start_date'])->format('Y') }}</td>
                                                        <td rowspan="{{ $groupCount }}">12</td>
                                                    @endif

                                                    <td>{{ implode(', ', $leaveDays) }}</td>
                                                    <td>{{ max(0, $remainingLeaves) }}</td>
                                                    <td>-</td>
                                                </tr>

                                            @endforeach

                                            

                                            <!-- Add a final row for the totals -->
                                            <tr>
                                                <td colspan="4">Total</td>
                                                <td>{{max(0, $totalLeaveEarnedSum) }}</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>{{ max(0, $totalPLDaysSum)}}</td> <!-- For merged columns like PL Days -->
                                                <td>{{ max(0, $totalLeaveEarnedSum )}}</td> <!-- Leave Earned Again -->
                                                <td>{{ max(0, $balancedLeaves) }}</td>
                                                <td>-</td>
                                                <td>{{ max(0, $remainingLeaves) }}</td>
                                                <td>-</td>
                                            </tr>


                                           
                                        </tbody>
                                    </table>


                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div> <!-- Column -->
            </div> <!-- Row -->
        </div> <!-- Container -->
    </div> <!-- Content Page -->
</div> <!-- Wrapper -->

<style>
  
    .center-align {
        text-align: center;
        vertical-align: middle;
    }

    .text-left {
        text-align: left;
    }
</style>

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
                                                $remainingLeavesSum = 0;

                                                // Initialize previous month's balanced leaves to 0
                                                $previousBalancedLeaves = 0;
                                                $groupCount = count($details)+1; // Count total rows, assuming 3 rows per group
                                            @endphp

                                            @foreach ($details as $index => $detail)
                                                @php
                                                    // Decode employee details from JSON
                                                    $empDetails = json_decode($detail['emp_details'], true);
                                                    
                                                    // Initialize counters
                                                    $totalDaysWorked = 0;
                                                    $totalPLDays = 0;
                                                    $totalLeaveDays = 0;
                                                    $leaveDays = [];
                                                    $plDays = [];
                                                    $availableLeaveDays = [];
                                                    
                                                    // Define start and end date for the month
                                                    $startDate = new DateTime($detail['monthly_start_date']);
                                                    $endDate = new DateTime($detail['monthly_end_date']);
                                                    $joiningDate = new DateTime($detail['group_date_of_joining']);
                                                    $totalDaysSinceJoining = $joiningDate->diff($endDate)->days;
                                                    $monthsWorked = max(0, $joiningDate->diff($endDate)->m + 1);
                                                    $leaveEntitlement = $monthsWorked;
                                                    $cumulativeEarnedLeave = $index > 0 ? $details[$index - 1]['cumulative_leave'] : 0;

                                                    foreach ($empDetails as $date => $status) {
                                                        $currentDate = DateTime::createFromFormat('d-M-y', $date);
                                                        if ($currentDate && $currentDate >= $startDate && $currentDate <= $endDate) {
                                                            if ($status === "P") $totalDaysWorked++;
                                                            elseif ($status === "PL") {
                                                                $totalPLDays++;
                                                                $plDays[] = $currentDate->format('d');
                                                            } elseif ($status === "CL" || $status === "SL") {
                                                                $totalLeaveDays++;
                                                                $leaveDays[] = $currentDate->format('d');
                                                            }
                                                        }
                                                    }

                                                    $leaveEarned = 0;
                                                    if ($totalDaysWorked > 30) {
                                                        $leaveEarned = 1.5; // 1.5 leave for more than 30 days worked
                                                    } elseif ($totalDaysWorked > 20) {
                                                        $leaveEarned = 1; // 1 leave for more than 20 days worked
                                                    } else {
                                                        $leaveEarned = 0; // No leave earned for 20 or fewer days worked
                                                    }

                                                    $cumulativeEarnedLeave += $leaveEarned;

                                                    // Set leaveAtCredit based on previous month's balanced leaves
                                                    $leaveAtCredit = $index == 0 ? $leaveEarned : $previousBalancedLeaves;

                                                    $tempDate = clone $joiningDate;
                                                    for ($i = 0; $i < $leaveEntitlement; $i++) {
                                                        if ($tempDate >= $startDate && $tempDate <= $endDate) {
                                                            $availableLeaveDays[] = $tempDate->format('M');
                                                        }
                                                        $tempDate->modify("+1 month");
                                                    }

                                                    // Calculate the balanced leaves for this month
                                                    $balancedLeaves = $leaveEarned + $leaveAtCredit - $totalPLDays;

                                                    // Calculate remaining leaves
                                                    $remainingLeaves = $leaveEntitlement - $totalLeaveDays;
                                                    
                                                    // Update cumulative leave for the current month
                                                    $details[$index]['cumulative_leave'] = $cumulativeEarnedLeave;

                                                    // Store the balanced leaves for the next month
                                                    $previousBalancedLeaves = $balancedLeaves;

                                                    // Update cumulative totals
                                                    $totalWorkedDaysSum += $totalDaysWorked;
                                                    $totalPLDaysSum += $totalPLDays;
                                                    $totalLeaveEarnedSum += $leaveEarned;
                                                    $leaveBalancedSum += $balancedLeaves;
                                                    $remainingLeavesSum += $remainingLeaves;
                                                @endphp

                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($detail['monthly_start_date'])->format('d-m-Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($detail['monthly_end_date'])->format('d-m-Y') }}</td>
                                                    <td>{{ $totalDaysWorked }}</td>
                                                    <td>{{ $leaveEarned }}</td>
                                                    <td>{{ $leaveAtCredit }}</td>
                                                    <td>{{ implode(', ', $plDays) }}</td>
                                                    <td>{{ $totalPLDays }}</td>
                                                    <td>{{ $leaveEarned }}</td>
                                                    <td>{{ $leaveEarned + $leaveAtCredit - $totalPLDays }}</td>

                                                    <!-- Display these only on the first row of a group -->
                                                    @if($index % 3 == 0)
                                                        <td rowspan="{{ $groupCount }}">Leave wages paid along with salary</td>
                                                        <td rowspan="{{ $groupCount }}">{{ \Carbon\Carbon::parse($detail['monthly_start_date'])->format('Y') }}</td>
                                                        <td rowspan="{{ $groupCount }}">12</td>
                                                    @endif

                                                    <td>{{ implode(', ', $leaveDays) }}</td>
                                                    <td>{{ $remainingLeaves }}</td>
                                                    <td>TF Bengaluru</td>
                                                </tr>
                                            @endforeach

                                            

                                            <!-- Add a final row for the totals -->
                                            <tr>
                                                <td colspan="4">Total</td>
                                                <td>{{ $totalLeaveEarnedSum }}</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>{{$totalPLDaysSum}}</td> <!-- For merged columns like PL Days -->
                                                <td>{{ $totalLeaveEarnedSum }}</td> <!-- Leave Earned Again -->
                                                <td>{{ $leaveBalancedSum }}</td>
                                                <td>-</td>
                                                <td>{{ $remainingLeavesSum }}</td>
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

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
                                            @foreach ($details as $index => $detail)
                                                                                        @php
                                                $empDetails = json_decode($detail['emp_details'], true);
                                                $totalDaysWorked = 0;
                                                $totalPLDays = 0; // Counter for PL (Paid Leave) days
                                                $totalLeaveDays = 0; // Combined counter for CL and SL
                                                $leaveDays = []; // Array to store days of the month when CL or SL were taken (combined)
                                                $plDays = []; // Array to store days of the month when PL was taken

                                                // Define the start and end date for the month
                                                $startDate = new DateTime($detail['monthly_start_date']);
                                                $endDate = new DateTime($detail['monthly_end_date']);

                                                // Define employee joining date (to consider for leave calculation)
                                                $joiningDate = new DateTime($detail['joining_date']);
                                                
                                                // Calculate the number of months worked since joining
                                                $monthsWorked = max(0, $joiningDate->diff($endDate)->m + 1); // Adding 1 to include the joining month

                                                // Define leave entitlements per month (1 CL or SL per month)
                                                $leaveEntitlement = $monthsWorked;

                                                // Iterate over the employee details to count leave and attendance
                                                foreach ($empDetails as $date => $status) {
                                                    $currentDate = DateTime::createFromFormat('d-M-y', $date);
                                                    
                                                    // Check if the current date is within the specified month range
                                                    if ($currentDate && $currentDate >= $startDate && $currentDate <= $endDate) {
                                                        // Check for 'Present' status and increment total worked days
                                                        if ($status === "P") {
                                                            $totalDaysWorked++;
                                                        }
                                                        // Check for Paid Leave (PL)
                                                        elseif ($status === "PL") {
                                                            $totalPLDays++;
                                                            $plDays[] = $currentDate->format('d'); // Store the day of PL
                                                        }
                                                        // Check for Casual Leave (CL) or Sick Leave (SL)
                                                        elseif ($status === "CL" || $status === "SL") {
                                                            $totalLeaveDays++; // Increment total leave days for CL and SL
                                                            $leaveDays[] = $currentDate->format('d'); // Store the day for CL or SL
                                                        }
                                                    }
                                                }
                                            @endphp


                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail['monthly_start_date'])->format('d-m-Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail['monthly_end_date'])->format('d-m-Y') }}</td>
                                            <td>{{ $totalDaysWorked }}</td>
                                            <td>{{ $totalPLDays }}</td> <td>48.0</td> <td>{{ implode(', ', $plDays) }}</td> <td>{{ $totalPLDays }}</td>  <td>1.0</td> <td>49.0</td> 
                                                <td rowspan="3">Leave
                                                wages
                                                paid
                                                along
                                                with
                                                salary</td> <td rowspan="3">{{ \Carbon\Carbon::parse($detail['monthly_start_date'])->format('Y') }}</td> <td rowspan="3">12</td> <td>{{ implode(', ', $leaveDays) }}</td><td>{{ $totalLeaveDays }}</td><td>TF Bengaluru</td>
                                                @endforeach
                                            
                                            </tr>
                                            <tr>
                                                <td>2</td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>  <td></td> <td></td>
                                            </tr>
                                            <tr>
                                                <th colspan="4">Total
                                                </th> <th >1.0</th><th >-</th><th >- </th><th > </th><th >1.0 </th><th >49.0 </th><th >- </th><th >11.0 </th><th >- </th>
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
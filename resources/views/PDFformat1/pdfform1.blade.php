<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                        <form action="{{ route('generate.report') }}" method="get">
                            <button type="submit" class="btn btn-primary float-right">Generate PDF</button>
                        </form>
                        <br>
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%;text-align: center; ">
                                        <thead>
                                            <tr>
                                            <th colspan="43" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                    <div style="display: inline-block;">
                                                        FORM T &nbsp; [See Rule 3] <br>
                                                        Combined Muster Roll-cum-Register of Wages <br>
                                                        [See Rule 24(9-B) of the Karnataka Shops and Commercial Establishments Rules, 1963]
                                                        <br>in lieu of
                                                        <br>part I</br>
                                                    </div>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="5">Name and address of the Establishment</th>
                                                <th colspan="10">
                                                @if (isset($attendanceDetails) && count($attendanceDetails))
                                                    {{ $attendanceDetails[0]['company_name'] }},
                                                    {{ $attendanceDetails[0]['branch_address'] }}

                                                @endif
                                                        
                                                </th>
                                                <th colspan="10">Name and address of the employer</th>
                                                <th colspan="18">@if (isset($attendanceDetails) && count($attendanceDetails))
                                                    {{ $attendanceDetails[0]['branch_address'] }}

                                                @endif</th>
                                                                
                                            </tr>
                                            <tr>
                                                <th colspan="5">Month and Year</th>
                                                <th colspan="38"> @if (isset($attendanceDetails) && count($attendanceDetails))
                                                {{ \Carbon\Carbon::parse($attendanceDetails[0]->monthly_start_date)->format('F-Y') }}
                                                @endif</th>
                                                
                                            </tr>
                                            <tr>
                                            <th >1</th>
                                            <th colspan="42">Forms I and II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958</th>
                                            
                                            </tr>
                                            <tr>
                                            <th >2</th>
                                            <th colspan="42">Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963</th>
                                            
                                            </tr>
                                            <tr>
                                            <th >3</th>
                                            <th colspan="42">Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974</th>
                                            
                                            </tr>
                                            <tr>
                                            <th >4</th>
                                            <th colspan="42">Form XIII of Rule 43; Forms XVII, XVIII, XIX, XX, XXI, XXII of Rule 46(2)(a), (c) and (d) of the Inter- State Migrant Workmen (Regulation of Employment and Conditions of Service) Karnataka Rules, 1981</th>
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                                
                                            <tr>
                                                    <th rowspan="3">S.No</th>
                                                    <th rowspan="3">E. Code</th>
                                                    <th rowspan="3">Name of the Employee</th>
                                                    <th rowspan="3">Father/Husband Name</th>
                                                    <th rowspan="3">Male/Female</th>
                                                    <th rowspan="3">Designation/Department</th>
                                                    <th rowspan="3">Date of Joining</th>
                                                    <th rowspan="3">ESI No.</th>
                                                    <th rowspan="3">PF No.</th>
                                                    <th rowspan="3">Wages Fixed Including VDA</th>
                                                    <th colspan="31">Attendance <br>(please mention the date of suspension  of emplpyees,if any)</th>
                                                    <th rowspan="3">No. of Payable Days</th>
                                                    <th rowspan="3">Total OT Hours Worked</th>
                                                </tr>


                                                <tr>
                                                @foreach($dates as $date)
                                                    <th>{{ \Carbon\Carbon::parse($date)->format('d') }}</th> <!-- Show the day for each date -->
                                                @endforeach
                                                    </tr>


                                                <tr>
                                                @foreach($dates as $date)
                                                    <th>{{ \Carbon\Carbon::parse($date)->format('D') }}</th> <!-- Show the short form of the weekday -->
                                                @endforeach

                                                </tr>
                                                
                                                <?php $i=1; ?>
                                                @php
                                                // Initialize an array for storing overall totals
                                                $overallTotals = [];
                                                $payableDaysTotal = 0; // To store the total of PAYABLE_DAYS
                                                $daysInMonthTotal = 0; // To store the total of DAYS_IN_MONTH
                                            @endphp

                                            @foreach($attendanceDetails as $details)
                                                @php
                                                    // Decode the attendance JSON data into an associative array
                                                    $attendance = json_decode($details->emp_details, true);

                                                    // Extract PAYABLE_DAYS and DAYS_IN_MONTH and calculate their sum for this employee
                                                    $payableDaysSum = isset($attendance['PAYABLE_DAYS']) ? array_sum($attendance['PAYABLE_DAYS']) : 0;
                                                    $daysInMonthSum = isset($attendance['DAYS_IN_MONTH']) ? array_sum($attendance['DAYS_IN_MONTH']) : 0;

                                                    // Add the employee's payable days and days in month to the totals
                                                    $payableDaysTotal += $payableDaysSum;
                                                    $daysInMonthTotal += $daysInMonthSum;
                                                @endphp

                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $details->employee_id }}</td>
                                                    <td>{{ $details->fullname }}</td>
                                                    <td>{{ $details->father_name }}</td>
                                                    <td>{{ $details->gender }}</td>
                                                    <td>{{ $details->designation_name }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($details->group_date_of_joining)->format('d M, Y') }}</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    
                                                    @if (is_array($attendance))
                                                        @foreach($attendance as $date => $statuses)
                                                            @if (!in_array($date, ['PAYABLE_DAYS', 'DAYS_IN_MONTH'])) <!-- Skip the non-attendance fields -->
                                                                <td>
                                                                    @if (is_array($statuses))
                                                                        {{ implode(', ', $statuses) }} <!-- Display attendance types as a comma-separated string -->
                                                                    @else
                                                                        {{ $statuses }} <!-- Display the single attendance type -->
                                                                    @endif
                                                                </td>
                                                                
                                                                @php
                                                                    // Count the 'P' for the date in the overall totals
                                                                    if (!isset($overallTotals[$date])) {
                                                                        $overallTotals[$date] = 0;
                                                                    }
                                                                    if (is_array($statuses)) {
                                                                        $overallTotals[$date] += count(array_filter($statuses, fn($status) => $status === 'P'));
                                                                    } elseif ($statuses === 'P') {
                                                                        $overallTotals[$date]++;
                                                                    }
                                                                @endphp
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                    <td>{{$payableDaysSum}}</td>
                                                    <td>{{$daysInMonthSum}}</td>
                                                </tr>
                                            @endforeach

                                            <!-- Display Totals Row -->
                                            <tr>
                                                <th colspan="10">Total</th>
                                                @foreach ($overallTotals as $date => $count)
                                                    <th>{{ $count }}</th>
                                                @endforeach
                                                <!-- Add the totals for PAYABLE_DAYS and DAYS_IN_MONTH in the last two columns -->
                                                <th>{{ $payableDaysTotal }}</th>
                                                <th>{{ $daysInMonthTotal }}</th>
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


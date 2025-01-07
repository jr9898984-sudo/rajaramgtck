<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                    <div class="card-body">
                        
                        <div style="text-align: right; margin-top: 10px;">
                            @if(!isset($is_pdf)) <!-- Hide button when generating PDF -->
                            <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">
                                    Generate PDF
                                </a>            
                            @endif
                        </div>
                        

                            <br>
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%;text-align: center;">
                                    <thead>
                                        <tr>
                                            <th colspan="43" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    FORM 'T' <br>
                                                    Combined Muster Roll-cum-Register of Wages <br>
                                                    [See Rule 24(9-B) of the Karnataka Shops and Commercial Establishments Rules, 1963]
                                                    <br>in lieu of
                                                    <br>[part I]</br>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr style="text-align: left;">
                                            <td colspan="5">Name and Address of the Establishment</td>
                                            <td colspan="10" style="font-weight: bold;">
                                                @if (isset($details) && count($details))
                                                {{ $details[0]['company_name'] ?? ($details[0][0]['company_name'] ?? 'No company name available') }},<br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                                @endif
                                            </td>
                                            <td colspan="10">Name and Address of the Employer</td>
                                            <td colspan="18">@if (isset($details) && count($details))
                                                {{ $details[0]['emp_name'] ?? ($details[0][0]['emp_name'] ?? 'No Employer name available') }}, Director <br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                            @endif</td>
                                        </tr>
                                        <tr style="text-align: left;">
                                            <td colspan="5">Month and Year</td>
                                            <td colspan="38"> @if (isset($details) && count($details))
                                            {{ \Carbon\Carbon::parse(
    optional($details[0]->first())->monthly_start_date ?? 
    optional($details[0][0])->monthly_start_date ?? 
    'No Date available'
)->format('F-Y') }}
                                            @endif</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td colspan="42" style="text-align: left;">Forms I and II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td colspan="42" style="text-align: left;">Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963</th>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td colspan="42" style="text-align: left;">Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td colspan="42" style="text-align: left;">Form XIII of Rule 43; Forms XVII, XVIII, XIX, XX, XXI, XXII of Rule 46(2)(a), (c) and (d) of the Inter-State Migrant Workmen (Regulation of Employment and Conditions of Service) Karnataka Rules, 1981</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td rowspan="3">S.No</td>
                                            <td rowspan="3">E. Code</td>
                                            <td rowspan="3">Name of the Employee</td>
                                            <td rowspan="3">Father/Husband Name</td>
                                            <td rowspan="3">Male/Female</td>
                                            <td rowspan="3">Designation/Department</td>
                                            <td rowspan="3">Date of Joining</td>
                                            <td rowspan="3">ESI No.</td>
                                            <td rowspan="3">PF No.</td>
                                            <td rowspan="3">Wages Fixed Including VDA</td>
                                            <td colspan="31">Attendance <br>(please mention the date of suspension of employees, if any)</td>
                                            <td rowspan="3">No. of Payable Days</td>
                                            <td rowspan="3">Total OT Hours Worked</td>
                                        </tr>

                                        <tr>
                                            @foreach($dates as $date)
                                                    <td>{{ \Carbon\Carbon::parse($date)->format('d') }}</td> <!-- Show the day for each date -->
                                                @endforeach
                                                    </tr>


                                                <tr>
                                                @foreach($dates as $date)
                                                    <td>{{ \Carbon\Carbon::parse($date)->format('D') }}</td> <!-- Show the short form of the weekday -->
                                                @endforeach
                                                </tr>

                                                <?php $i=1; ?>
                                                @php
                                                // Initialize an array for storing overall totals
                                                $overallTotals = [];
                                                $payableDaysTotal = 0; // To store the total of PAYABLE_DAYS
                                                $daysInMonthTotal = 0; // To store the total of DAYS_IN_MONTH
                                            @endphp

                                            @foreach($details as $details)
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
                                                    <td>-</td>
                                                </tr>
                                            @endforeach

                                            <!-- Display Totals Row -->
                                            <tr style="height: 80px;">
                                                <th colspan="9">Total</th>
                                                <th>-</th>
                                                @foreach ($overallTotals as $date => $count)
                                                    <th>{{ $count }}</th>
                                                @endforeach
                                                <!-- Add the totals for PAYABLE_DAYS and DAYS_IN_MONTH in the last two columns -->
                                                <th>{{ $payableDaysTotal }}</th>
                                                <th>-</th>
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

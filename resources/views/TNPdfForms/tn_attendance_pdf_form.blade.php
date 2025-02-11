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
                                <!-- <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">
                                    Generate PDF
                                </a>             -->
                            @endif
                        </div>
                        

                            <br>
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table style="border-collapse: collapse; width: 100%; text-align: center; border: 1px solid black;">
                                    <thead>
                                        <tr>
                                            <th colspan="43" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5; border: 1px solid black;">
                                                <div style="display: inline-block;">
                                                    Form - V <br>
                                                    (See sub-rule (1) of Rule 16) <br>
                                                    Register of Employment <br>
                                                    The Tamil Nadu Shops and Establishment Rules, 2022
                                                </div>
                                            </th>

                                        </tr>
                                      
                                        <tr>
                                        <td style="border: 1px solid black; text-align: left;"   colspan="43"> <strong>For the period </strong>
                                        @if (isset($details) && count($details))
                                        {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? ($details[0][0]['monthly_start_date'] ?? 'No end date available'))->format('d-m-Y') }} TO
                                        {{ \Carbon\Carbon::parse($details[0]['monthly_end_date'] ?? ($details[0][0]['monthly_end_date'] ?? 'No end date available'))->format('d-m-Y') }}
                                                @endif</td>
                                    
                                    
                                            </tr>
                                        <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="3">Name and Address of the Establishment:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="40">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['company_name'] ?? ($details[0][0]['company_name'] ?? 'No company name available') }},<br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                                @endif
                                        </td>
                                            </tr>
                                            <tr>
                                            <!-- Name and Address of the Employer -->
                                            <th style="border: 1px solid black; text-align: left;" rowspan="3" colspan="4">
                                                Name and Address of the Employer:
                                            </th>
                                            <td style="border: 1px solid black; text-align: left;" rowspan="3" colspan="16">
                                            @if (isset($details) && count($details))
                                                {{ $details[0]['emp_name'] ?? ($details[0][0]['emp_name'] ?? 'No Employer name available') }}, Director <br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                            @endif
                                            </td>

                                            <!-- Festival Holidays Approval -->
                                            <th style="border: 1px solid black; text-align: left;" colspan="3">
                                                Festival Holidays Approval Proceedings No. and Date:
                                            </th>
                                            <td style="border: 1px solid black; text-align: left;" colspan="21">
                                            @if (isset($details) && count($details))
                                                {{ $details[0]['reg_no'] ?? ($details[0][0]['reg_no'] ?? 'No registered available') }} and <br>
                                                {{ \Carbon\Carbon::parse($details[0]['registration_date'] ?? ($details[0][0]['registration_date'] ?? 'No registered available'))->format('d-m-Y') }}
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                        <!-- Approved Festival Holidays -->
                                        <th style="border: 1px solid black; text-align: left;" colspan="3" rowspan="2">
                                            Approved Festival Holidays:
                                        </th>

                                        <!-- Holiday Headers -->
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">(1)</th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">(2)</th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">(3)</th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">(4)</th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">(5)</th>
                                    </tr>

                                    @foreach($details as $holiday)
                                        @php
                                            // Ensure holiday_details exists and is not null
                                            $holidayDetails = $holiday->holiday_details ?? '';
                                            $holidaysArray = !empty($holidayDetails) ? explode(',', $holidayDetails) : [];
                                            $holidays = [];

                                            foreach ($holidaysArray as $holidayEntry) {
                                                $parts = explode(' - ', trim($holidayEntry));
                                                if (count($parts) == 3) {
                                                    $date = trim($parts[0]); // Date
                                                    $name = trim($parts[1]); // Holiday Name
                                                    $holidays[$name] = $date;
                                                }
                                            }

                                            $maxColumns = 5;
                                        @endphp

                                        <tr>
                                            @php $i = 0; @endphp
                                            @foreach($holidays as $name => $date)
                                                @if ($i < $maxColumns)
                                                    <td style="border: 1px solid black; text-align: center;" colspan="4">
                                                        {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }} - {{ $name }}
                                                    </td>
                                                    @php $i++; @endphp
                                                @else
                                                    @break
                                                @endif
                                            @endforeach

                                            {{-- Fill remaining columns with hyphens if fewer than $maxColumns --}}
                                            @for (; $i < $maxColumns; $i++)
                                                <td style="border: 1px solid black; text-align: center;" colspan="4">
                                                    -
                                                </td>
                                            @endfor
                                        </tr>
                                    @endforeach






                                                                 
                                    <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="4"> Name of the Manager/In charge:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="39">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['branch_manager'] ?? ($details[0][0]['branch_manager'] ?? 'No registered available') }}<br>
                                            @endif
                                        </td>
                                            </tr>
                                            <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="4"> Registration Cerificate No :</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="39">
                                        @if (isset($details) && count($details))
                                        {{ \Carbon\Carbon::parse($details[0]['registration_date'] ?? ($details[0][0]['registration_date'] ?? 'No registered available'))->format('d-m-Y') }}
                                        @endif                                        </td>
                                            </tr>
                                            <tr>
                                        <td style="border: 1px solid black; text-align: left;"   colspan="43">H-Weekly Holiday, FH - Festival Holiday, NH - National Holiday, EL - Earned Leave, ML - Medical Leave, HW - Holidays with Wages, MBL - Maternity Leave,
                                            SH - Substituted Holidays, SP - Suspension, LOP - Loss of Pay</td>
                                            </tr>
                                                                    
                                           <tr>
                                            <th style="border: 1px solid black;" rowspan="2">Serial Number</th>
                                            <th style="border: 1px solid black;" rowspan="2">Name of the Employee</th>
                                            <th style="border: 1px solid black;" rowspan="2">Employee Identifycation No.</th>
                                            <th style="border: 1px solid black;" rowspan="2">Time at which work commences</th>
                                            <th style="border: 1px solid black;" rowspan="2">Rest  Interval</th>
                                            <th style="border: 1px solid black;" rowspan="2">Time at which work ends</th>
                                            
                                            <th colspan="31" rowspan="2" style="border: 1px solid black;">ADaily Hours of work including overtime (if any)*</th>

                                            <th style="border: 1px solid black;" rowspan="2">Total Days</th>
                                            <th style="border: 1px solid black;" rowspan="2">Total OT Hours Worked</th>
                                            <th style="border: 1px solid black;" rowspan="2">Number of days on Loss of Pay</th>
                                            <th style="border: 1px solid black;" rowspan="2">days on Loss of Pay 11 Benefit availed for working on National Holiday</th>
                                            <th style="border: 1px solid black;" rowspan="2">Benefit availed for working on Festival Holiday</th>
                                            <th style="border: 1px solid black;" rowspan="2">Remarks</th>


                                        </tr>
                                    </thead>
                                    <tbody>
                                       
                                  
                                            

                                            

                                       

                                    </tbody>
                                    <tbody>
                                    @php
                                        // Initialize variables for totals
                                        $eagesFixedTotal = 0;  // Sum of EAGES_fIXED_INCLUDING_VDA
                                        $payableDaysTotal = 0; // Sum of NO_OF_PAYABLE_DAYS
                                        $overallPresentCounts = []; // To store P count per day for all employees
                                        $totalNationalWages = 0;
                                        $totalRegionalWages = 0;
                                    @endphp
                                    

                                    @foreach($details as $detail)
                                        @php
                                            // Check if the $detail is an object and has 'emp_details' property
                                            if (is_object($detail) && isset($detail->emp_details)) {
                                                // Decode the JSON data into an associative array
                                                $attendance = json_decode($detail->emp_details, true);

                                                // Sum up the EAGES_fIXED_INCLUDING_VDA
                                                $eagesFixedTotal += isset($attendance['EAGES_fIXED_INCLUDING_VDA']) ? $attendance['EAGES_fIXED_INCLUDING_VDA'] : 0;

                                                // Sum up the NO_OF_PAYABLE_DAYS
                                                $payableDaysTotal += isset($attendance['NO_OF_PAYABLE_DAYS']) ? $attendance['NO_OF_PAYABLE_DAYS'] : 0;
                                                // Count 'A' (absent) in employee's attendance
                                                    $absentCount = 0;
                                                    foreach ($attendance as $date => $status) {
                                                        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $date) && $status === 'A') {
                                                            $absentCount++;
                                                        }
                                                    }
                                                    $totalAbsences = $details->map(function ($detail) {
                                                        $attendance = json_decode($detail->emp_details, true);
                                                        return count(array_filter($attendance, fn($status) => $status === 'A'));
                                                    })->sum();
                                                    
                                                // Count 'P' (present) for each day
                                                foreach ($attendance as $date => $status) {
                                                    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $date)) {  // Match date format like '01-Dec-24'
                                                        // Initialize the date with 0 if not set
                                                        if (!isset($overallPresentCounts[$date])) {
                                                            $overallPresentCounts[$date] = 0;
                                                        }
                                                        if ($status === 'P') {
                                                            // Increment the count of 'P' for the specific date
                                                            $overallPresentCounts[$date]++;
                                                        }
                                                    }
                                                }
                                            }
                                        @endphp
                                    @endforeach

                                    <!-- Display Employee Data (optional) -->
                                    @foreach($details as $detail)
                                        @php
                                            if (is_object($detail) && isset($detail->emp_details)) {
                                                $attendance = json_decode($detail->emp_details, true);
                                            }
                                        @endphp
                                    <tr>
                                                <td style="border: 1px solid black;">1</td>
                                                <td style="border: 1px solid black;">2</td>
                                                <td style="border: 1px solid black;">3</td>
                                                <td style="border: 1px solid black;">4</td>
                                                <td style="border: 1px solid black;">5</td>
                                                <td style="border: 1px solid black;">6</td>
                                                @foreach($dates as $date)
                                                <td style="border: 1px solid black;">{{ \Carbon\Carbon::parse($date)->format('d') }}</td> <!-- Show the short form of the weekday -->
                                            @endforeach

                                            @if (count($dates) < 31)
                                                <td style="border: 1px solid black;"></td> <!-- Add extra space for months with 30 days -->
                                            @endif
                                                <td style="border: 1px solid black;">8</td>
                                                <td style="border: 1px solid black;">9</td>
                                                <td style="border: 1px solid black;">10</td>
                                                <td style="border: 1px solid black;">11</td>
                                                <td style="border: 1px solid black;">12</td>
                                                <td style="border: 1px solid black;">13</td>
                                            </tr>
                                    <tr>

                                    <?php $i=1; ?>

                                                <td style="border: 1px solid black;" >{{ $i++ }}</td>
                                                <td style="border: 1px solid black;">{{ $detail->fullname }}</td>
                                                <td style="border: 1px solid black;">{{ $detail->employee_id }}</td>
                                                <td style="border: 1px solid black;">{{ \Carbon\Carbon::parse($detail->shift_start_time)->format('g:i A') }}</td>
                                                <td style="border: 1px solid black;">{{ $detail->total_break_hours }}</td>
                                                <td style="border: 1px solid black;">{{ \Carbon\Carbon::parse($detail->shift_end_time)->format('g:i A') }}</td>

                                                @php $dateCount = 0; @endphp
                                            @foreach ($attendance as $date => $status)
                                                @if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $date))

                                                    <td style="border: 1px solid black;" colspan="1">{{ $status }}</td>
                                                    @php $dateCount++; @endphp
                                                @endif
                                            @endforeach

                                            @if ($dateCount < 31)
                                                @for ($i = $dateCount; $i < 31; $i++)
                                                    <td style="border: 1px solid black;"></td> <!-- Add extra blank cells for missing days -->
                                                @endfor
                                            @endif
                                            <td style="border: 1px solid black;">{{ isset($attendance['NO_OF_PAYABLE_DAYS']) ? $attendance['NO_OF_PAYABLE_DAYS'] : '-' }}</td>
                                            <td style="border: 1px solid black;">{{ $attendance['TOTAL_OT_HOURS_WORKED'] ?? '-' }}</td>
                                                <td style="border: 1px solid black;">{{ $absentCount }}</td>
                                                <td style="border: 1px solid black;">{{ number_format($detail->totalWagesForNationalHolidays, 2) }}</td>
                                                <td style="border: 1px solid black;">{{ number_format($detail->totalWagesForRegionalAndOptionalHolidays, 2) }}</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                            </tr>

                                    <tr>
                                                <th style="border: 1px solid black;" colspan="6">Total</th>
                                                @php $dateCount = 0; @endphp
                                            @foreach ($overallPresentCounts as $date => $count)
                                                <th style="border: 1px solid black;">{{ $count }}</th>
                                                @php $dateCount++; @endphp
                                            @endforeach

                                            <!-- Add blank cells for the remaining days if less than 31 -->
                                            @if ($dateCount < 31)
                                                @for ($i = $dateCount; $i < 31; $i++)
                                                    <th style="border: 1px solid black;"></th>
                                                @endfor
                                            @endif
                                            @php
                                                $totalNationalWages += $detail->totalWagesForNationalHolidays;
                                                $totalRegionalWages += $detail->totalWagesForRegionalAndOptionalHolidays;
                                            @endphp
                                                <td style="border: 1px solid black;">{{ $payableDaysTotal }}</td>
                                                <th>{{ $attendance['TOTAL_OT_HOURS_WORKED'] ?? '-' }}</th> <!-- OT Hours -->
                                                <td style="border: 1px solid black;">{{ $totalAbsences }}</td>
                                                <td style="border: 1px solid black;">{{  number_format($totalNationalWages, 2) }}</td>
                                                <td style="border: 1px solid black;">{{   number_format($totalRegionalWages, 2)}}</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                
                                            </tr>
                                            @endforeach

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
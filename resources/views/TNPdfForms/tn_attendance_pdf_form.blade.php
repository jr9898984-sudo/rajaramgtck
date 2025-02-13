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
                                            <td style="border: 1px solid black; text-align: left;" colspan="20">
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
                                            <th style="border: 1px solid black; text-align: center;" colspan="5">(5)</th>
                                        </tr>

                                        @php
                                            $allHolidays = [];
                                        @endphp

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

                                                // Store all holidays for later checking
                                                $allHolidays = array_merge($allHolidays, $holidays);
                                            @endphp

                                            @if (count($holidays) > 0)
                                                <tr>
                                                    @php $i = 0; @endphp
                                                    @foreach($holidays as $name => $date)
                                                        @if ($i < 5)
                                                            <td style="border: 1px solid black; text-align: center;" colspan="4">
                                                                {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }} - {{ $name }}
                                                            </td>
                                                            @php $i++; @endphp
                                                        @else
                                                            @break
                                                        @endif
                                                    @endforeach

                                                    {{-- Fill remaining columns with hyphens if fewer than 5 holidays --}}
                                                    @for (; $i < 5; $i++)
                                                        <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                                    @endfor
                                                </tr>
                                            @endif
                                        @endforeach

                                        {{-- If no holidays were added, print a row with only hyphens --}}
                                        @if (empty($allHolidays))
                                        <tr>
                                            <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                            <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                            <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                            <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                            <td style="border: 1px solid black; text-align: center;" colspan="5">-</td>
                                        </tr>
                                        @endif

                                            {{-- If no holidays were added, print a row with only hyphens --}}
                                            @if (empty($allHolidays))
                                            <tr>
                                                <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                                <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                                <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                                <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                                <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                            </tr>
                                            @endif

                                            <!-- Manager/In charge and Registration Certificate Rows -->
                                            <tr>
                                                <th style="border: 1px solid black; text-align: left;" colspan="4">Name of the Manager/In charge:</th>
                                                <td style="border: 1px solid black; text-align: left;" colspan="39">
                                                    @if (isset($details) && count($details))
                                                        {{ $details[0]['branch_manager'] ?? 'No registered available' }}
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <th style="border: 1px solid black; text-align: left;" colspan="4">Registration Certificate No:</th>
                                                <td style="border: 1px solid black; text-align: left;" colspan="39">
                                                    @if (isset($details) && count($details))
                                                        {{ \Carbon\Carbon::parse($details[0]['registration_date'] ?? 'No registration date available')->format('d-m-Y') }}
                                                    @endif
                                                </td>
                                            </tr>


                                            <tr>
                                        <td style="border: 1px solid black; text-align: left;"   colspan="43">H-Weekly Holiday, FH - Festival Holiday, NH - National Holiday, EL - Earned Leave, ML - Medical Leave, HW - Holidays with Wages, MBL - Maternity Leave,
                                            SH - Substituted Holidays, SP - Suspension, LOP - Loss of Pay</td>
                                            </tr>
                                                                    
                                           <tr>
                                            <th style="border: 1px solid black;" rowspan="1" >Serial Number</th>
                                            <th style="border: 1px solid black;" rowspan="1">Name of the Employee</th>
                                            <th style="border: 1px solid black;" rowspan="1">Employee Identifycation No.</th>
                                            <th style="border: 1px solid black;" rowspan="1">Time at which work commences</th>
                                            <th style="border: 1px solid black;" rowspan="1">Rest  Interval</th>
                                            <th style="border: 1px solid black;" rowspan="1">Time at which work ends</th>
                                            
                                            <th colspan="31" rowspan="1" style="border: 1px solid black;">A Daily Hours of work including overtime (if any)*</th>

                                            <th style="border: 1px solid black;" rowspan="1">Total Days</th>
                                            <th style="border: 1px solid black;" rowspan="1">Total OT Hours Worked</th>
                                            <th style="border: 1px solid black;" rowspan="1">Number of days on Loss of Pay</th>
                                            <th style="border: 1px solid black;" rowspan="1">days on Loss of Pay 11 Benefit availed for working on National Holiday</th>
                                            <th style="border: 1px solid black;" rowspan="1">Benefit availed for working on Festival Holiday</th>
                                            <th style="border: 1px solid black;" rowspan="1" >Remarks</th>

                                           </tr>
                                       
                                    </thead>
                                   
                                    <tbody>
                                       
                                  
                                            

                                            

                                       

                                    </tbody>
                                    <tbody>
                                    <tbody>
                                    @php
                                        // Initialize variables for totals
                                        $eagesFixedTotal = 0;
                                        $payableDaysTotal = 0;
                                        $overallPresentCounts = [];
                                        $totalNationalWages = 0;
                                        $totalRegionalWages = 0;
                                        $totalAbsences = 0; // Initialize totalAbsences to prevent undefined variable error
                                    @endphp

                                    @foreach($details as $detail)
                                        @php
                                            if (is_object($detail) && isset($detail->emp_details)) {
                                                $attendance = json_decode($detail->emp_details, true);
                                                
                                                // Sum up EAGES_FIXED_INCLUDING_VDA and NO_OF_PAYABLE_DAYS
                                                $eagesFixedTotal += $attendance['EAGES_fIXED_INCLUDING_VDA'] ?? 0;
                                                $payableDaysTotal += $attendance['NO_OF_PAYABLE_DAYS'] ?? 0;

                                                // Count 'A' (absent) in employee's attendance
                                                $absentCount = 0;
                                                foreach ($attendance as $date => $status) {
                                                    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $date) && $status === 'A') {
                                                        $absentCount++;
                                                    }
                                                }

                                                // Add the individual employee's absences to totalAbsences
                                                $totalAbsences += $absentCount;

                                                // Count 'P' (present) for each day
                                                foreach ($attendance as $date => $status) {
                                                    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $date)) {
                                                        if (!isset($overallPresentCounts[$date])) {
                                                            $overallPresentCounts[$date] = 0;
                                                        }
                                                        if ($status === 'P') {
                                                            $overallPresentCounts[$date]++;
                                                        }
                                                    }
                                                }
                                            }
                                        @endphp
                                    @endforeach

                                    <!-- Header Row with Dates -->
                                    <tr>
                                        <td style="border: 1px solid black;">1</td>
                                        <td style="border: 1px solid black;">2</td>
                                        <td style="border: 1px solid black;">3</td>
                                        <td style="border: 1px solid black;">4</td>
                                        <td style="border: 1px solid black;">5</td>
                                        <td style="border: 1px solid black;">6</td>

                                        @foreach($dates as $date)
                                            <td style="border: 1px solid black; text-align: center;">
                                                {{ \Carbon\Carbon::parse($date)->format('d') }}
                                            </td>
                                        @endforeach

                                        {{-- Ensure the row always has 31 columns --}}
                                        @for ($i = count($dates); $i < 31; $i++)
                                            <td style="border: 1px solid black;"></td> 
                                        @endfor

                                        <td style="border: 1px solid black;">8</td>
                                        <td style="border: 1px solid black;">9</td>
                                        <td style="border: 1px solid black;">10</td>
                                        <td style="border: 1px solid black;">11</td>
                                        <td style="border: 1px solid black;">12</td>
                                        <td style="border: 1px solid black;">13</td>
                                    </tr>

                                    <!-- Employee Data Rows -->
                                    @foreach($details as $index => $detail)
                                        @php
                                            if (is_object($detail) && isset($detail->emp_details)) {
                                                $attendance = json_decode($detail->emp_details, true);
                                            }
                                            $dateCount = 0;
                                        @endphp

                                        <tr>
                                            <td style="border: 1px solid black; width: 40px; text-align: center;">{{ $index + 1 }}</td>
                                            <td style="border: 1px solid black; text-align: left;">{{ $detail->fullname }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $detail->employee_id }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ \Carbon\Carbon::parse($detail->shift_start_time)->format('g:i A') }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $detail->total_break_hours }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ \Carbon\Carbon::parse($detail->shift_end_time)->format('g:i A') }}</td>

                                            @foreach ($attendance as $date => $status)
                                                @if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $date))
                                                    <td style="border: 1px solid black; width: 40px; text-align: center;">{{ $status }}</td>
                                                    @php $dateCount++; @endphp
                                                @endif
                                            @endforeach

                                            @for ($i = $dateCount; $i < 31; $i++)
                                                <td style="border: 1px solid black; width: 40px; text-align: center;">-</td>
                                            @endfor

                                            <td style="border: 1px solid black; text-align: center;">{{ $attendance['NO_OF_PAYABLE_DAYS'] ?? '-' }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $attendance['TOTAL_OT_HOURS_WORKED'] ?? '-' }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $absentCount }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ number_format($detail->totalWagesForNationalHolidays, 2) }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ number_format($detail->totalWagesForRegionalAndOptionalHolidays, 2) }}</td>
                                            <td style="border: 1px solid black; text-align: center;">NIL</td>
                                        </tr>
                                    @endforeach

                                    <!-- Totals Row -->
                                    <tr>
                                        <th style="border: 1px solid black;" colspan="6">Total</th>
                                        @php $dateCount = 0; @endphp
                                        @foreach ($overallPresentCounts as $date => $count)
                                            <th style="border: 1px solid black; width: 40px; text-align: center;">{{ $count }}</th>
                                            @php $dateCount++; @endphp
                                        @endforeach

                                        @for ($i = $dateCount; $i < 31; $i++)
                                            <th style="border: 1px solid black; width: 40px; text-align: center;">-</th>
                                        @endfor

                                        @php
                                            $totalNationalWages += $detail->totalWagesForNationalHolidays;
                                            $totalRegionalWages += $detail->totalWagesForRegionalAndOptionalHolidays;
                                        @endphp

                                        <td style="border: 1px solid black; text-align: center;">{{ $payableDaysTotal }}</td>
                                        <td style="border: 1px solid black; text-align: center;">{{ $attendance['TOTAL_OT_HOURS_WORKED'] ?? '-' }}</td>
                                        <td style="border: 1px solid black; text-align: center;">{{ $totalAbsences }}</td>
                                        <td style="border: 1px solid black; text-align: center;">{{ number_format($totalNationalWages, 2) }}</td>
                                        <td style="border: 1px solid black; text-align: center;">{{ number_format($totalRegionalWages, 2) }}</td>
                                        <td style="border: 1px solid black; text-align: center;">NIL</td>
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
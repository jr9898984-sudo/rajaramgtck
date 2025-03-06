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
                                            optional($details[0])->monthly_start_date ?? 
                                            optional($details[0])->monthly_start_date ?? 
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
                                        @foreach($dates as $index => $date)
                                            @if ($index == count($dates) - 1 && count($dates) == 28)
                                                <td colspan="4">{{ \Carbon\Carbon::parse($date)->format('d') }}</td> <!-- Last column spans 4 if total dates are 28 -->
                                            @else
                                                <td>{{ \Carbon\Carbon::parse($date)->format('d') }}</td> <!-- Normal case -->
                                            @endif
                                        @endforeach
                                        </tr>
                                        <tr>
                                                @foreach($dates as $index => $date)
                                                    @if ($index == count($dates) - 1 && count($dates) == 28)
                                                        <td colspan="4">{{ \Carbon\Carbon::parse($date)->format('D') }}</td> <!-- Last column spans 4 if count is 28 -->
                                                    @else
                                                        <td>{{ \Carbon\Carbon::parse($date)->format('D') }}</td> <!-- Normal case -->
                                                    @endif
                                                @endforeach

                                            
                                            </tr>


                                                <?php $i=1; ?>
                                                @php
                                        // Initialize variables for totals
                                        $eagesFixedTotal = 0;  // Sum of EAGES_fIXED_INCLUDING_VDA
                                        $payableDaysTotal = 0; // Sum of NO_OF_PAYABLE_DAYS
                                        $overallPresentCounts = []; // To store P count per day for all employees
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
                                            <td >{{ $i++ }}</td>
                                            <td>{{ $detail->employee_id }}</td>
                                            <td style="text-align: left;">{{ $detail->fullname }}</td>
                                            <td style="text-align: left;">{{ $detail->father_name }}</td>
                                            <td style="text-align: left;">{{ $detail->gender }}</td>
                                            <td style="text-align: left;">{{ $detail->designation_name }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->group_date_of_joining)->format('d M, Y') }}</td>
                                            <td>{{ $attendance['ESI_NO'] ?? '-' }}</td>
                                            <td>{{ $attendance['PF_NO'] ?? '-' }}</td>
                                            <td>{{ isset($attendance['EAGES_fIXED_INCLUDING_VDA']) ? $attendance['EAGES_fIXED_INCLUDING_VDA'] : '-' }}</td>
                                                @php $dateCount = 0; @endphp
                                                @foreach ($attendance as $date => $status)
                                                    @if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $date))
                                                        @if ($dateCount == count($attendance) - 1) 
                                                            @php
                                                                // Define colspan based on total attendance count
                                                                $colspan = (count($attendance) == 28) ? 4 : ((count($attendance) == 30) ? 2 : 1);
                                                            @endphp
                                                            <td colspan="{{ $colspan }}">{{ $status }}</td> <!-- Increase colspan for 28 and 30 days -->
                                                        @else
                                                            <td>{{ $status }}</td>
                                                        @endif
                                                        @php $dateCount++; @endphp
                                                    @endif
                                                @endforeach


                                                @if ($dateCount < 31)
                                                @for ($i = $dateCount; $i < 31; $i++)
                                                    <td></td>
                                                @endfor
                                            @endif
                                          

                                            <td>{{ isset($attendance['NO_OF_PAYABLE_DAYS']) ? $attendance['NO_OF_PAYABLE_DAYS'] : '-' }}</td>
                                            <td>{{ $attendance['TOTAL_OT_HOURS_WORKED'] ?? '-' }}</td>
                                        </tr>

                                                                            @endforeach

                                                                            <!-- Display Totals Row -->
                                        <tr style="height: 80px;">
                                            <th colspan="9">Total</th>
                                            <th>{{ $eagesFixedTotal }}</th> <!-- Total of EAGES_fIXED_INCLUDING_VDA -->

                                            <!-- Loop to display the count of 'P' for each date -->
                                            @php $dateCount = 0; @endphp
                                            @foreach ($overallPresentCounts as $date => $count)
                                                @if ($dateCount == count($overallPresentCounts) - 1) 
                                                    @php
                                                        // Define colspan based on total count of overallPresentCounts
                                                        $colspan = (count($overallPresentCounts) == 28) ? 4 : ((count($overallPresentCounts) == 30) ? 2 : 1);
                                                    @endphp
                                                    <th colspan="{{ $colspan }}">{{ $count }}</th> <!-- Increase colspan for 28 and 30 days -->
                                                @else
                                                    <th>{{ $count }}</th>
                                                @endif
                                                @php $dateCount++; @endphp
                                            @endforeach
                                            <th>{{ $payableDaysTotal }}</th> <!-- Total of NO_OF_PAYABLE_DAYS -->
                                            <th>{{ $attendance['TOTAL_OT_HOURS_WORKED'] ?? '-' }}</th> <!-- OT Hours -->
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

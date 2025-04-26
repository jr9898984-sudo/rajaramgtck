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
                        @php
                            $colspan = 12 + sizeof($dates); 
                            $holidayColspans = [3, ($colspan - 35) / 2, 4, 4, 5];
                        @endphp                   

                            <br>
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table style="border-collapse: collapse; width: 100%; text-align: center; border: 1px solid black;">
                                    <thead>
                                        <tr>
                                            <th colspan="{{ $colspan }}" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5; border: 1px solid black;">
                                                <div style="display: inline-block;">
                                                    Form - V <br>
                                                    (See sub-rule (1) of Rule 16) <br>
                                                    Register of Employment <br>
                                                    The Tamil Nadu Shops and Establishment Rules, 2022
                                                </div>
                                            </th>

                                        </tr>
                                      
                                        <tr>
                                                <td style="border: 1px solid black; text-align: left;" colspan="{{ $colspan }}">
                                                    <strong>For the period </strong>
                                                    @if (isset($details) && count($details))
                                                        {{ \Carbon\Carbon::parse($details[0]->monthly_start_date ?? ($details[0][0]->monthly_start_date ?? 'No end date available'))->format('d-m-Y') }} TO
                                                        {{ \Carbon\Carbon::parse($details[0]->monthly_end_date ?? ($details[0][0]->monthly_end_date ?? 'No end date available'))->format('d-m-Y') }}
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <th style="border: 1px solid black; text-align: left;" colspan="3">Name and Address of the Establishment:</th>
                                                <td style="border: 1px solid black; text-align: left;" colspan="{{ (($colspan * 2)/2)-3 }}">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]->company_name) ? $details[0]->company_name : 'No company name available' }},<br>
                                                        {{ isset($details[0]->branch_address) ? $details[0]->branch_address : 'No branch name available' }} - 
                                                        {{ isset($details[0]->location_code) ? $details[0]->location_code : 'No location code available' }}, 
                                                        {{ isset($details[0]->state_name) ? $details[0]->state_name : 'No State available' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <!-- Name and Address of the Employer -->
                                                <th style="border: 1px solid black; text-align: left;" rowspan="3" colspan="4">
                                                    Name and Address of the Employer:
                                                </th>
                                                <td style="border: 1px solid black; text-align: left;" rowspan="3" colspan="{{ ($colspan + 6) / 3 }}">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]->emp_name) ? $details[0]->emp_name : 'No Employer name available' }}, Director <br>
                                                        {{ isset($details[0]->branch_address) ? $details[0]->branch_address : 'No branch name available' }} - 
                                                        {{ isset($details[0]->location_code) ? $details[0]->location_code : 'No location code available' }}, 
                                                        {{ isset($details[0]->state_name) ? $details[0]->state_name : 'No State available' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>
                                                <th style="border: 1px solid black; text-align: left;" colspan="3">
                                                    Festival Holidays Approval Proceedings No. and Date:
                                                </th>
                                                <td style="border: 1px solid black; text-align: left;" colspan="{{ ($colspan - 3) / 2 }}">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]->reg_no) ? $details[0]->reg_no : 'No registered available' }} and <br>
                                                        {{ isset($details[0]->registration_date) ? \Carbon\Carbon::parse($details[0]->registration_date)->format('d-m-Y') : 'No registered available' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <!-- Approved Festival Holidays -->
                                                <th style="border: 1px solid black; text-align: left;" colspan="3" rowspan="2">
                                                    Approved Festival Holidays:
                                                </th>

                                                <!-- Holiday Headers -->
                                                <th style="border: 1px solid black; text-align: center;" colspan="3">(1)</th>
                                                <th style="border: 1px solid black; text-align: center;" colspan="{{ $holidayColspans[1] }}">(2)</th>
                                                <th style="border: 1px solid black; text-align: center;" colspan="4">(3)</th>
                                                <th style="border: 1px solid black; text-align: center;" colspan="4">(4)</th>
                                                <th style="border: 1px solid black; text-align: center;" colspan="5">(5)</th>
                                            </tr>

                                            @php
                                                $allHolidays = [];
                                                foreach ($details as $holiday) {
                                                    $holidayDetails = $holiday->holiday_details ?? '';
                                                    $holidaysArray = !empty($holidayDetails) ? explode(',', $holidayDetails) : [];
                                                    foreach ($holidaysArray as $holidayEntry) {
                                                        $parts = explode(' - ', trim($holidayEntry));
                                                        if (count($parts) == 3) {
                                                            $date = trim($parts[0]);
                                                            $name = trim($parts[1]);
                                                            $key = $date . '|' . $name;
                                                            $allHolidays[$key] = ['date' => $date, 'name' => $name];
                                                        }
                                                    }
                                                }
                                                $allHolidays = array_values($allHolidays); // reindex
                                            @endphp

                                            @if (count($allHolidays) > 0)
                                            <tr>
                                                @php $i = 0; @endphp
                                                @foreach ($allHolidays as $holiday)
                                                    @if ($i < 5)
                                                        <td style="border: 1px solid black; text-align: center;" colspan="{{ $holidayColspans[$i] }}">
                                                            {{ \Carbon\Carbon::parse($holiday['date'])->format('d/m/Y') }} - {{ $holiday['name'] }}
                                                        </td>
                                                        @php $i++; @endphp
                                                    @else
                                                        @break
                                                    @endif
                                                @endforeach
                                                @for (; $i < 5; $i++)
                                                    <td style="border: 1px solid black; text-align: center;" colspan="{{ $holidayColspans[$i] }}">-</td>
                                                @endfor
                                            </tr>
                                            @else
                                            <tr>
                                                @foreach ($holidayColspans as $colspanItem)
                                                    <td style="border: 1px solid black; text-align: center;" colspan="{{ $colspanItem }}">-</td>
                                                @endforeach
                                            </tr>
                                            @endif

                                            <!-- Manager/In charge and Registration Certificate Rows -->
                                            <tr>
                                        <th style="border: 1px solid black; text-align: left;" colspan="4">Name of the Manager/In charge:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="{{ $colspan - 4 }}">
                                            @if (isset($details) && count($details))
                                                {{ isset($details[0]['branch_manager']) ? $details[0]['branch_manager'] : 'No registered available' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <th style="border: 1px solid black; text-align: left;" colspan="4">Registration Certificate No:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="{{ $colspan - 4 }}">
                                            @if (isset($details) && count($details))
                                                {{ isset($details[0]['registration_date']) ? \Carbon\Carbon::parse($details[0]['registration_date'])->format('d-m-Y') : 'No registration date available' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <th style="border: 1px solid black;" rowspan="1">Serial Number</th>
                                        <th style="border: 1px solid black;" rowspan="1">Name of the Employee</th>
                                        <th style="border: 1px solid black;" rowspan="1">Employee Identification No.</th>
                                        <th style="border: 1px solid black;" rowspan="1">Time at which work commences</th>
                                        <th style="border: 1px solid black;" rowspan="1">Rest Interval</th>
                                        <th style="border: 1px solid black;" rowspan="1">Time at which work ends</th>
                                        <th colspan="{{ sizeof($dates) }}" rowspan="1" style="border: 1px solid black;">A Daily Hours of work including overtime (if any)*</th>
                                        <th style="border: 1px solid black;" rowspan="1">Total Days</th>
                                        <th style="border: 1px solid black;" rowspan="1">Total OT Hours Worked</th>
                                        <th style="border: 1px solid black;" rowspan="1">Number of days on Loss of Pay</th>
                                        <th style="border: 1px solid black;" rowspan="1">Days on Loss of Pay & Benefit availed for working on National Holiday</th>
                                        <th style="border: 1px solid black;" rowspan="1">Benefit availed for working on Festival Holiday</th>
                                        <th style="border: 1px solid black;" rowspan="1">Remarks</th>
                                    </tr>

                                    <tbody>
                                        @php
                                            $totalNationalWages = 0;
                                            $totalRegionalWages = 0;
                                            $totalAbsent = 0;
                                        @endphp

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
                                                $employeeId = $detail->emp_comapny_job_id;
                                                $employeeAttendance = isset($dailyAttendance[$employeeId]) ? $dailyAttendance[$employeeId] : collect();
                                                $attendanceByDate = $employeeAttendance->keyBy(fn($item) => \Carbon\Carbon::parse($item->attendance_date)->format('d-m-Y'));
                                                $presentCount = $employeeAttendance->where('attendance_status', 'P')->count();

                                                $totalNationalWages += $detail->totalWagesForNationalHolidays ?? 0;
                                                $totalRegionalWages += $detail->totalWagesForRegionalAndOptionalHolidays ?? 0;
                                                $totalAbsent += $detail->noOfAbsentDays ?? 0;
                                            @endphp

                                            <tr>
                                                <td style="border: 1px solid black; width: 40px; text-align: center;">{{ $index + 1 }}</td>
                                                <td style="border: 1px solid black; text-align: left;">{{ $detail->fullname ?? 'N/A' }}</td>
                                                <td style="border: 1px solid black; text-align: center;">{{ $detail->employee_id ?? 'N/A' }}</td>
                                                <td style="border: 1px solid black; text-align: center;">
                                                    {{ !empty($detail->shift_start_time) ? \Carbon\Carbon::parse($detail->shift_start_time)->format('g:i A') : 'Nil' }}
                                                </td>
                                                <td style="border: 1px solid black; text-align: center;">{{ $detail->total_break_hours ?? 'Nil' }}</td>
                                                <td style="border: 1px solid black; text-align: center;">
                                                    {{ !empty($detail->shift_end_time) ? \Carbon\Carbon::parse($detail->shift_end_time)->format('g:i A') : 'Nil' }}
                                                </td>

                                                @foreach ($dates as $date)
                                                    @php
                                                        $attendanceRecord = $attendanceByDate[$date] ?? null;
                                                        $status = $attendanceRecord?->attendance_status ?? '-';
                                                    @endphp
                                                    <td style="border: 1px solid black; text-align: center;">{{ $status }}</td>
                                                @endforeach

                                                <td style="border: 1px solid black; text-align: center;">{{ $detail->noOfPayableDays ?? 0 }}</td>
                                                <td style="border: 1px solid black; text-align: center;">{{ ceil($detail->ot_hours ?? 0) }}</td>
                                                <td style="border: 1px solid black; text-align: center;">{{ $detail->noOfAbsentDays ?? 0 }}</td>
                                                <td style="border: 1px solid black; text-align: center;">{{ number_format($detail->totalWagesForNationalHolidays ?? 0, 2) }}</td>
                                                <td style="border: 1px solid black; text-align: center;">{{ number_format($detail->totalWagesForRegionalAndOptionalHolidays ?? 0, 2) }}</td>
                                                <td style="border: 1px solid black; text-align: center;">Nil</td>
                                            </tr>
                                        @endforeach

                                        <!-- Totals Row -->
                                        <tr>
                                            <th style="border: 1px solid black;" colspan="6">Total</th>
                                            @foreach ($dates as $date)
                                                <th style="border: 1px solid black; text-align: center;">{{ $dailyPCounts[$date] ?? 0 }}</th>
                                            @endforeach

                                            <td style="border: 1px solid black; text-align: center;">{{ $totalPayableDays ?? 0 }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ ceil($totalOtHours ?? 0) }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $totalAbsent }}</td>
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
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
                            <?php
                            $colspan=12+sizeof($dates);
                            ?>


                            <br>
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%;text-align: center;">
                                    <thead>
                                        <tr>
                                            <th colspan="{{ $colspan }}" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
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
                                            <td colspan="{{ ($colspan-10)/2 }}" style="font-weight: bold;">
                                            @if (isset($details) && count($details) > 0)
                                            {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'Nill' }}, <br>
                                            {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'Nill' }} -
                                            {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'Nill' }},
                                            {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'Nill' }}
                                        @endif
                                            </td>
                                            <td colspan="5">Name and Address of the Employer</td>
                                            <td colspan="{{ ($colspan-9)/2 }}">@if (isset($details) && count($details))
                                                {{ isset($details[0]['emp_name']) ? $details[0]['emp_name'] : 'Nill' }} 
                                                {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'Nill' }} -
                                                {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'Nill' }},
                                                {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'Nill' }}
                                            @endif</td>
                                        </tr>
                                        <tr style="text-align: left;">
                                            <td colspan="5">Month and Year</td>
                                            <td colspan="{{ $colspan-5 }}"> @if (isset($details) && count($details))
                                            {{ \Carbon\Carbon::parse(
                                            optional($details[0])->monthly_start_date ??
                                            optional($details[0])->monthly_start_date ??
                                            'No Date available'
                                        )->format('F-Y') }}
                                         @endif</td>
                                        </tr>
                                        <tr>
                                            <td >1</td>
                                            <td colspan="{{ $colspan-1 }}" style="text-align: left;">Forms I and II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td colspan="{{ $colspan-1 }}" style="text-align: left;">Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963</th>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td colspan="{{ $colspan-1 }}" style="text-align: left;">Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td colspan="{{ $colspan-1 }}" style="text-align: left;">Form XIII of Rule 43; Forms XVII, XVIII, XIX, XX, XXI, XXII of Rule 46(2)(a), (c) and (d) of the Inter-State Migrant Workmen (Regulation of Employment and Conditions of Service) Karnataka Rules, 1981</td>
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
                                            <td colspan="{{ sizeof($dates) }}">Attendance <br>(please mention the date of suspension of employees, if any)</td>
                                            <td rowspan="3">No. of Payable Days</td>
                                            <td rowspan="3">Total OT Hours Worked</td>
                                        </tr>

                                        <tr>
                                            @foreach($dates as $index => $date)
                                                <td>
                                                    @if(isset($date))
                                                        {{ \Carbon\Carbon::parse($date)->format('d') }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            @foreach($dates as $index => $date)
                                                <td>
                                                    @if(isset($date))
                                                        {{ \Carbon\Carbon::parse($date)->format('D') }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>


                                        <?php $i = 1; ?>
                                        @php
                                            $totalWages = 0;
                                        @endphp

                                        @foreach($details as $detail)
                                            @php
                                                $employeeId = $detail->emp_comapny_job_id;

                                                $employeeAttendance = isset($dailyAttendance[$employeeId]) ? $dailyAttendance[$employeeId] : collect();
                                                $attendanceByDate = $employeeAttendance->keyBy(function($item) {
                                                    return \Carbon\Carbon::parse($item->attendance_date)->format('d-m-Y');
                                                });

                                                $presentCount = $employeeAttendance->where('attendance_status', 'P')->count();

                                                $wageInfo = isset($salaryData) ? $salaryData->firstWhere('employee_id', $employeeId) : null;
                                                $wagesFixedIncludingVDA = isset($wageInfo->total_salary) ? $wageInfo->total_salary : '0';

                                                $totalWages += $wagesFixedIncludingVDA;
                                            @endphp

                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ isset($detail->employee_id) ? $detail->employee_id : 'Nill' }}</td>
                                                <td style="text-align: left;">{{ isset($detail->fullname) ? $detail->fullname : 'Nill' }}</td>
                                                <td style="text-align: left;">{{ isset($detail->father_name) ? $detail->father_name : 'Nill' }}</td>
                                                <td style="text-align: left;">{{ isset($detail->gender) ? ucfirst($detail->gender) : 'Nill' }}</td>

                                                <td style="text-align: left;">{{ isset($detail->designation_name) ? $detail->designation_name : '-' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($detail->group_date_of_joining)->format('d M, Y') }}</td>

                                                <td>{{ isset($detail->esi_no) ? $detail->esi_no : '-' }}</td>
                                                <td>{{ isset($detail->pf_no) ? $detail->pf_no : '-' }}</td>
                                                <td>{{ $wagesFixedIncludingVDA }}</td>

                                                @foreach ($dates as $date)
                                                    @php
                                                        $attendanceRecord = isset($attendanceByDate[$date]) ? $attendanceByDate[$date] : null;
                                                        $status = isset($attendanceRecord->attendance_status) ? $attendanceRecord->attendance_status : '-';
                                                    @endphp
                                                    <td>{{ $status }}</td>
                                                @endforeach

                                                <td>{{ isset($detail->noOfPayableDays) ? $detail->noOfPayableDays : 0 }}</td>
                                                <td>{{ ceil(isset($detail->ot_hours) ? $detail->ot_hours : 0) }}</td>
                                            </tr>
                                        @endforeach

                                        <tr style="height: 80px;">
                                            <th colspan="9">Total</th>
                                            <td>{{ $totalWages }}</td>
                                            @foreach ($dates as $date)
                                                <th>{{ isset($dailyPCounts[$date]) ? $dailyPCounts[$date] : 0 }}</th>
                                            @endforeach
                                            <th>{{ isset($totalPayableDays) ? $totalPayableDays : 0 }}</th>
                                            <th>{{ ceil(isset($totalOtHours) ? $totalOtHours : 0) }}</th>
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

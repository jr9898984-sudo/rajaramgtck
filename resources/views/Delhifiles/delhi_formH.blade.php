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
                                    <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">Generate PDF</a>
                                @endif
                            </div>

                            <?php $colspan = 8 + sizeof($dates); ?>

                            <br>

                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <tr>
                                            <th colspan="{{ $colspan }}" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    FORM - H <br>
                                                    Register of Employment and Remuneration of Employees. <br>
                                                    [See Rule 14 of Delhi Shops and Establishments Rules, 1954] <br>
                                                    in lieu of <br>[part I]
                                                </div>
                                            </th>
                                        </tr>
                                        <tr style="text-align: left;">
                                            <td colspan="3" rowspan="2">Name and Address of the Establishment</td>
                                            <td colspan="3" rowspan="2" style="font-weight: bold;">
                                                @if (isset($details) && count($details) > 0)
                                                    {{ $details[0]['branch_name'] ?? 'NIL' }}, <br>
                                                    {{ $details[0]['branch_address'] ?? 'NIL' }} - {{ $details[0]['location_code'] ?? 'NIL' }},
                                                    {{ $details[0]['state_name'] ?? 'NIL' }}
                                                @endif
                                            </td>
                                            <td colspan="10">Register Number</td>
                                            <td colspan="8">
                                                @if (isset($details) && count($details))
                                                    {{ $details[0]['reg_no'] ?? 'NIL' }} 
                                                @endif
                                            </td>
                                            <td  style="text-align: center;" colspan="7">Working Hour</td>
                                            <td colspan="3">From</td>
                                            <td colspan="2">
                                                @if (isset($details) && count($details))
                                                    {{ $details[0]['working_from_time'] ?? 'NIL' }} 
                                                @endif
                                            </td>
                                            <td colspan="1">To</td>
                                            <td colspan="1">
                                               @if (isset($details) && count($details))
                                                    {{ $details[0]['working_to_time'] ?? 'NIL' }} 
                                                @endif
                                            </td>
                                        </tr>
                                        <tr style="text-align: left;">
                                            <td colspan="10">Month and Year</td>
                                            <td colspan="8">
                                                @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse(optional($details[0])->monthly_start_date ?? 'No Date available')->format('F-Y') }}
                                                @endif
                                            </td>
                                            <td  style="text-align: center;" colspan="7">Interval Time</td>
                                            <td colspan="3">From</td>
                                            <td colspan="2">
                                                 @if (isset($details) && count($details))
                                                    {{ $details[0]['interval_from_time'] ?? 'NIL' }} 
                                                @endif
                                            </td>
                                            <td colspan="1">To</td>
                                            <td colspan="1">
                                               @if (isset($details) && count($details))
                                                    {{ $details[0]['interval_to_time'] ?? 'NIL' }} 
                                                @endif
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td rowspan="3">SL.No</td>
                                            <td rowspan="3">Emp ID</td>
                                            <td rowspan="3">Employee Name</td>
                                            <td rowspan="3">Father/Husband Name</td>
                                            <td rowspan="3">Gender</td>
                                            <td rowspan="3">Designation</td>
                                            <td colspan="{{ sizeof($dates) }}">Attendance</td>
                                            <td rowspan="3">No. of Payable Days</td>
                                            <td rowspan="3">Remarks</td>
                                        </tr>
                                        <tr>
                                            @foreach($dates as $index => $date)
                                                <td>{{ \Carbon\Carbon::parse($date)->format('d') ?? 'N/A' }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            @foreach($dates as $index => $date)
                                                <td>{{ \Carbon\Carbon::parse($date)->format('D') ?? 'N/A' }}</td>
                                            @endforeach
                                        </tr>

                                        <?php $i = 1; ?>
                                        @php $totalWages = 0; @endphp

                                        @foreach($details as $detail)
                                            @php
                                                $employeeId = $detail->emp_comapny_job_id;
                                                $employeeAttendance = $dailyAttendance[$employeeId] ?? collect();
                                                $attendanceByDate = $employeeAttendance->keyBy(fn($item) => \Carbon\Carbon::parse($item->attendance_date)->format('d-m-Y'));
                                                $presentCount = $employeeAttendance->where('attendance_status', 'P')->count();
                                                $wageInfo = $salaryData->firstWhere('employee_id', $employeeId) ?? null;
                                                $wagesFixedIncludingVDA = $wageInfo->total_salary ?? '0';
                                                $totalWages += $wagesFixedIncludingVDA;
                                            @endphp

                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $detail->employee_id ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ $detail->fullname ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ $detail->father_name ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ ucfirst($detail->gender ?? 'NIL') }}</td>
                                                <td style="text-align: left;">{{ $detail->designation_name ?? '-' }}</td>
                                                @foreach ($dates as $date)
                                                    @php
                                                        $attendanceRecord = $attendanceByDate[$date] ?? null;
                                                        $status = $attendanceRecord->attendance_status ?? '-';
                                                    @endphp
                                                    <td>{{ $status }}</td>
                                                @endforeach
                                                <td>{{ $detail->noOfPayableDays ?? 0 }}</td>
                                                <td>{{ $detail->remarks ?? NIL }}</td>
                                            </tr>
                                        @endforeach

                                        <tr style="height: 80px;">
                                            <th colspan="6">Total</th>
                                            @foreach ($dates as $date)
                                                <th>{{ $dailyPCounts[$date] ?? 0 }}</th>
                                            @endforeach
                                            <th>{{ $totalPayableDays ?? 0 }}</th>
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

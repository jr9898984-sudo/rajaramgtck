<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">

                            <div style="text-align: right; margin-top: 10px;">
                                @if(!isset($is_pdf))
                                    <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                    <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">Generate PDF</a>
                                @endif
                            </div>

                            @php $colspan = 8 + sizeof($dates); @endphp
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
                                                @if (!empty($details) && count($details))
                                                    {{ $details[0]->branch_name ?? 'NIL' }}, <br>
                                                    {{ $details[0]->branch_address ?? 'NIL' }} - {{ $details[0]->location_code ?? 'NIL' }},
                                                    {{ $details[0]->state_name ?? 'NIL' }}
                                                @endif
                                            </td>
                                            <td colspan="10">Register Number</td>
                                            <td colspan="8">
                                                @if (!empty($details) && count($details))
                                                    {{ $details[0]->reg_no ?? 'NIL' }} 
                                                @endif
                                            </td>
                                            <td colspan="7" style="text-align: center;">Working Hour</td>
                                            <td colspan="3">From</td>
                                            <td colspan="2">
                                                @if (!empty($details) && count($details))
                                                    {{ $details[0]->working_from_time ?? 'NIL' }} 
                                                @endif
                                            </td>
                                            <td>To</td>
                                            <td>
                                                @if (!empty($details) && count($details))
                                                    {{ $details[0]->working_to_time ?? 'NIL' }} 
                                                @endif
                                            </td>
                                        </tr>
                                        <tr style="text-align: left;">
                                            <td colspan="10">Month and Year</td>
                                            <td colspan="8">
                                                @if (!empty($details) && count($details))
                                                    {{ \Carbon\Carbon::parse(optional($details[0])->monthly_start_date)->format('F-Y') }}
                                                @endif
                                            </td>
                                            <td colspan="7" style="text-align: center;">Interval Time</td>
                                            <td colspan="3">From</td>
                                            <td colspan="2">
                                                @if (!empty($details) && count($details))
                                                    {{ $details[0]->interval_from_time ?? 'NIL' }} 
                                                @endif
                                            </td>
                                            <td>To</td>
                                            <td>
                                                @if (!empty($details) && count($details))
                                                    {{ $details[0]->interval_to_time ?? 'NIL' }} 
                                                @endif
                                            </td>
                                        </tr>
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
                                            @foreach($dates as $date)
                                                <td>{{ \Carbon\Carbon::parse($date)->format('d') }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            @foreach($dates as $date)
                                                <td>{{ \Carbon\Carbon::parse($date)->format('D') }}</td>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $totalWages = 0;
                                            $i = 1;
                                        @endphp

                                        @foreach($details as $detail)
                                            @php
                                                $employeeId = $detail->employee_personal_id;
                                                $employeeAttendance = $dailyAttendance[$employeeId] ?? collect();
                                                $attendanceByDate = $employeeAttendance->keyBy(fn($item) => \Carbon\Carbon::parse($item->attendance_date)->format('d-m-Y'));
                                                $presentCount = $employeeAttendance->where('attendance_status', 'P')->count();
                                                $wageInfo = $salaryData->firstWhere('employee_id', $employeeId) ?? null;
                                                $wagesFixedIncludingVDA = $wageInfo->total_salary ?? 0;
                                                $totalWages += $wagesFixedIncludingVDA;
                                            @endphp

                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $detail->employee_id ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ $detail->fullname ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ $detail->father_name ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ ucfirst($detail->gender ?? 'NIL') }}</td>
                                                <td style="text-align: left;">{{ $detail->designation_name ?? '-' }}</td>
                                                @foreach($dates as $date)
                                                    @php
                                                        $formattedDate = \Carbon\Carbon::parse($date)->format('d-m-Y');
                                                        $status = $attendanceByDate[$formattedDate]->attendance_status ?? '-';
                                                    @endphp
                                                    <td>{{ $status }}</td>
                                                @endforeach
                                                <td>{{ $detail->noOfPayableDays ?? 0 }}</td>
                                                <td>{{ $detail->remarks ?? 'NIL' }}</td>
                                            </tr>
                                        @endforeach

                                      <tr style="height: 80px;">
                                            <th colspan="6">Total</th>
                                            @foreach($dates as $date)
                                                @php
                                                    $formattedDate = \Carbon\Carbon::parse($date)->format('d-m-Y');
                                                @endphp
                                                <th>{{ $dailyPCounts[$formattedDate] ?? 0 }}</th>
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

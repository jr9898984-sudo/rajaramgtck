@php
    // Prepare dates
    if (!isset($dates)) {
        $start = \Carbon\Carbon::parse($attendanceData[0]->monthly_start_date);
        $end = \Carbon\Carbon::parse($attendanceData[0]->monthly_end_date);
        $dates = \Carbon\CarbonPeriod::create($start, $end)->toArray();
        $dates = array_map(fn($d) => $d->format('Y-m-d'), $dates);
    }

    // Group daily attendance by employee_id
    $dailyAttendance = collect($dailyAttendanceData ?? [])->groupBy('employee_id');
    $colspan = 12 + count($dates);
@endphp

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- Action Buttons -->
                            <div style="text-align: right; margin-top: 10px;">
                                @if(!isset($is_pdf))
                                    <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                    <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">Generate PDF</a>
                                @endif
                            </div>

                            <br>

                            <!-- Attendance Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <tr>
                                            <th colspan="{{ $colspan }}" style="font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                FORM 'T' <br>
                                                Combined Muster Roll-cum-Register of Wages <br>
                                                [See Rule 24(9-B) of the Karnataka Shops and Commercial Establishments Rules, 1963] <br>
                                                in lieu of <br>[part I]
                                            </th>
                                        </tr>

                                        <!-- Establishment & Employer Info -->
                                        <tr style="text-align: left;">
                                            <td colspan="5">Name and Address of the Establishment</td>
                                            <td colspan="{{ ($colspan - 10)/2 }}">
                                                {{ $attendanceData[0]->branch_name ?? 'NIL' }},<br>
                                                {{ $attendanceData[0]->branch_address ?? 'NIL' }} - {{ $attendanceData[0]->location_code ?? 'NIL' }},
                                                {{ $attendanceData[0]->state_name ?? 'NIL' }}
                                            </td>
                                            <td colspan="5">Name and Address of the Employer</td>
                                            <td colspan="{{ ($colspan - 9)/2 }}">
                                                {{ $attendanceData[0]->emp_name ?? 'NIL' }},
                                                {{ $attendanceData[0]->branch_address ?? 'NIL' }} - {{ $attendanceData[0]->location_code ?? 'NIL' }},
                                                {{ $attendanceData[0]->state_name ?? 'NIL' }}
                                            </td>
                                        </tr>

                                        <!-- Month-Year Info -->
                                        <tr style="text-align: left;">
                                            <td colspan="5">Month and Year</td>
                                            <td colspan="{{ $colspan - 5 }}">
                                                {{ \Carbon\Carbon::parse($attendanceData[0]->monthly_start_date ?? now())->format('F-Y') }}
                                            </td>
                                        </tr>

                                        <!-- Legal Refs -->
                                        <tr><td>1</td><td colspan="{{ $colspan - 1 }}" style="text-align:left;">Forms I & II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958</td></tr>
                                        <tr><td>2</td><td colspan="{{ $colspan - 1 }}" style="text-align:left;">Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963</td></tr>
                                        <tr><td>3</td><td colspan="{{ $colspan - 1 }}" style="text-align:left;">Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974</td></tr>
                                        <tr><td>4</td><td colspan="{{ $colspan - 1 }}" style="text-align:left;">Form XIII of Rule 43; Forms XVII–XXII of Rule 46(2)(a), (c) and (d) of the Inter-State Migrant Workmen (Karnataka) Rules, 1981</td></tr>

                                        <!-- Column Headers -->
                                        <tr>
                                            <td rowspan="3">S.No</td>
                                            <td rowspan="3">E. Code</td>
                                            <td rowspan="3">Name of Employee</td>
                                            <td rowspan="3">Father/Husband Name</td>
                                            <td rowspan="3">Male/Female</td>
                                            <td rowspan="3">Designation/Dept.</td>
                                            <td rowspan="3">Date of Joining</td>
                                            <td rowspan="3">ESI No.</td>
                                            <td rowspan="3">PF No.</td>
                                            <td rowspan="3">Wages Fixed (Incl. VDA)</td>
                                            <td colspan="{{ count($dates) }}">Attendance<br>(mention suspension date if any)</td>
                                            <td rowspan="3">Payable Days</td>
                                            <td rowspan="3">Total OT Hours</td>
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
                                            $totalOtHours = 0;
                                            $totalPayableDays = 0;
                                        @endphp

                                        @foreach($attendanceData as $detail)
                                            @php
                                                $empId = $detail->employee_personal_id;
                                                $attData = $dailyAttendance[$empId] ?? collect();
                                                $attendanceByDate = $attData->keyBy(fn($a) => \Carbon\Carbon::parse($a->attendance_date)->format('d-m-Y'));
                                                $presentCount = $attData->where('attendance_status', 'P')->count();
                                                $otHours = $attData->sum('ot_hours') ?? 0;
                                                $wage = 0; // Since no salary data is available
                                                $totalWages += $wage;
                                                $totalOtHours += $otHours;
                                                $totalPayableDays += $presentCount;
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $detail->employee_id ?? 'NIL' }}</td>
                                                <td style="text-align:left;">{{ $detail->fullname ?? 'NIL' }}</td>
                                                <td style="text-align:left;">{{ $detail->father_name ?? 'NIL' }}</td>
                                                <td>{{ ucfirst($detail->gender ?? 'NIL') }}</td>
                                                <td>{{ $detail->designation_name ?? '-' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($detail->group_date_of_joining)->format('d M, Y') }}</td>
                                                <td>{{ $detail->esi_no ?? '-' }}</td>
                                                <td>{{ $detail->pf_no ?? '-' }}</td>
                                                <td>{{ $wage }}</td>

                                                @foreach ($dates as $date)
                                                    @php
                                                        $formatted = \Carbon\Carbon::parse($date)->format('d-m-Y');
                                                        $status = $attendanceByDate[$formatted]->attendance_status ?? '-';
                                                    @endphp
                                                    <td>{{ $status }}</td>
                                                @endforeach

                                                <td>{{ $presentCount }}</td>
                                                <td>{{ ceil($otHours) }}</td>
                                            </tr>
                                        @endforeach

                                        <!-- Totals Row -->
                                        <tr style="height: 80px;">
                                            <th colspan="9">Total</th>
                                            <td>{{ $totalWages }}</td>
                                            @foreach ($dates as $date)
                                                @php
                                                    $formatted = \Carbon\Carbon::parse($date)->format('Y-m-d');
                                                    $dailyCount = $dailyAttendanceData->where('attendance_date', $formatted)->where('attendance_status', 'P')->count();
                                                @endphp
                                                <th>{{ $dailyCount }}</th>
                                            @endforeach
                                            <th>{{ $totalPayableDays }}</th>
                                            <th>{{ ceil($totalOtHours) }}</th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div> <!-- /.table-responsive -->

                        </div> <!-- /.card-body -->
                    </div> <!-- /.card -->
                </div> <!-- /.col -->
            </div> <!-- /.row -->
        </div> <!-- /.container-fluid -->
    </div> <!-- /.content-page -->
</div> <!-- /.wrapper -->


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

                        @php $colspan = 12 + count($dates); @endphp

                        <br>

                        <!-- Form T Table -->
                        <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                <thead>
                                    <!-- Header Section -->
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
                                            @if(!empty($details))
                                                {{ $details[0]->branch_name ?? 'NIL' }},<br>
                                                {{ $details[0]->branch_address ?? 'NIL' }} - {{ $details[0]->location_code ?? 'NIL' }},
                                                {{ $details[0]->state_name ?? 'NIL' }}
                                            @endif
                                        </td>
                                        <td colspan="5">Name and Address of the Employer</td>
                                        <td colspan="{{ ($colspan - 9)/2 }}">
                                            @if(!empty($details))
                                                {{ $details[0]->emp_name ?? 'NIL' }},
                                                {{ $details[0]->branch_address ?? 'NIL' }} - {{ $details[0]->location_code ?? 'NIL' }},
                                                {{ $details[0]->state_name ?? 'NIL' }}
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Month-Year Info -->
                                    <tr style="text-align: left;">
                                        <td colspan="5">Month and Year</td>
                                        <td colspan="{{ $colspan - 5 }}">
                                            @if(!empty($details))
                                                {{ \Carbon\Carbon::parse($details[0]->monthly_start_date ?? now())->format('F-Y') }}
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- References -->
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
                                        $hasEmployees = false; // flag to check if at least one employee is displayed
                                    @endphp

                                    @forelse($details as $detail)
                                        @php
                                            $empId = $detail->employee_personal_id ?? null;
                                            
                                        @endphp

                                        @if($empId && !empty($dailyAttendance[$empId]))
                                            @php
                                                $hasEmployees = true;

                                                $attData = $dailyAttendance[$empId];
                                                $attendanceByDate = $attData->keyBy(fn($a) => \Carbon\Carbon::parse($a->attendance_date)->format('d-m-Y'));

                                                $wage = 0;
                                                if (isset($salaryData)) {
                                                    $salary = $salaryData->firstWhere('employee_id', $empId);
                                                    $wage = $salary->total_salary ?? 0;
                                                }

                                                $totalWages += $wage;
                                            @endphp

                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $detail->employee_id ?? 'NIL' }}</td>
                                                <td style="text-align:left;">{{ $detail->fullname ?? 'NIL' }}</td>
                                                <td style="text-align:left;">{{ $detail->father_name ?? 'NIL' }}</td>
                                                <td>{{ $detail->gender ? ucfirst($detail->gender) : 'NIL' }}</td>
                                                <td>{{ $detail->designation_name ?? 'NIL' }}</td>
                                                <td>{{ isset($detail->group_date_of_joining)
                                                        ? \Carbon\Carbon::parse($detail->group_date_of_joining)->format('d M, Y')
                                                        : 'NIL'
                                                    }}</td>
                                                <td>{{ $detail->esi_no ?: '-' }}</td>
                                                <td>{{ $detail->pf_no ?: '-' }}</td>
                                                <td>{{ $wage ?: 0 }}</td>

                                                @foreach ($dates as $date)
                                                    @php
                                                        $formatted = \Carbon\Carbon::parse($date)->format('d-m-Y');
                                                        $status = $attendanceByDate[$formatted]->attendance_status ?? 'NIL';
                                                    @endphp
                                                    <td>{{ $status }}</td>
                                                @endforeach

                                                <td>{{ $detail->noOfPayableDays ?: 'NIL' }}</td>
                                                <td>{{ $detail->ot_hours ? ceil($detail->ot_hours) : 'NIL' }}</td>
                                            </tr>
                                        @else
                                            {{-- Show NIL row if employee exists but has no attendance --}}
                                            <tr>
                                                @for($i = 0; $i < 12 + count($dates); $i++)
                                                    <td>NIL</td>
                                                @endfor
                                            </tr>
                                        @endif
                                    @empty
                                        {{-- No employees at all --}}
                                        <tr>
                                            @for($i = 0; $i < 12 + count($dates); $i++)
                                                <td>NIL</td>
                                            @endfor
                                        </tr>
                                    @endforelse

                                    @if($hasEmployees)
                                        <!-- Totals -->
                                        <tr style="height: 80px;">
                                            <th colspan="9">Total</th>
                                            <td>{{ $totalWages ?: 'NIL' }}</td>

                                            @foreach ($dates as $date)
                                                @php
                                                    $formattedDate = \Carbon\Carbon::parse($date)->format('d-m-Y');
                                                @endphp
                                                <th>{{ $dailyPCounts[$formattedDate] ?? 'NIL' }}</th>
                                            @endforeach

                                            <th>{{ $totalPayableDays ?: 'NIL' }}</th>
                                            <th>{{ $totalOtHours ? ceil($totalOtHours) : 'NIL' }}</th>
                                        </tr>
                                    @endif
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


<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-8">
                    <div class="card">
                    <div class="card-body">

                        <!-- Action Buttons -->
                        <div style="text-align: right; margin-top: 10px;">
                            @if(!isset($is_pdf))
                                <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">Generate PDF</a>
                            @endif
                        </div>

                        @php $colspan = 8 + count($dates); @endphp

                        <br>

                        <!-- Form T Table -->
                        <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                <thead>
                                    <!-- Header Section -->
                                    <tr>
                                        <th colspan="{{ $colspan }}" style="font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM V<br>
                                            MUSTER ROLL<br>
                                            <span style="font-size:14px;">
                                                [ Rule 26(5) of Punjab Minimum Wages Rules, 1950 ]
                                            </span>
                                        </th>
                                    </tr>
                                      <!-- Month-Year Info -->
                                    <tr style="text-align: left;">
                                        <td colspan="5">Name and Address of the Establishment</td>
                                        <td colspan="{{ $colspan - 5 }}">
                                           @if(!empty($details))
                                                {{ $details[0]->branch_name ?? 'NIL' }},<br>
                                                {{ $details[0]->branch_address ?? 'NIL' }} - {{ $details[0]->location_code ?? 'NIL' }},
                                                {{ $details[0]->state_name ?? 'NIL' }}
                                            @endif
                                        </td>
                                    </tr>



                                    <!-- Month-Year Info -->
                                    <tr style="text-align: left;">
                                        <td colspan="5">Wage Month</td>
                                        <td colspan="{{ $colspan - 5 }}">
                                            @if(!empty($details))
                                                {{ \Carbon\Carbon::parse($details[0]->monthly_start_date ?? now())->format('F-Y') }}
                                            @endif
                                        </td>
                                    </tr>

                                 
                                    <!-- Column Headers -->
                                    <tr>
                                        <td rowspan="3">S.No</td>
                                        <td rowspan="3">E. Code</td>
                                        <td rowspan="3">Name of Employee</td>
                                        <td rowspan="3">Father/Husband Name</td>
                                        <td rowspan="3">Sex</td>
                                        <td rowspan="3">Nature of Work</td>
                                        <td colspan="{{ count($dates) }}">Attendance</td>
                                        <td rowspan="3">Total </td>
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
                                                <td>{{ $detail->nature_of_work ?? 'NIL' }}</td>
                                                @foreach ($dates as $date)
                                                    @php
                                                        $formatted = \Carbon\Carbon::parse($date)->format('d-m-Y');
                                                        $status = $attendanceByDate[$formatted]->attendance_status ?? 'NIL';
                                                    @endphp
                                                    <td>{{ $status }}</td>
                                                @endforeach

                                                <td>{{ $detail->noOfPayableDays ?: 'NIL' }}</td>
                                                <td>{{ $detail->remarks ?? 'NIL' }}</td>

                                            </tr>
                                        @else
                                            {{-- Show NIL row if employee exists but has no attendance --}}
                                            <tr>
                                                @for($i = 0; $i < 8 + count($dates); $i++)
                                                    <td>NIL</td>
                                                @endfor
                                            </tr>
                                        @endif
                                    @empty
                                        {{-- No employees at all --}}
                                        <tr>
                                            @for($i = 0; $i < 8 + count($dates); $i++)
                                                <td>NIL</td>
                                            @endfor
                                        </tr>
                                    @endforelse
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

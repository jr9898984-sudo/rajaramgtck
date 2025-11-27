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

                            <br>

                                    @php
                                        $colspan = 8 + 31;   // 31 dates manually added
                                    @endphp

                                    <!-- Wage Register Table -->
                                    <div class="table-responsive">
                                        <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                            <thead>

                                                <!-- MAIN TITLE -->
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
                                                    {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }}, <br>
                                                    {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                                                </td>

                                                <td colspan="10">Register Number</td>
                                                <td colspan="8">
                                                    {{ isset($details[0]['reg_no']) ? $details[0]['reg_no'] : 'NIL' }}
                                                </td>

                                                <td colspan="7" style="text-align: center;">Working Hour</td>
                                                <td colspan="3">From</td>
                                                <td colspan="2">
                                                    {{ isset($details[0]['working_from_time']) ? $details[0]['working_from_time'] : 'NIL' }}
                                                </td>
                                                <td>To</td>
                                                <td>
                                                    {{ isset($details[0]['working_to_time']) ? $details[0]['working_to_time'] : 'NIL' }}
                                                </td>
                                                </tr>

                                                <!-- Month & Interval Time -->
                                                <tr style="text-align: left;">
                                                <td colspan="10">Month and Year</td>
                                                <td colspan="8">
                                                    {{ isset($details[0]['monthly_start_date']) 
                                                        ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') 
                                                        : 'NIL' }}
                                                </td>

                                                <td colspan="7" style="text-align: center;">Interval Time</td>
                                                <td colspan="3">From</td>
                                                <td colspan="2">
                                                    {{ isset($details[0]['interval_from_time']) ? $details[0]['interval_from_time'] : 'NIL' }}
                                                </td>
                                                <td>To</td>
                                                <td>
                                                    {{ isset($details[0]['interval_to_time']) ? $details[0]['interval_to_time'] : 'NIL' }}
                                                </td>
                                                </tr>


                                        <!-- Column Headers -->
                                        <tr>
                                            <td rowspan="3">SL.No</td>
                                            <td rowspan="3">Emp ID</td>
                                            <td rowspan="3">Employee Name</td>
                                            <td rowspan="3">Father/Husband Name</td>
                                            <td rowspan="3">Gender</td>
                                            <td rowspan="3">Designation</td>

                                            <td colspan="31">Attendance</td>

                                            <td rowspan="3">No. of Payable Days</td>
                                            <td rowspan="3">Remarks</td>
                                        </tr>

                                        <!-- DATE NUMBERS (1–31) -->
                                        <tr>
                                            @for($d = 1; $d <= 31; $d++)
                                                <td>{{ $d }}</td>
                                            @endfor
                                        </tr>

                                        <!-- DATE DAY NAMES -->
                                        <tr>
                                            @for($d = 1; $d <= 31; $d++)
                                                @php
                                                    $dayName = \Carbon\Carbon::create(2024, 1, $d)->format('D');
                                                @endphp
                                                <td>{{ $dayName }}</td>
                                            @endfor
                                        </tr>

                                    </thead>

                                    <tbody>
                                        @php
                                            $i = 1;
                                            $totalWages = 0;
                                        @endphp

                                        <!-- EMPLOYEE ROWS -->
                                        @foreach(isset($details) ? $details : [] as $detail)

                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $detail->employee_id ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ $detail->fullname ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ $detail->father_name ?? 'NIL' }}</td>
                                                <td>{{ isset($detail->gender) ? ucfirst($detail->gender) : 'NIL' }}</td>
                                                <td style="text-align: left;">{{ $detail->designation_name ?? '-' }}</td>

                                                <!-- MANUAL BLANK ATTENDANCE 31 DAYS -->
                                                @for($d = 1; $d <= 31; $d++)
                                                    <td>-</td>
                                                @endfor

                                                <td>{{ $detail->noOfPayableDays ?? 0 }}</td>
                                                <td>{{ $detail->remarks ?? 'NIL' }}</td>
                                            </tr>

                                        @endforeach

                                        <!-- TOTAL ROW -->
                                        <tr style="height: 80px;">
                                            <th colspan="6">Total</th>

                                            @for($d = 1; $d <= 31; $d++)
                                                <th>0</th>
                                            @endfor

                                            <th>{{ $totalPayableDays ?? 0 }}</th>
                                            <th>-</th>
                                        </tr>

                                    </tbody>
                                </table>
                            </div> <!-- Table Responsive -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

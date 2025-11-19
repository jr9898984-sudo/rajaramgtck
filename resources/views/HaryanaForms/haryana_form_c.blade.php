<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center; font-size: 14px;">
                                    <thead>
                                        <tr>
                                            <th colspan="22" style="font-weight: bold; font-size: 18px; padding: 10px;">
                                                FORM 'C'<br>
                                                REGISTER OF EMPLOYEES<br>
                                                <span style="font-size: 14px;">
                                                    [ See Rule 5 of the Punjab Shops and Commercial Establishments Rules, 1958 ]
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="22" class="text-left" style="padding: 10px;">
                                                Name of Establishment: 
                                                {{ $details[0]['company_name'] ?? 'Nil' }},
                                                {{ $details[0]['branch_address'] ?? 'Nil' }} - {{ $details[0]['location_code'] ?? 'Nil' }},
                                                {{ $details[0]['state_name'] ?? 'Nil' }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="22" class="text-left" style="padding: 10px;">
                                                Month and Year: 
                                                {{ isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') : 'Nil' }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="22" class="text-left" style="padding: 10px;">
                                                Nature of Work: {{ $details[0]['nature_of_work'] ?? 'Nil' }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="22" class="text-left" style="padding: 10px;">
                                                Whether employed on daily, monthly, contract or piece-rate wages, with rate:
                                            </th>
                                        </tr>

                                        <!-- Column headers -->
                                        <tr>
                                            <th rowspan="2">S.No</th>
                                            <th rowspan="2">Name</th>
                                            <th rowspan="2">Father/Husband</th>
                                            <th rowspan="2">Age</th>
                                            <th rowspan="2">Appointment</th>
                                            <th colspan="3">Spread Over</th>
                                            <th colspan="3">Interval for Rest & Meals</th>
                                            <th rowspan="2">Total Working Hours</th>
                                            <th colspan="3">Overtime</th>
                                            <th colspan="4">Leave</th>
                                            <th colspan="3">Signature of</th>
                                        </tr>
                                        <tr>
                                            <th>From</th><th>To</th><th>Total</th>
                                            <th>From</th><th>To</th><th>Total</th>
                                            <th>From</th><th>To</th><th>Total</th>
                                            <th>Remuneration</th><th>Duration</th>
                                            <th>Date of</th><th>Date of Grant</th><th>Remark</th>
                                            <th>Employer</th><th>Employee</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            use Carbon\Carbon;
                                            $totalOvertimeMinutes = 0;
                                            $totalLeaveCount = 0;
                                        @endphp

                                        @if(!empty($details))
                                            @foreach($details as $index => $item)
                                                @php
                                                    $shiftStart = !empty($item['shift_start_time']) ? Carbon::parse($item['shift_start_time']) : Carbon::parse('09:00:00');
                                                    $shiftEnd = !empty($item['shift_end_time']) ? Carbon::parse($item['shift_end_time']) : Carbon::parse('17:00:00');
                                                    $totalWorking = $shiftStart->diff($shiftEnd)->format('%H:%I:%S');

                                                    $otHours = $item['total_ot_hours_worked'] ?? '0 hours 0 minutes';
                                                    preg_match('/(\d+)\s*hours?/', $otHours, $h);
                                                    preg_match('/(\d+)\s*minutes?/', $otHours, $m);
                                                    $totalOvertimeMinutes += ($h[1] ?? 0) * 60 + ($m[1] ?? 0);

                                                    $totalLeaveCount += $item['leave_days_count'] ?? 0;
                                                @endphp

                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item['fullname'] ?? 'Nil' }}</td>
                                                    <td>{{ $item['father_name'] ?? 'Nil' }} / {{ $item['spouse_name'] ?? 'Nil' }}</td>
                                                    <td>{{ !empty($item['date_of_birth']) ? Carbon::parse($item['date_of_birth'])->age . ' yrs' : 'Nil' }}</td>
                                                    <td>{{ $item['group_date_of_joining'] ?? 'Nil' }}</td>

                                                    <td>{{ $shiftStart->format('h:i A') }}</td>
                                                    <td>{{ $shiftEnd->format('h:i A') }}</td>
                                                    <td>{{ $totalWorking }}</td>

                                                    <td>{{ $shiftStart->copy()->addHours(4)->format('h:i A') }}</td>
                                                    <td>{{ $shiftStart->copy()->addHours(5)->format('h:i A') }}</td>
                                                    <td>01:00:00</td>

                                                    <td>{{ $totalWorking }}</td>

                                                    <td>{{ $item['Ot_from_time'] ?? '00:00' }}</td>
                                                    <td>{{ $item['Ot_to_time'] ?? '00:00' }}</td>
                                                    <td>{{ $otHours }}</td>

                                                    <td>{{ $item['comp_off_remuneration'] ?? 'Nil' }}</td>
                                                    <td>{{ $item['comp_off_count'] ?? 'Nil' }}</td>

                                                    <td>
                                                        @if(!empty($item['comp_off_dates']) && is_array($item['comp_off_dates']))
                                                            @foreach($item['comp_off_dates'] as $date)
                                                                <div>{{ Carbon::parse($date)->format('F d, Y') }}</div>
                                                            @endforeach
                                                        @else Nil @endif
                                                    </td>

                                                    <td>
                                                        @if(!empty($item['comp_off_dates']) && is_array($item['comp_off_dates']))
                                                            @foreach($item['comp_off_dates'] as $date)
                                                                <div>{{ Carbon::parse($date)->format('F d, Y') }}</div>
                                                            @endforeach
                                                        @else Nil @endif
                                                    </td>

                                                    <td>{{ $item['REMARKS'] ?? 'Nil' }}</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            @endforeach
                                        @else
                                            @for($i=1;$i<=1;$i++)
                                                <tr>
                                                    @for($j=0;$j<22;$j++)
                                                        <td>Nil</td>
                                                    @endfor
                                                </tr>
                                            @endfor
                                        @endif

                                        <!-- Summary Rows -->
                                        @php
                                            $totalHours = intdiv($totalOvertimeMinutes, 60);
                                            $totalMinutes = $totalOvertimeMinutes % 60;
                                        @endphp

                                        <tr>
                                            <td colspan="22" class="text-left">
                                                1. Total hours of over-time employment during the month: {{ $totalHours }} hours {{ $totalMinutes }} minutes
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="22" class="text-left">
                                                2. Leave availed during the month: {{ $totalLeaveCount }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="22" class="text-left">
                                                Note: If an employee has worked with a previous employer, the hours worked with him may be shown in the ‘Remarks’ column.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div> <!-- .table-responsive -->
                        </div> <!-- .card-body -->
                    </div> <!-- .card -->
                </div> <!-- .col-sm-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </div> <!-- .content-page -->
</div> <!-- .wrapper -->

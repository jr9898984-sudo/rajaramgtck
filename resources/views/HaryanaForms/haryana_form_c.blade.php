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
                                            <th colspan="24" style="font-weight: bold; font-size: 18px; padding: 10px;">
                                                FORM 'C'<br>
                                                REGISTER OF EMPLOYEES<br>
                                                <span style="font-size: 14px;">
                                                    (Rule 5 of the Punjab Shops and Commercial Establishments Rules, 1958)
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Name of Establishment</th>
                                            <th colspan="19" style="text-align: left; font-weight: bold; padding: 10px;">
                                                @if (isset($details) && count($details) > 0)
                                                    {{ $details[0]['company_name'] ?? 'Nil' }},<br>
                                                    {{ $details[0]['branch_address'] ?? 'Nil' }} - {{ $details[0]['location_code'] ?? 'Nil' }},
                                                    {{ $details[0]['state_name'] ?? 'Nil' }}
                                                @endif
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Month and Year</th>
                                            <th colspan="19" style="text-align: left; padding: 10px;">
                                                @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? '')->format('F-Y') }}
                                                @endif
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Nature of Work</th>
                                            <th colspan="19" style="text-align: left; padding: 10px;">
                                                @if (isset($details) && count($details) > 0)
                                                    {{ $details[0]['nature_of_work'] ?? 'Nil' }}
                                                @endif
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">
                                                Whether employed on daily, monthly, contract or piece-rate wages, with rate
                                            </th>
                                            <th colspan="19" style="text-align: left; padding: 10px;">NIL</th>
                                        </tr>
                                        <!-- Column headers -->
                                        <tr>
                                            <th rowspan="3">S.No</th>
                                            <th rowspan="3">Name</th>
                                            <th rowspan="3">Father/Husband</th>
                                            <th rowspan="3">Age</th>
                                            <th rowspan="3">Appointment</th>

                                            <th colspan="3">Spread Over</th>
                                            <th colspan="3">Interval for Rest & Meals</th>
                                            <th colspan="3">Total Working Hours</th>
                                            <th colspan="3">Overtime</th>
                                            <th colspan="4">Leave</th>
                                            <th colspan="3">Signature of</th>
                                        </tr>


                                        

                                       <tr>
                                            <th colspan="19" style="text-align: left; ">Date</th>
                                           
                                        </tr> 

                                        <tr>
                                            <th>From</th>
                                            <th>To</th>
                                            <th>Total</th>

                                            <th>From</th>
                                            <th>To</th>
                                            <th>Total</th>

                                            <th colspan="3"></th>


                                            <th>From</th>
                                            <th>To</th>
                                            <th>Total</th>

                                            <th>Remuneration</th>
                                            <th>Duration</th>

                                            <th>Date of</th>
                                            <th>Date of Grant</th>
                                            <th>Remark</th>
                                            <th>Employer</th>
                                            <th>Employee</th>
                                        </tr>


                                        
                                        
                                        
                                    </thead>

                                                                
                                    <tbody>
                                        @php
                                            use Carbon\Carbon;

                                            $totalOvertimeMinutes = 0;
                                            $employeesWithOvertime = 0;
                                        @endphp

                                        @if (isset($details) && !empty($details))
                                            @foreach ($details as $index => $item)
                                                @php
                                                $startTime = !empty($item['shift_start_time']) ? Carbon::parse($item['shift_start_time']) : Carbon::parse('09:00:00');
                                                $endTime = !empty($item['shift_end_time']) ? Carbon::parse($item['shift_end_time']) : Carbon::parse('17:00:00');

                                                    $overtimeStartTime = null;
                                                    $overtimeEndTime = null;
                                                    $overtimeHours = 0;
                                                    $overtimeMinutes = 0;

                                                    if ($startTime && $endTime) {
                                                        $durationInMinutes = $startTime->diffInMinutes($endTime);
                                                        $standardShiftMinutes = 8 * 60;

                                                        if ($durationInMinutes > $standardShiftMinutes) {
                                                            $employeesWithOvertime++;
                                                            $overtimeMinutes = $durationInMinutes - $standardShiftMinutes;
                                                            $totalOvertimeMinutes += $overtimeMinutes;

                                                            $overtimeHours = intdiv($overtimeMinutes, 60);
                                                            $overtimeMinutes = $overtimeMinutes % 60;

                                                            $overtimeStartTime = $startTime->copy()->addHours(8)->format('h:i A');
                                                            $overtimeEndTime = $endTime->format('h:i A');
                                                        }
                                                    }
                                                @endphp

                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td style="text-align: center;">{{ $item['fullname'] ?? 'Nil' }}</td>
                                                    <td style="text-align: center;">{{ $item['father_name'] ?? 'Nil' }}</td>
                                                    <td style="text-align: center;">{{ !empty($item['date_of_birth']) ? Carbon::parse($item['date_of_birth'])->age . ' years' : 'Nil' }}</td>
                                                    <td style="text-align: center;">{{ $item['group_date_of_joining'] ?? 'Nil' }}</td>
                                                    <td style="text-align: center;">{{ $startTime ? $startTime->format('h:i A') : '00:00:00' }}</td>
                                                    <td style="text-align: center;">{{ $endTime ? $endTime->format('h:i A') : '00:00:00' }}</td>
                                                    <td style="text-align: center;">
                                                        @if ($startTime && $endTime)
                                                            {{ $totalspover  = $endTime->diff($startTime)->format('%H:%I:%S') }}
                                                        @else
                                                            00:00:00
                                                        @endif
                                                    </td>
                                                    <td style="text-align: center;">{{ $startTime ? $startTime->copy()->addHours(4)->format('h:i A') : '00:00:00' }}</td>
                                                    <td style="text-align: center;">{{ $startTime ? $startTime->copy()->addHours(5)->format('h:i A') : '00:00:00' }}</td>
                                                    <td style="text-align: center;">{{ $startTime && $endTime ? '01:00:00' : '00:00:00' }}</td>
                                                    <td colspan="3" style="text-align: center;">
                                                        @if ($startTime && $endTime)
                                                            @php
                                                                $totalWithBreak = \Carbon\Carbon::parse($totalspover)->addHour()->format('H:i:s');
                                                            @endphp
                                                            {{ $totalWithBreak }}
                                                        @else
                                                            00:00:00
                                                        @endif
                                                    </td>


                                                    <td style="text-align: center;">{{ $overtimeStartTime ?? '00:00:00' }}</td>
                                                    <td style="text-align: center;">{{ $overtimeEndTime ?? '00:00:00' }}</td>
                                                    <td style="text-align: center;">
                                                        @if (!empty($overtimeStartTime))
                                                            {{ $overtimeHours }} hours {{ $overtimeMinutes }} minutes
                                                        @else
                                                            0 hours 0 minutes
                                                        @endif
                                                    </td>
                                                    <td style="text-align: center;">NULL</td>
                                                    <td style="text-align: center;">NULL</td>
                                                    <td style="text-align: center;">NULL</td>
                                                    <td style="text-align: center;">NULL</td>
                                                    <td style="text-align: center;"></td>
                                                    <td style="text-align: center;"></td>
                                                    <td style="text-align: center;"></td>
                                                </tr>
                                            @endforeach
                                        @endif

                                        @php
                                            $totalOvertimeHours = intdiv($totalOvertimeMinutes, 60);
                                            $remainingMinutes = $totalOvertimeMinutes % 60;
                                        @endphp

                                        <tr>
                                            <td></td>
                                            <td colspan="7" style="text-align: left;">
                                                1. Total hours of over-time employment during the month
                                            </td>
                                            <td colspan="16" style="text-align: left;">
                                                {{ $totalOvertimeHours }} hours {{ $remainingMinutes }} minutes
                                            </td>
                                        </tr>

                                        <tr>
                                            <td></td>
                                            <td colspan="7" style="text-align: left;">2. Leave availed during the month</td>
                                            <td colspan="16" style="text-align: left;">
                                                {{ isset($totalLeaveCount) && !empty($totalLeaveCount) ? $totalLeaveCount : 'NULL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td></td>
                                            <th colspan="23" style="text-align: left;">
                                                Note: If an employee has worked with a previous employer,
                                                the hours worked with him may be shown in the ‘Remarks’ column.
                                            </th>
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

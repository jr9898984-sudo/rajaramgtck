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
                                            <th colspan="22" style="text-align: left; padding: 10px;">Name of Establishment:</th>
                                                @if (isset($details) && count($details) > 0)
                                                    {{ $details[0]['company_name'] ?? 'Nil' }},<br>
                                                    {{ $details[0]['branch_address'] ?? 'Nil' }} - {{ $details[0]['location_code'] ?? 'Nil' }},
                                                    {{ $details[0]['state_name'] ?? 'Nil' }}
                                                @endif
                                        </tr>
                                        <tr>
                                            <th colspan="22" style="text-align: left; padding: 10px;">Month and Year:</th>
                                                @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? '')->format('F-Y') }}
                                                @endif
                                        </tr>
                                        <tr>
                                            <th colspan="22" style="text-align: left; padding: 10px;">Nature of Work:</th>
                                                @if (isset($details) && count($details) > 0)
                                                    {{ $details[0]['nature_of_work'] ?? 'Nil' }}
                                                @endif
                                        </tr>
                                        <tr>
                                            <th colspan="22" style="text-align: left; padding: 10px;">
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
                                            <th>From</th>
                                            <th>To</th>
                                            <th>Total</th>

                                            <th>From</th>
                                            <th>To</th>
                                            <th>Total</th>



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


                                        
                                                        @for ($i = 1; $i <=10; $i++)
                                            <tr>
                                                <td>{{ $i }}</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>

                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                              
                                                

                                            </tr>
                                            @endfor


                                            @php
                                                use Carbon\Carbon;
                                                use Carbon\CarbonInterval;

                                                $totalOvertimeMinutes = 0;
                                                $employeesWithOvertime = 0;
                                            @endphp

                                            @if (isset($details) && !empty($details))
                                                @foreach ($details as $index => $item)
                                                    @php
                                                        $startTime = !empty($item['shift_start_time']) ? Carbon::parse($item['shift_start_time']) : Carbon::parse('09:00:00');
                                                        $endTime = !empty($item['shift_end_time']) ? Carbon::parse($item['shift_end_time']) : Carbon::parse('17:00:00');

                                                        $overtimeStartTime = $item['Ot_from_time'] ?? null;
                                                        $overtimeEndTime = $item['Ot_to_time'] ?? null;

                                                        $total_ot_hours_worked = $item['total_ot_hours_worked'] ?? null;

                                                        // Count employees with OT
                                                        if (!empty($total_ot_hours_worked)) {
                                                            $employeesWithOvertime++;

                                                            // Extract hours and minutes from the OT field
                                                            preg_match('/(\d+)\s*hours?/', $total_ot_hours_worked, $hours);
                                                            preg_match('/(\d+)\s*minutes?/', $total_ot_hours_worked, $minutes);

                                                            // Add to total overtime minutes
                                                            $totalOvertimeMinutes += ($hours[1] ?? 0) * 60 + ($minutes[1] ?? 0);
                                                        }
                                                    @endphp

                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td style="text-align: center;">{{ $item['fullname'] ?? 'Nil' }}</td>
                                                        <td style="text-align: center;">{{ $item['father_name'] ?? 'Nil' }} / {{ $item['spouse_name'] ?? 'Nil' }}</td>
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
                                                            @if (!empty($total_ot_hours_worked))
                                                                {{ $total_ot_hours_worked }}
                                                            @else
                                                                0 hours 0 minutes
                                                            @endif
                                                        </td>

                                                        <td style="text-align: center;">  {{ $item['comp_off_remuneration'] ?? ($item['comp_off_remuneration'] ?? 'Nil') }}</td>
                                                        <td style="text-align: center;">  {{ $item['comp_off_count'] ?? ($item['comp_off_count'] ?? 'Nil') }}</td>
                                                        <td style="text-align: center;">
                                                            @if (!empty($item['comp_off_dates']) && is_array($item['comp_off_dates']))
                                                                @foreach ($item['comp_off_dates'] as $date)
                                                                <div>{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</div>
                                                                @endforeach
                                                            @else
                                                                Nil
                                                            @endif
                                                        </td>

                                                        <td style="text-align: center;">
                                                            @if (!empty($item['comp_off_dates']) && is_array($item['comp_off_dates']))
                                                                @foreach ($item['comp_off_dates'] as $date)
                                                                <div>{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</div>
                                                                @endforeach
                                                            @else
                                                                Nil
                                                            @endif
                                                        </td>

                                                        <td style="text-align: center;">  {{ $item['REMARKS'] ?? ($item['REMARKS'] ?? 'Nil') }}</td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;"></td>
                                                    </tr>
                                                @endforeach
                                            @endif

                                            {{-- Summary Rows --}}
                                            <tr>
                                                <td></td>
                                                <td colspan="5" style="text-align: left;">
                                                    1. Total hours of over-time employment during the month:
                                                </td>
                                                <td colspan="16" style="text-align: left;">
                                                
                                                    {{ isset($calculateTotalOvertime) && !empty($calculateTotalOvertime) ? $calculateTotalOvertime : 'NULL' }}

                                                </td>
                                            </tr>

                                            <tr>
                                                <td></td>
                                                <td colspan="5" style="text-align: left;">2. Leave availed during the month:</td>
                                                <td colspan="16" style="text-align: left;">
                                                    {{ isset($totalLeaveCount) && !empty($totalLeaveCount) ? $totalLeaveCount : 'NULL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td></td>
                                                <th colspan="21" style="text-align: left;">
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

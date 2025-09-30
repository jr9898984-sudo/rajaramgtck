<style>
    .page-break {
        page-break-after: always;
    }
</style>
@php
    $i = 0;
@endphp
@foreach ($details as $key => $detaill)
    <div class="wrapper">
        <div class="content-page">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Wage Register Table -->
                                <div class="table-responsive">
                                    <table border="1" style="border-collapse: collapse; width: 100%; font-size: 12px;">
                                        <thead>
                                            <tr>
                                                <th colspan="16"
                                                    style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                    FORM H <br>&nbsp; (See Rule 9) <br>
                                                    <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                                        The Karnataka Shops and Commercial Establishments Rules, 1963 <br>
                                                        Leave with wage Book
                                                    </span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">Name and address of the Establishment</td>
                                                <th colspan="12" style="text-align: left;">
                                                    @if (isset($details) && count($details) > 0)
                                                        {{ isset($details[$key]['branch_name']) ? $details[$key]['branch_name'] : 'Nill' }},
                                                        <br>
                                                        {{ isset($details[$key]['branch_address']) ? $details[$key]['branch_address'] : 'Nill' }}
                                                        -
                                                        {{ isset($details[$key]['location_code']) ? $details[$key]['location_code'] : 'Nill' }},
                                                        {{ isset($details[$key]['state_name']) ? $details[$key]['state_name'] : 'Nill' }}
                                                    @endif

                                                </th>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">1. Sl. No. in the register of adult /
                                                    young person</td>
                                                <td colspan="4" class="text-left"> @if (isset($details) && count($details))
                                                    {{ isset($details[$key]['employee_id']) ? $details[$key]['employee_id'] : 'Nill' }}
                                                    <br>
                                                @endif
                                                </td>
                                                <td colspan="3" class="text-left">3. Name of the person</td>
                                                <td colspan="5" class="text-left"> @if (isset($details[$key]['fullname']))
                                                    {{ isset($details[$key]['fullname']) ? $details[$key]['fullname'] : 'Nill' }}
                                                @else
                                                        Nill
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">2. Date of entry into service</td>
                                                <td colspan="4" class="text-left">
                                                    @if (isset($details[0]['group_date_of_joining']))
                                                        {{ isset($details[$key]['group_date_of_joining']) ? \Carbon\Carbon::parse($details[$key]['group_date_of_joining'])->format('d M Y') : 'Nill' }}
                                                    @else
                                                        Nill
                                                    @endif

                                                </td>
                                                <td colspan="3" class="text-left">4. Father's / Husband's name</td>
                                                <td colspan="5" class="text-left">@if (isset($details[$key]['father_name']))
                                                    {{ isset($details[$key]['father_name']) ? $details[$key]['father_name'] : 'Nill' }}
                                                @else
                                                        Nill
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="13" style="text-align: center;">PART-I Earned Leave</td>
                                                <td colspan="3" style="text-align: center;">PART-II Sick / Accident Leave
                                                    (with pay)</td>
                                            </tr>


                                        </thead>
                                        <tbody>
                                            <tr style="text-align: center;">
                                                <td rowspan="2">S.No</td>
                                                <td colspan="3">No. of days worked for the year</td>
                                                <td rowspan="2">Leave earned</td>
                                                <td rowspan="2">Leave at credit (including balance, if any, on return from
                                                    leave on last occasion)</td>
                                                <td rowspan="2">Date of leave availed</td>
                                                <td rowspan="2">No. of days</td>
                                                <td rowspan="2">Earned Leave</td>
                                                <td rowspan="2">Balance on return from leave</td>
                                                <td rowspan="2">Date on which wages for leave paid and amount paid</td>
                                                <td rowspan="2">Year</td>
                                                <td rowspan="2">of Credit</td>
                                                <td rowspan="2">Date of leave availed</td>
                                                <td rowspan="2">Balance at the end of the year</td>
                                                <td rowspan="2">Remarks</td>
                                            </tr>
                                            <tr style="text-align: center;">
                                                <td>From</td>
                                                <td>To</td>
                                                <td>Total days worked</td>
                                            </tr>

                                            <tr style="text-align: center;">
                                                @for ($i = 1; $i <= 16; $i++)
                                                    <td>[{{ $i }}]</td>
                                                @endfor
                                            </tr>

                                            @php
                                                $totalWorkedDaysSum = 0;
                                                $totalPLDaysSum = 0;
                                                $totalLeaveEarnedSum = 0;
                                                $leaveBalancedSum = 0;
                                                $previousBalancedLeaves = 0;
                                                $remainingSLCL = 0;
                                                $groupCount = isset($detaill['attendance_records']) ? count($detaill['attendance_records']) + 1 : 1;
                                            @endphp

                                            @if(isset($detaill['attendance_records']) && !empty($detaill['attendance_records']))
                                                @php
                                                    $totalPl = 0;
                                                    $totalSL = 0;
                                                    $totalPlBlanced = 0;
                                                    $totalSLBlanced = 0;
                                                    $totalPlBalnacedBeforeMonth = 0;
                                                @endphp
                                                @foreach($detaill['attendance_records'] as $index => $detail)

                                                    @php

                                                        $totalLeaveEarnedSum = $totalLeaveEarnedSum + $detail['earned_credited'];
                                                        $totalPLDaysSum = $totalPLDaysSum + $detail['pl_count'];
                                                        $totalPlBalnacedBeforeMonth = $totalPlBlanced;
                                                        $monthly_start_date = isset($detail['monthly_start_date']) ? \Carbon\Carbon::parse($detail['monthly_start_date']) : null;
                                                        $monthly_end_date = isset($detail['monthly_end_date']) ? \Carbon\Carbon::parse($detail['monthly_end_date']) : null;
                                                        $daysInMonth = $monthly_start_date ? $monthly_start_date->daysInMonth : 0;
                                                        $totalPlBlanced = $totalPlBlanced + $detail['earned_credited'] - $detail['pl_count'];
                                                        $totalSLBlanced = $totalSLBlanced + $detail['casual_credited'] - $detail['sl_count'];
                                                    @endphp
                                                    <tr style="text-align: center;">
                                                        <td>{{ $index + 1 }}</td>
                                                        <td style="width:10%;">
                                                            {{ $monthly_start_date ? $monthly_start_date->format('d-m-Y') : '-' }}
                                                        </td>
                                                        <td style="width:10%;">
                                                            {{ $monthly_end_date ? $monthly_end_date->format('d-m-Y') : '-' }}</td>
                                                        <td>{{ $daysInMonth }}</td>
                                                        <td>{{ number_format($detail['earned_credited'], 1) }}</td>
                                                        <td>{{ number_format($totalPlBalnacedBeforeMonth, 1) }}</td>
                                                        <td style="width:14%;">{{$detail['pl_dates'] }}</td>
                                                        <td>{{ $detail['pl_count'] }}</td>
                                                        <td>{{ number_format($detail['earned_credited'], 1) }}</td>
                                                        <td>{{ number_format($totalPlBlanced, 1) }}</td>

                                                        @if($index % 12 == 0)
                                                            <td rowspan="{{ $groupCount }}">Leave wages paid along with salary</td>
                                                            <td rowspan="{{ $groupCount }}">
                                                                {{ $monthly_start_date ? $monthly_start_date->format('Y') : '-' }}</td>
                                                            <td rowspan="{{ $groupCount }}">12</td>
                                                        @endif

                                                        <td>{{ $detail['sl_dates'] }}</td>
                                                        <td>{{ $totalSLBlanced }}</td>
                                                        <td></td>
                                                    </tr>
                                                @endforeach

                                                {{-- Totals Row --}}
                                                <tr style="text-align: center;">
                                                    <td colspan="4">Total</td>
                                                    <td>{{ number_format($totalLeaveEarnedSum, 1) }}</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>{{ number_format($totalPLDaysSum, 1) }}</td>
                                                    <td>{{ number_format($totalLeaveEarnedSum, 1) }}</td>
                                                    <td>{{ number_format($totalPlBlanced, 1) }}</td>


                                                    <td></td>
                                                    <td>{{ number_format($totalSLBlanced, 1) }}</td>
                                                    <td></td>

                                                </tr>

                                            @else
                                                <tr>
                                                    @for($i = 0; $i < 16; $i++)
                                                        <td>NIL</td>
                                                    @endfor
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
    </div>
    <div class="page-break"></div>
@endforeach
<!-- Wrapper -->

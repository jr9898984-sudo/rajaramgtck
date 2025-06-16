<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Leave Register Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <tr>
                                            <th colspan="16" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    FORM I <br>[See Rule 14] <br>
                                                    Register of Leave <br>
                                                    Delhi Shops and Establishments Rules, 1954
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-left">Name and address of the Establishment</td>
                                            <th colspan="12" class="text-left">
                                                ABC Pvt Ltd,<br>
                                                123 Main Road, Karol Bagh - 110005,<br>
                                                Delhi
                                            </th>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-left">Employee ID</td>
                                            <td colspan="4" class="text-left">EMP12345</td>
                                            <td colspan="3" class="text-left">Employee Name</td>
                                            <td colspan="5" class="text-left">Ravi Kumar</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-left">Date of Employment</td>
                                            <td colspan="4" class="text-left">01 Jan 2022</td>
                                            <td colspan="3" class="text-left">Father's Name</td>
                                            <td colspan="5" class="text-left">Sh. Mahesh Kumar</td>
                                        </tr>
                                        <tr>
                                            <td colspan="13" class="center-align">PART-I - Casual or Sickness Leave</td>
                                            <td colspan="3" class="center-align">PART-II - Privilege Leave</td>
                                        </tr>
                                        <tr>
                                            <td rowspan="2">S.No</td>
                                            <td rowspan="2">Start Date</td>
                                            <td rowspan="2">End Date</td>
                                            <td rowspan="2">Days Worked</td>
                                            <td rowspan="2">Leave Earned</td>
                                            <td rowspan="2">Leave At Credit</td>
                                            <td rowspan="2">PL Availed</td>
                                            <td rowspan="2">Total PL</td>
                                            <td rowspan="2">Earned</td>
                                            <td rowspan="2">Balance</td>
                                            <td rowspan="2">Wages Paid</td>
                                            <td rowspan="2">Year</td>
                                            <td rowspan="2">Months</td>
                                            <td rowspan="2">SL/CL Availed</td>
                                            <td rowspan="2">SL/CL Balance</td>
                                            <td rowspan="2">Remarks</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                      @if(!empty($employeeLeaveDetails) && is_iterable($employeeLeaveDetails))
                                            @foreach($employeeLeaveDetails as $index => $detail)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ !empty($detail['monthly_start_date']) ? \Carbon\Carbon::parse($detail['monthly_start_date'])->format('d-m-Y') : '-' }}</td>
                                                    <td>{{ !empty($detail['monthly_end_date']) ? \Carbon\Carbon::parse($detail['monthly_end_date'])->format('d-m-Y') : '-' }}</td>
                                                    <td>{{ number_format($detail['totalDaysWorked'] ?? 0, 1) }}</td>
                                                    <td>{{ number_format($detail['leaveEarned'] ?? 0, 1) }}</td>
                                                    <td>{{ number_format(min(45, $detail['leaveAtCredit'] ?? 0), 1) }}</td>
                                                    <td>{{ implode(', ', $detail['plDays'] ?? []) }}</td>
                                                    <td>{{ $detail['totalPLDays'] ?? 0 }}</td>
                                                    <td>{{ number_format($detail['leaveEarned'] ?? 0, 1) }}</td>
                                                    <td>{{ number_format($detail['balancedLeaves'] ?? 0, 1) }}</td>
                                                    <td>
                                                        @if($index % 12 == 0)
                                                            Leave wages paid along with salary
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($index % 12 == 0 && !empty($detail['monthly_start_date']))
                                                            {{ \Carbon\Carbon::parse($detail['monthly_start_date'])->format('Y') }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($index % 12 == 0)
                                                            12
                                                        @endif
                                                    </td>
                                                    <td>{{ implode(', ', $detail['leaveDays'] ?? []) }}</td>
                                                    <td>{{ number_format($detail['remainingSLCL'] ?? 0, 1) }}</td>
                                                    <td></td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="16" class="text-center">No leave details available.</td>
                                            </tr>
                                        @endif


                                        <tr>
                                            <td colspan="4" class="text-end fw-bold">Total</td>
                                            <td>{{ $totalLeaveEarnedSum ?? 0 }}</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>{{ $totalPLDaysSum ?? 0 }}</td>
                                            <td>{{ $totalLeaveEarnedSum ?? 0 }}</td>
                                            <td>{{ $balancedLeaves ?? 0 }}</td>
                                            <td colspan="2">-</td>
                                            <td>-</td>
                                            <td>{{ $remainingSLCL ?? 0 }}</td>
                                            <td colspan="2">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Page Break -->
<div class="page-break"></div>

<!-- Styles -->
<style>
    .center-align {
        text-align: center;
        vertical-align: middle;
    }

    .text-left {
        text-align: left;
    }

    .page-break {
        page-break-after: always;
    }
</style>

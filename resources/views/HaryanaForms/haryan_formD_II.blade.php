<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">

                           

                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <!-- Title -->
                                        <tr>
                                            <th colspan="23" style="font-weight:bold; font-size:18px; line-height:1.5;">
                                                FORM D<br>
                                                REGISTER OF WAGES OF EMPLOYEES<br>
                                                <span style=" font-size:14px;">  [ Rule 5 of Haryana Shops and Commercial Establishments Rules, 1958 ]  </span>
                                               
                                            </th>
                                        </tr>
                                        <!-- Establishment Info -->
                                        <tr style="text-align:left;">
                                            <td colspan="7">Name and Address of the Establishment</td>
                                            <td colspan="16" style="font-weight:bold;">
                                                @if(isset($details) && isset($details[0]))
                                                    {{ $details[0]['branch_name'] ?? '' }}, <br>
                                                    {{ $details[0]['branch_address'] ?? '' }} - 
                                                    {{ $details[0]['location_code'] ?? '' }}, 
                                                    {{ $details[0]['state_name'] ?? '' }}
                                                @else
                                                    NIL
                                                @endif
                                            </td>
                                        </tr>
                                        <!-- Wage Period -->
                                        <tr style="text-align:left;">
                                            <td colspan="7">Wage period</td>
                                            <td colspan="16">
                                                @if(isset($details) && isset($details[0]['monthly_start_date']))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') }}
                                                @else
                                                    NIL
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Column Headings -->
                                        <tr>
                                            <th rowspan="3">S.No</th>
                                            <th rowspan="3">Emp Code</th>
                                            <th rowspan="3">Name of the Employee</th>
                                            <th rowspan="3">Father's / Husband's Name</th>
                                            <th rowspan="3">Wage Fixed</th>
                                            <th rowspan="3">Arrear from last month</th>

                                            <th colspan="5">Wages earned during the month</th>

                                            <th rowspan="3">Gross Wages</th>
                                            <th rowspan="3">Deductions as shown in Register E</th>

                                            <th colspan="4" rowspan="2">Other Deductions</th> <!-- EPF, ESI, LWF, Other -->
                                            
                                            <th rowspan="3">Total Deduction</th>
                                            <th rowspan="3">"Advance Made on (Date)</th>
                                            <th rowspan="3"> Payment Made (Net Pay)</th>
                                            <th rowspan="3">Signature of Employee</th>
                                            <th rowspan="3">Signature of Employer</th>
                                            <th rowspan="3">Remarks</th>
                                        </tr>

                                        <tr>
                                            <th colspan="4">Ordinary</th>
                                            <th rowspan="2">Overtime</th>
                                            <!-- EPF, ESI, LWF, Other appear under Other Deductions automatically -->
                                        </tr>

                                        <tr>
                                            <th>Basic</th>
                                            <th>HRA</th>
                                            <th>Conveyance</th>
                                            <th>Other Allowances</th>

                                            <th>EPF</th>
                                            <th>ESI</th>
                                            <th>LWF</th>
                                            <th>Other Deductions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @php
                                            $details = $details ?? [];
                                            $hasEmployees = false;
                                        @endphp

                                        @forelse ($details as $index => $item)
                                            @if(!empty($item['employee_ids']))
                                                @php $hasEmployees = true; @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item['employee_ids'] ?? 'Nil' }}</td>
                                                    <td style="text-align:left;">{{ $item['fullname'] ?? 'Nil' }}</td>
                                                    <td>{{ $item['father_name'] ?? $item['husband_name'] ?? 'Nil' }}</td>
                                                    <td>{{ (int) round($item['BASIC'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['DA_VDA'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['H_R_A'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['CONV'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['MED_ALLOW'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['OT'] ?? 0) }}</td>

                                                    <td>{{ (int) round($item['EARNED_WAGES_TOTAL'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['REGISTER_E_DEDUCTION'] ?? 0) }}</td>

                                                    <td>{{ (int) round($item['EPF'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['ESI'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['LWF'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['PT'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['OTHER_DEDUCTIONS'] ?? 0) }}</td>

                                                    <td>{{ (int) round($item['DEDUCTIONS_TOTAL'] ?? 0) }}</td>
                                                    <td>{{ $item['ADVANCE_DATE'] ?? 'Nil' }}</td>
                                                    <td>{{ (int) round($item['NET_PAYABLE'] ?? 0) }}</td>
                                                    <td>{{ $item['SIGN_EMPLOYEE'] ?? 'Nil' }}</td>
                                                    <td>{{ $item['SIGN_EMPLOYER'] ?? 'Nil' }}</td>
                                                    <td>{{ $item['REMARKS'] ?? '' }}</td>
                                                </tr>
                                            @endif
                                        @empty
                                            <!-- No Employee Row: 23 separate cells with NIL -->
                                            <tr>
                                                @for ($i = 0; $i < 23; $i++)
                                                    <td style="text-align:center;">NIL</td>
                                                @endfor
                                            </tr>
                                        @endforelse

                                        <!-- Totals Row -->
                                        @if($hasEmployees)
                                            <tr style="font-weight:bold;">
                                                <td colspan="6">Total</td>
                                                <td>{{ $details->sum(fn($d) => $d['BASIC'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['DA_VDA'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['H_R_A'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['CONV'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['MED_ALLOW'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['OT'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['EARNED_WAGES_TOTAL'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['REGISTER_E_DEDUCTION'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['EPF'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['ESI'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['LWF'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['PT'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['OTHER_DEDUCTIONS'] ?? 0) }}</td>
                                                <td>{{ $details->sum(fn($d) => $d['DEDUCTIONS_TOTAL'] ?? 0) }}</td>
                                                <td>-</td>
                                                <td>{{ $details->sum(fn($d) => $d['NET_PAYABLE'] ?? 0) }}</td>
                                                <td colspan="2"></td>
                                            </tr>
                                        @endif

                                       
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    table, th, td {
        border: 1px solid black;
    }
    th, td {
        padding: 5px;
    }           
</style>

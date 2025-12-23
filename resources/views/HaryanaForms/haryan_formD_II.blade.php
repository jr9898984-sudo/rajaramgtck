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
                                        <tr>
                                            <th colspan="23" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    FORM D<br>
                                                    REGISTER OF WAGES OF EMPLOYEES<br>
                                                    <span style=" font-size:14px;">  [ Rule 5 of Haryana Shops and Commercial Establishments Rules, 1958 ]  </span>
                                                    </div>
                                            </th>
                                        </tr>
                                      

                                     <tr>
                                        <td colspan="5" style="text-align: left;">Name and Address of the Establishment</td>
                                        <td colspan="18" style="text-align: left;">
                                           @if (isset($details) && isset($details[0]))
                                                {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : '' }}, <br>
                                                {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : '' }} - 
                                                {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : '' }}, 
                                                {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : '' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>


                                    
                                    <tr>
                                        <td colspan="5" style="text-align: left;">Wage period</td>
                                        <td colspan="18" style="text-align: left;">
                                          {{ isset($displayMonthYear) ? $displayMonthYear : 'Nil' }}
                                        </td>
                                    </tr>

                                        

                                    </thead>
                                   <tbody>
                           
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
                                            <th rowspan="3">Advance Made on (Date)</th>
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
                                            $details = collect($details ?? []);
                                            $hasEmployees = false;
                                            $totalArrears = 0;
                                        @endphp

                                        @foreach ($details as $index => $item)
                                            @if(!empty($item['employee_ids']))
                                                @php
                                                    $hasEmployees = true;
                                                    $arrears = ($item['H_R_A_ARREARS'] ?? 0) + ($item['WAGES_ARREARS'] ?? 0) + ($item['OT_ARREARS'] ?? 0);
                                                    $totalArrears += $arrears;
                                                @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item['employee_ids'] ?? 'NIL' }}</td>
                                                    <td style="text-align:left;">{{ $item['fullname'] ?? 'NIL' }}</td>
                                                    <td>{{ $item['father_name'] ?? $item['spouse_name'] ?? 'NIL' }}</td>

                                                    <td>{{ (int) round($item['eages_fixed_including_vda'] ?? 0) }}</td>
                                                    <td>{{ (int) round($arrears) }}</td>

                                                    <td>{{ (int) round($item['BASIC'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['H_R_A'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['CONV'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['OTHERS'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['OT'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['EARNED_WAGES_TOTAL'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['DEDUCTIONS_TOTAL'] ?? 0) }}</td>

                                                    <td>{{ (int) round($item['PF'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['ESI'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['LWF'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['OTHER_DEDUCTIONS'] ?? 0) }}</td>
                                                    <td>{{ (int) round($item['DEDUCTIONS_TOTAL'] ?? 0) }}</td>

                                                    <td>{{ $item['SAL_ADV_DATE'] ? \Carbon\Carbon::parse($item['SAL_ADV_DATE'])->format('d M Y') : 'NIL' }}</td>
                                                    <td>{{ (int) round($item['NET_PAYABLE'] ?? 0) }}</td>
                                                    <td></td>
                                                    <td></td>

                                                    <td>{{ $item['REMARKS'] ?? '' }}</td>
                                                </tr>
                                            @endif
                                        @endforeach

                                        {{-- Show a single NIL row if no employee exists --}}
                                        @if(!$hasEmployees)
                                            <tr>
                                                @for ($i = 0; $i < 23; $i++)
                                                    <td style="text-align:center;">NIL</td>
                                                @endfor
                                            </tr>
                                        @endif

                                        {{-- TOTAL ROW --}}
                                        @if($hasEmployees)
                                            <tr style="font-weight:bold;">
                                                <td colspan="5">TOTAL</td>
                                                <td>{{ (int) round($totalArrears) }}</td>

                                                <td>{{ $details->whereNotNull('employee_ids')->sum('BASIC') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('H_R_A') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('CONV') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('OTHERS') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('OT') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('EARNED_WAGES_TOTAL') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('DEDUCTIONS_TOTAL') }}</td>

                                                <td>{{ $details->whereNotNull('employee_ids')->sum('PF') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('ESI') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('LWF') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('OTHER_DEDUCTIONS') }}</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('DEDUCTIONS_TOTAL') }}</td>

                                                <td>-</td>
                                                <td>{{ $details->whereNotNull('employee_ids')->sum('NET_PAYABLE') }}</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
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
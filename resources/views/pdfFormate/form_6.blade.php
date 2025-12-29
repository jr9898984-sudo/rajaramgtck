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
                                            <th colspan="28" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                FORM B <br>&nbsp; [See Rule 3] <br>
                                                FORMAT FOR WAGE REGISTER <br>
                                                <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                                    The Ease of Compliance to Maintain Registers under various Labour Laws Rules, 2017
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th rowspan="1" colspan="2"></th>
                                            <th colspan="6"></th>
                                            <th colspan="14" style="text-align: center;">Rate of Minimum Wages and since the date of WEP, 2023</th>
                                            <th colspan="6"></th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" style="text-align: left;"></th>
                                            <th colspan="6" style="text-align: left;">Highly Skilled</th>
                                            <th colspan="7" style="text-align: left;">Skilled</th>
                                            <th colspan="7" style="text-align: left;">Semi-Skilled</th>
                                            <th colspan="6" style="text-align: left;">Unskilled</th>
                                        </tr>
                                       <tr>
                                        <th colspan="2" style="text-align:left;">Minimum Basic</th>

                                        <td colspan="6">
                                            {{ $details[0]['highly_skilled'] ?? $details['skilled_wages']->highly_skilled ?? 'NIL' }}
                                        </td>

                                        <td colspan="7">
                                            {{ $details[0]['skilled'] ?? $details['skilled_wages']->skilled ?? 'NIL' }}
                                        </td>

                                        <td colspan="7">
                                            {{ $details[0]['semi_skilled'] ?? $details['skilled_wages']->semi_skilled ?? 'NIL' }}
                                        </td>

                                        <td colspan="6">
                                            {{ $details[0]['unskilled'] ?? $details['skilled_wages']->unskilled ?? 'NIL' }}
                                        </td>
                                    </tr>

                                        <tr>
                                            <th colspan="2" style="text-align: left;">DA</th>
                                            <td colspan="6"></td>
                                            <td colspan="7"></td>
                                            <td colspan="7"></td>
                                            <td colspan="6"></td>
                                        </tr>
                                        <tr>
                                            <th colspan="2" style="text-align: left;">Overtime</th>
                                            <th colspan="6" style="text-align: left;">Double the wages</th>
                                            <th colspan="7" style="text-align: left;">Double the wages</th>
                                            <th colspan="7" style="text-align: left;">Double the wages</th>
                                            <th colspan="6" style="text-align: left;">Double the wages</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" style="text-align: left;">A</th>
                                            <th colspan="6"></th>
                                            <th colspan="7"></th>
                                            <th colspan="7"></th>
                                            <th colspan="6"></th>
                                        </tr>
                                       <tr>
                                        <td colspan="2">Name of Establishment</td>

                                        <td colspan="13" style="font-weight:bold;">
                                            {{ $details[0]['branch_name']
                                                ?? $details['company']->branch_name
                                                ?? 'NIL' }},
                                            <br>
                                            {{ $details[0]['branch_address']
                                                ?? $details['company']->branch_address
                                                ?? 'NIL' }} -
                                            {{ $details[0]['location_code']
                                                ?? $details['company']->location_code
                                                ?? 'NIL' }},
                                            {{ $details[0]['state_name']
                                                ?? $details['company']->state_name
                                                ?? 'NIL' }}
                                        </td>

                                        <td colspan="7">LIN</td>

                                        <td colspan="6">
                                            {{ $details[0]['lin_number']
                                                ?? $details['company']->lin_number
                                                ?? 'NIL' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="2">Name of Owner</td>

                                        <td colspan="9">
                                            {{ $details[0]['emp_name']
                                                ?? $details['company']->emp_name
                                                ?? 'NIL' }},
                                            Director
                                        </td>

                                        <td colspan="2">Wage Period: Monthly</td>

                                        <td colspan="3">
                                            {{ $month ?? $details['month'] ?? 'NIL' }}
                                        </td>

                                        <td colspan="12">
                                            Year: {{ $year ?? $details['year'] ?? 'NIL' }}
                                        </td>
                                    </tr>

                                        <tr style="text-align: center;">
                                            <td rowspan="2">SL No. in Employee Register</td>
                                            <td rowspan="2">Name</td>
                                            <td rowspan="2">Rate of Wages</td>
                                            <td rowspan="2">No. of days Worked</td>
                                            <td rowspan="2">Overtime hrs worked</td>
                                            <td rowspan="2">Basic</td>
                                            <td rowspan="2">Special Basic</td>
                                            <td rowspan="2">DA</td>
                                            <td rowspan="2">Payments Overtime</td>
                                            <td rowspan="2">HRA</td>
                                            <td rowspan="2">Conveyance</td>
                                            <td rowspan="2">Special Allowance</td>
                                            <td rowspan="2">Others</td>
                                            <td rowspan="2">Total</td>
                                            <td colspan="9">Deductions</td>
                                            <td rowspan="2">Net Payment</td>
                                            <td rowspan="2">Employer<br>Share PF<br>Welfare Fund</td>
                                            <td rowspan="2">Receipt by Employee/Bank Transaction ID</td>
                                            <td rowspan="2">Date of Payments</td>
                                            <td rowspan="2">Remarks</td>
                                        </tr>
                                        <tr style="text-align: center;">
                                            <th>PF</th>
                                            <th>ESIC</th>
                                            <th>Society</th>
                                            <th>Income Tax</th>
                                            <th>P Tax</th>
                                            <th>Insurance</th>
                                            <th>Others</th>
                                            <th>Recoveries</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $hasEmployeeId = isset($details['employees']) && collect($details['employees'])->contains(function($emp) {
                                                return !empty($emp['employee_id']);
                                            });
                                        @endphp

                                        @if($hasEmployeeId)
                                            @foreach($details['employees'] as $employee)
                                                @if(count($employee['pay_registers']) > 0)
                                                    @foreach($employee['pay_registers'] as $item)
                                                      <tr style="text-align: center;">
                                                        <td>{{ isset($item['employee_id']) ? $item['employee_id'] : 'NIL' }}</td>
                                                        <td style="text-align: left;">{{ isset($item['fullname']) ? $item['fullname'] : 'NIL' }}</td>
                                                        <td>{{ isset($item['eages_fixed_including_vda']) ? $item['eages_fixed_including_vda'] : 0 }}</td>
                                                        <td>{{ isset($item['NO_OF_PAYABLE_DAYS']) ? $item['NO_OF_PAYABLE_DAYS'] : 0 }}</td>
                                                        <td>{{ isset($item['OT']) ? ceil($item['OT']) : 0 }}</td>
                                                        <td>{{ isset($item['BASIC']) ? $item['BASIC'] : 0 }}</td>
                                                        <td>{{ isset($item['SPL_ALL']) ? $item['SPL_ALL'] : 0 }}</td>
                                                        <td>{{ isset($item['DA_VDA']) ? $item['DA_VDA'] : 0 }}</td>
                                                        <td>{{ isset($item['OT']) ? $item['OT'] : 0 }}</td>
                                                        <td>{{ isset($item['H_R_A']) ? $item['H_R_A'] : 0 }}</td>
                                                        <td>{{ isset($item['CONV']) ? $item['CONV'] : 0 }}</td>
                                                        <td>{{ isset($item['SPL_ALL']) ? $item['SPL_ALL'] : 0 }}</td>
                                                        <td>{{ isset($item['OTHERS']) ? $item['OTHERS'] : 0 }}</td>
                                                        <td>{{ isset($item['EARNED_WAGES_TOTAL']) ? $item['EARNED_WAGES_TOTAL'] : 0 }}</td>
                                                        <td>{{ isset($item['PF']) ? $item['PF'] : 0 }}</td>
                                                        <td>{{ isset($item['ESI']) ? $item['ESI'] : 0 }}</td>
                                                        <td>{{ isset($item['SOCIETY']) ? $item['SOCIETY'] : 0 }}</td>
                                                        <td>0</td>
                                                        <td>{{ isset($item['PT']) ? $item['PT'] : 0 }}</td>
                                                        <td>{{ isset($item['INSURANCE']) ? $item['INSURANCE'] : 0 }}</td>
                                                        <td>{{ isset($item['OTHER_DEDUCTION']) ? $item['OTHER_DEDUCTION'] : 0 }}</td>
                                                        <td>0</td>
                                                        <td>{{ isset($item['DEDUCTIONS_TOTAL']) ? $item['DEDUCTIONS_TOTAL'] : 0 }}</td>
                                                        <td>{{ isset($item['NET_PAYABLE']) ? $item['NET_PAYABLE'] : 0 }}</td>
                                                        <td>0</td>
                                                        <td>{{ isset($item['MODE_OF_PAYMENT_CASH_CHEQUE_NO']) ? $item['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] : 'NIL' }}</td>
                                                        <td>{{ isset($item['DATE_OF_PAYMENT']) ? $item['DATE_OF_PAYMENT'] : 'NIL' }}</td>
                                                        <td>{{ isset($item['REMARKS']) ? $item['REMARKS'] : 'NIL' }}</td>
                                                    </tr>

                                                    @endforeach
                                                @else
                                                    <tr>
                                                        @for($i = 0; $i < 28; $i++)
                                                            <td style="text-align: center;">NIL</td>
                                                        @endfor
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @else
                                            <tr>
                                                @for($i = 0; $i < 28; $i++)
                                                    <td style="text-align: center;">NIL</td>
                                                @endfor
                                            </tr>
                                        @endif

                                        {{-- Footer note --}}
                                        <tr style="text-align: left;">
                                            <th colspan="28" style="text-align: left;">
                                                5/06/2023 - Yma Day /Raja Sankranti, 29/06/2023 - Bakrid, 30/06/2023 - Hui Diwas/Id-Ul-Zuha/Remna Ni
                                            </th>
                                        </tr>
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

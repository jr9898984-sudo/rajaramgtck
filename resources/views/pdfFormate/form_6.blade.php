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
                                    <th colspan="2" style="text-align: left;">Minimum Basic</th>
                                        <td colspan="6">
                                            @isset($details[0]['highly_skilled'])
                                            {{ isset($details[0]['highly_skilled']) ? $details[0]['highly_skilled'] : 'NIL' }}
                                            <br>
                                            @else
                                                N/A
                                            @endisset
                                        </td>
                                        <td colspan="7">
                                            @isset($details[0]['skilled'])
                                            {{ isset($details[0]['skilled']) ? $details[0]['skilled'] : 'NIL' }}<br>
                                            @else
                                                N/A
                                            @endisset
                                        </td>
                                        <td colspan="7">
                                            @isset($details[0]['semi_skilled'])
                                            {{ isset($details[0]['semi_skilled']) ? $details[0]['semi_skilled'] : 'NIL' }}<br>
                                            @else
                                                N/A
                                            @endisset
                                        </td>
                                        <td colspan="6">
                                            @isset($details[0]['unskilled'])
                                            {{ isset($details[0]['unskilled']) ? $details[0]['unskilled'] : 'NIL' }}<br>
                                            @else
                                                N/A
                                            @endisset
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
                                        <th colspan="2" style="text-align: left;">A </th>
                                        <th colspan="6"></th>
                                        <th colspan="7"></th>
                                        <th colspan="7"></th>
                                        <th colspan="6"></th>
                                    </tr>
                                    <tr>
                                        <td colspan="2">Name of Establishment</td>
                                        <td colspan="13" style="font-weight: bold;"> @if (isset($details) && count($details) > 0)
                                            {{ isset($details[0]['company_name']) ? $details[0]['company_name'] : 'Nill' }}, <br>
                                            {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'Nill' }} -
                                            {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'Nill' }},
                                            {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'Nill' }}
                                        @endif</td>
                                        <td colspan="7">LIN</td>
                                        <td colspan="6"> @if (isset($details[0]['lin_number']))
                                        {{ isset($details[0]['lin_number']) ? $details[0]['lin_number'] : 'NIL' }}
                                            @else
                                                Nill
                                            @endif
                                            </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">Name of Owner</td>
                                        <td colspan="9">
                                            @if (isset($details[0]['emp_name']))
                                            {{ isset($details[0]['emp_name']) ? $details[0]['emp_name'] : 'NIL' }}
                                            , Director
                                            @else
                                                Nill
                                            @endif
                                            <br>
                                        </td>
                                        <td colspan="2">Wage Period: Monthly</td>
                                        <td colspan="3">
                                            @if (isset($details[0]['monthly_start_date']))
                                            {{ isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F') : 'NIL' }}
                                            @else
                                                Nill
                                            @endif
                                        </td>
                                        <td colspan="12">
                                            Year:
                                            @if (isset($details[0]['monthly_start_date']))
                                            {{ isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('Y') : 'NIL' }}
                                            @else
                                                Nill
                                            @endif
                                        </td>
                                    </tr>

                                    
                                    <tr style="text-align: center;">
                                        <td colspan="1" rowspan="2">SL No. in Employee Register</td>
                                        <td rowspan="2" colspan="1">Name</td>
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

                                    
                                    <!-- Deductions Columns -->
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
                                    @if (isset($details) && count($details))
                                        @foreach ($details as $index => $item)
                                            <tr style="text-align: center;">
                                                <td>{{ isset($item['employee_id']) ? $item['employee_id'] : 'NIL' }}</td>
                                                <td style="text-align: left;">{{ isset($item['fullname']) ? $item['fullname'] : 'NIL' }}</td>

                                                <td>{{ isset($item['total_basic']) ? $item['total_basic'] : 0 }}</td>
                                                <td>{{ isset($item['noOfPayableDays']) ? $item['noOfPayableDays'] : 0 }}</td>
                                                <td>{{ isset($item['otHours']) ? ceil($item['otHours']) : 0 }}</td>
                                                <td>{{ isset($item['total_basic']) ? $item['total_basic'] : 0 }}</td>
                                                <td>{{ isset($item['spl_all']) ? $item['spl_all'] : 0 }}</td>
                                                <td>{{ isset($item['da_vda']) ? $item['da_vda'] : 0 }}</td>
                                                <td>{{ isset($item['ot']) ? $item['ot'] : 0 }}</td>
                                                <td>{{ isset($item['hra']) ? $item['hra'] : 0 }}</td>
                                                <td>{{ isset($item['conv']) ? $item['conv'] : 0 }}</td>
                                                <td>{{ isset($item['spl_all']) ? $item['spl_all'] : 0 }}</td>
                                                <td>{{ isset($item['others']) ? $item['others'] : 0 }}</td>
                                                <td>{{ isset($item['earned_wages_total']) ? $item['earned_wages_total'] : 0 }}</td>
                                                <td>{{ isset($item['pf']) ? $item['pf'] : 0 }}</td>
                                                <td>{{ isset($item['esi']) ? $item['esi'] : 0 }}</td>
                                                <td>{{ isset($item['society']) ? $item['society'] : 0 }}</td>
                                                <td>0</td>
                                                <td>{{ isset($item['pt']) ? $item['pt'] : 0 }}</td>
                                                <td>{{ isset($item['insurance']) ? $item['insurance'] : 0 }}</td>
                                                <td>{{ isset($item['other_deduction']) ? $item['other_deduction'] : 0 }}</td>
                                                <td>0</td>
                                                <td>{{ isset($item['deductions_total']) ? $item['deductions_total'] : 0 }}</td>
                                                <td>{{ isset($item['net_payable']) ? $item['net_payable'] : 0 }}</td>
                                                <td>0</td>
                                                <td>{{ isset($item['payment_cash_cheque']) ? $item['payment_cash_cheque'] : 'NIL' }}</td>
                                                <td>{{ isset($item['dateofpayment']) ? $item['dateofpayment'] : 'NIL' }}</td>
                                                <td>{{ isset($item['remarks']) ? $item['remarks'] : 'NIL' }}</td>
                                            </tr>
                                        @endforeach
                                    @endif

                                    <tr>
                                        <td colspan="2">Total</td>
                                        <th>{{ $details->sum('total_basic') }}</th>
                                        <th>{{ $details->sum('noOfPayableDays') }}</th>
                                        <th>{{ ceil($details->sum('otHours')) }}</th>
                                        <th>{{ $details->sum('total_basic') }}</th>
                                        <th>{{ $details->sum('spl_all') }}</th>
                                        <th>{{ $details->sum('da_vda') }}</th>
                                        <th>{{ $details->sum('ot') }}</th>
                                        <th>{{ $details->sum('hra') }}</th>
                                        <th>{{ $details->sum('conv') }}</th>
                                        <th>{{ $details->sum('spl_all') }}</th>
                                        <th>{{ $details->sum('others') }}</th>
                                        <th>{{ $details->sum('earned_wages_total') }}</th>
                                        <th>{{ $details->sum(function ($item) {
                                            return isset($item['pf']) && is_numeric($item['pf']) ? $item['pf'] : 0;
                                        }) }}</th>
                                        <th>{{ $details->sum(function ($item) {
                                            return isset($item['esi']) && is_numeric($item['esi']) ? $item['esi'] : 0;
                                        }) }}</th>
                                        <th>{{ $details->sum(function ($item) {
                                            return isset($item['society']) && is_numeric($item['society']) ? $item['society'] : 0;
                                        }) }}</th>
                                        <th>0</th>
                                        <th>{{ $details->sum(function ($item) {
                                            return isset($item['pt']) && is_numeric($item['pt']) ? $item['pt'] : 0;
                                        }) }}</th>
                                        <th>{{ $details->sum('insurance') }}</th>
                                        <th>{{ $details->sum('other_deductions') }}</th>
                                        <th>0</th>
                                        <th>{{ $details->sum('deductions_total') }}</th>
                                        <th>{{ $details->sum('net_payable') }}</th>
                                        <th>0</th>
                                        <th>NIL</th>
                                        <th></th>
                                        <th>NIL</th>
                                    </tr>


                                    <tr style="text-align: left;">
                                        <th colspan="28" style="text-align: left;">5/06/2023 - Yma Day /Raja Sankranti, 29/06/2023 - Bakrid, 30/06/2023 - Hui Diwas/Id-Ul-Zuha/Remna Ni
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


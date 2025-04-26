<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                        <style>
                                table, th, td {
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                }
                                th, td {
                                    padding: 5px;
                                    text-align: center;
                                }
                            </style>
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
                                       
                                        <th colspan="28" style="text-align: center;">Rate of Minimum Wages and since the date </th>
                                    </tr>
                                    <tr>
                                        <th colspan="2" style="text-align: left;"></th>
                                        <th colspan="6" style="text-align: left;">Highly Skilled</th>
                                        <th colspan="7" style="text-align: left;">Skilled</th>
                                        <th colspan="7" style="text-align: left;">Semi-Skilled</th>
                                        <th colspan="6" style="text-align: left;">Unskilled</th>
                                    </tr>

                                    <tr>
                                            <th colspan="2" style="text-align: left;">Minimum Basic<br> DA</th>
                                            <td colspan="6" style="text-align: left;">
                                                @if (isset($details) && isset($details[0]))
                                                    {{ isset($details[0]['highly_skilled']) ? $details[0]['highly_skilled'] : 'Nil' }}
                                                @else
                                                    Nil
                                                @endif
                                            </td>
                                            <td colspan="7" style="text-align: left;">
                                                @if (isset($details) && isset($details[0]))
                                                    {{ isset($details[0]['skilled']) ? $details[0]['skilled'] : 'Nil' }}
                                                @else
                                                    Nil
                                                @endif
                                            </td>
                                            <td colspan="7" style="text-align: left;">
                                                @if (isset($details) && isset($details[0]))
                                                    {{ isset($details[0]['semi_skilled']) ? $details[0]['semi_skilled'] : 'Nil' }}
                                                @else
                                                    Nil
                                                @endif
                                            </td>
                                            <td colspan="6" style="text-align: left;">
                                                @if (isset($details) && isset($details[0]))
                                                    {{ isset($details[0]['unskilled']) ? $details[0]['unskilled'] : 'Nil' }}
                                                @else
                                                    Nil
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <th colspan="2" style="text-align: left;">Overtime</th>
                                            <th colspan="6" style="text-align: left;">Double the wages</th>
                                            <th colspan="7" style="text-align: left;">Double the wages</th>
                                            <th colspan="7" style="text-align: left;">Double the wages</th>
                                            <th colspan="6" style="text-align: left;">Double the wages</th>
                                        </tr>

                                        <tr>
                                            <th colspan="2" style="text-align: left;"></th>
                                            <th colspan="6"></th>
                                            <th colspan="7"></th>
                                            <th colspan="7"></th>
                                            <th colspan="6"></th>
                                        </tr>

                                        <tr>
                                            <th colspan="2" style="text-align: left;">Name of Establishment</th>
                                            <td colspan="13" style="font-weight: bold; text-align: left;">
                                                @if (isset($details) && isset($details[0]))
                                                    {{ isset($details[0]['company_name']) ? $details[0]['company_name'] : 'Nil' }},
                                                    <br>
                                                    {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'Nil' }} - 
                                                    {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'Nil' }},
                                                    {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'Nil' }}
                                                @else
                                                    Nil
                                                @endif
                                            </td>
                                            <th colspan="7" style="text-align: left;">LIN</th>
                                            <td colspan="6" style="text-align: left;">
                                                @if (isset($details) && isset($details[0]))
                                                    {{ isset($details[0]['lin_number']) ? $details[0]['lin_number'] : 'Nil' }}
                                                @else
                                                    Nil
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <th colspan="2" style="text-align: left;">Name of Owner</th>
                                            <td colspan="9" style="text-align: left;">
                                                @if (isset($details) && isset($details[0]))
                                                    {{ isset($details[0]['emp_name']) ? $details[0]['emp_name'] : 'Nil' }}, Director
                                                @else
                                                    Nil
                                                @endif
                                            </td>
                                            <td colspan="2" style="text-align: left;"><strong>Wage Period:</strong> Monthly</td>

                                            <td colspan="3" style="text-align: left;">
                                                <strong>Month:</strong>
                                                {{ isset($details) && isset($details[0]->monthly_start_date) ? \Carbon\Carbon::parse($details[0]->monthly_start_date)->format('F') : 'Nil' }}
                                            </td>

                                            <td colspan="12" style="text-align: left;">
                                                <strong>Year:</strong>
                                                {{ isset($details) && isset($details[0]->monthly_start_date) ? \Carbon\Carbon::parse($details[0]->monthly_start_date)->format('Y') : 'Nil' }}
                                            </td>

                                        </tr>

                                    
                                    <tr style="text-align: center;">
                                        <th colspan="1" rowspan="2">SL No. in Employee Register</th>
                                        <th rowspan="2" colspan="1">Name</th>
                                        <th rowspan="2">Rate of Wages</th>
                                        <th rowspan="2">No. of days Worked</th>
                                        <th rowspan="2">Overtime hrs worked</th>
                                        <th rowspan="2">Basic</th>
                                        <th rowspan="2">Special Basic</th>
                                        <th rowspan="2">DA</th>
                                        <th rowspan="2">Payments Overtime</th>
                                        <th rowspan="2">HRA</th>
                                        <th rowspan="2">Conveyance</th>
                                        <th rowspan="2">Special Allowance</th>
                                        <th rowspan="2">Others</th>
                                        <th rowspan="2">Total</th>
                                        <th colspan="9">Deductions</th>
                                        <th rowspan="2">Net Payment</th>
                                        <th rowspan="2">Employer<br>Share PF<br>Welfare Fund</th>
                                        <th rowspan="2">Receipt by Employee/Bank Transaction ID</th>
                                        <th rowspan="2">Date of Payments</th>
                                        <th rowspan="2">Remarks</th>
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
                                    @if (isset($details) && count($details))
                                            @foreach ($details as $index => $item)
                                            <tr style="text-align: center;">
                                            <td>{{ $item['employee_id'] ?? '' }}</td>
                                                <td style="text-align: left;">{{ $item['fullname'] ?? '' }}</td>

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
                                                <td>{{ $item['payment_cash_cheque'] ?? '-' }}</td>  
                                                <td>{{ $item['dateofpayment'] ?? '' }}</td>
                                                <td>{{ $item['remarks'] ?? '' }}</td>

                                            </tr>
                                            @endforeach
                                        @endif
                                </thead>
                                <tbody>                                                       
                                <tr style="text-align: center;">
                                <td colspan="2" >Total</td>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['total_basic']) ? $i['total_basic'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['noOfPayableDays']) ? $i['noOfPayableDays'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? ceil($details->sum(fn($i) => is_numeric($i['otHours']) ? $i['otHours'] : 0)) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['total_basic']) ? $i['total_basic'] : 0) : 0 }}</th>
                                <td>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['spl_all']) ? $i['spl_all'] : 0) : 0 }}</td>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['da_vda']) ? $i['da_vda'] : 0) : 0 }}</th>
                                <td>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['ot']) ? $i['ot'] : 0) : 0 }}</td>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['hra']) ? $i['hra'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['conv']) ? $i['conv'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['spl_all']) ? $i['spl_all'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['others']) ? $i['others'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['earned_wages_total']) ? $i['earned_wages_total'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['pf']) ? $i['pf'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['esi']) ? $i['esi'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['society']) ? $i['society'] : 0) : 0 }}</th>
                                <th>0</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['pt']) ? $i['pt'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['insurance']) ? $i['insurance'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['other_deduction']) ? $i['other_deduction'] : 0) : 0 }}</th>
                                <th>0</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['deductions_total']) ? $i['deductions_total'] : 0) : 0 }}</th>
                                <th>{{ isset($details) ? $details->sum(fn($i) => is_numeric($i['net_payable']) ? $i['net_payable'] : 0) : 0 }}</th>
                                <th>0</th>
                                <td>-</td>  
                                <td></td>
                                <td></td>
                  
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
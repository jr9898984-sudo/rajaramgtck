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
                                        <td colspan="6"> @if (isset($details) && count($details))
                                                    {{ $details[0]['highly_skilled'] }} <br>
                                                @endif</td>
                                        <td colspan="7"> @if (isset($details) && count($details))
                                                    {{ $details[0]['skilled'] }} <br>
                                                @endif</td>
                                        <td colspan="7"> @if (isset($details) && count($details))
                                                    {{ $details[0]['semi_skilled'] }} <br>
                                                @endif</td>
                                        <td colspan="6"> @if (isset($details) && count($details))
                                                    {{ $details[0]['unskilled'] }} <br>
                                                @endif</td>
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
                                        <td colspan="13" style="font-weight: bold;"> @if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif</td>
                                        <td colspan="7">LIN</td>
                                        <td colspan="6"> @if (isset($details) && count($details))
                                                    {{ $details[0]['lin_number'] }}
                                                @endif</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">Name of Owner</td>
                                        <td colspan="9"> @if (isset($details) && count($details))
                                                    {{ $details[0]['emp_name'] }}, Director <br>
                                                @endif</td>
                                        <td colspan="2">Wage Period: Monthly</td>
                                        <td colspan="3">Month: @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F') }}

                                                @endif</td>
                                        <td colspan="12">Year: @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('Y') }}

                                                @endif</td>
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
                                                <td>{{ $item['employee_id'] }}</td>
                                                <td style="text-align: left;">{{ $item['fullname'] }}</td>

                                                <!-- Access the decoded emp_details properties correctly -->
                                                <td>{{ $item['total_basic'] }}</td>
                                                <td>{{ $item['noOfPayableDays'] }}</td>
                                                <td>{{ ceil($item['otHours']) }}</td>
                                                <td>{{ $item['total_basic'] }}</td>
                                                <td>{{ $item['spl_all'] }}</td>
                                                <td>{{ $item['da_vda'] }}</td>
                                                <td>{{ $item['ot'] }}</td>                                            
                                                <td>{{ $item['hra'] }}</td>
                                                <td>{{ $item['conv'] }}</td>
                                                <td>{{ $item['spl_all'] }}</td>
                                                <td>{{ $item['others'] }}</td>
                                                <td>{{ $item['earned_wages_total'] }}</td>
                                                <td>{{ $item['pf'] }}</td>
                                                <td>{{ $item['esi'] }}</td>
                                                <td>{{ $item['society'] ?? 0 }}</td>
                                                <td>0</td>
                                                <td>{{ $item['pt'] }}</td>
                                                <td>{{ $item['insurance'] }}</td>
                                                <td>{{ $item['other_deduction'] }}</td>
                                                  <td>0</td>
                                                <td>{{ $item['deductions_total'] }}</td>
                                                <td>{{ $item['net_payable'] }}</td>
                                                <td>0</td>
                                                <td>{{ $item['payment_cash_cheque'] }}</td>  
                                                <td>{{ $item['dateofpayment'] }}</td>
                                                <td >{{$item['remarks']}}</td>
                                            </tr>
                                            @endforeach
                                        @endif

                                    <tr>
                                        <td colspan="2">Total</td>
                                            <th>{{ $details->sum('total_basic') }}</th>
                                            <th>{{ $details->sum('noOfPayableDays') }}</th>
                                            <th>{{ ceil($details->sum('otHours')) }}</th>
                                            <th>{{ $details->sum('spl_all') }}</th>
                                            <th>{{ $details->sum('total_basic') }}</th> 
                                            <th>{{ $details->sum('da_vda') }}</th>
                                            <th>{{ $details->sum('ot') }}</th>
                                            <th>{{ $details->sum('hra') }}</th>
                                            <th>{{ $details->sum('con') }}</th>
                                            <th>{{ $details->sum('spl_all') }}</th>
                                            <th>{{ $details->sum('others') }}</th>
                                            <th>{{ $details->sum('earned_wages_total') }}</th>
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['pf']) ? $item['pf'] : 0;}) }}</th>
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['esi']) ? $item['esi'] : 0;}) }}</th>
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['society']) ? $item['society'] : 0;}) }}</th>
                                            <th>0</th>
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['pt']) ? $item['pt'] : 0;}) }}</th>
                                            <th>{{ $details->sum('insurance') }}</th>
                                            <th>{{ $details->sum('other_deductions') }}</th>
                                            <th>0</th>

                                            <th>{{ $details->sum('deductions_total') }}</th>
                                            <th>{{ $details->sum('net_payable') }}</th>                                                <th>0</th>
                                                <th>Nill</th>  
                                                <th></th>
                                                <th>Nill</th>                                      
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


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

                                    <tr >
                                        <th colspan="2" style="text-align: left;">Minimum Basic<br> DA</th>
                                        <td colspan="6" style="text-align: left;"> @if (isset($details) && count($details))
                                                    {{ $details[0]['highly_skilled'] }} <br>
                                                @endif
                                                </td>
                                        <td colspan="7" style="text-align: left;"> @if (isset($details) && count($details))
                                                    {{ $details[0]['skilled'] }} <br>
                                                @endif
                                            </td>
                                        <td colspan="7" style="text-align: left;">  @if (isset($details) && count($details))
                                                    {{ $details[0]['semi_skilled'] }} <br>
                                                @endif
                                                </td>
                                        <td colspan="6" style="text-align: left;"> @if (isset($details) && count($details))
                                                    {{ $details[0]['unskilled'] }} <br>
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
                                        <th colspan="2"style="text-align: left;">Name of Establishment</th>
                                        <td colspan="13" style="font-weight: bold; text-align: left;"> 
                                        @if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif

                                                  
                                            </td>
                                        <th colspan="7"style="text-align: left;">LIN</th>
                                        <td colspan="6" style="text-align: left;">  @if (isset($details) && count($details))
                                                    {{ $details[0]['lin_number'] }}
                                                @endif
                                              </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2"style="text-align: left;">Name of Owner</th>
                                        <td colspan="9" style="text-align: left;">@if (isset($details) && count($details))
                                                    {{ $details[0]['emp_name'] }}, Director <br>
                                                @endif
                                              </td>
                                        <td colspan="2" style="text-align: left;"><strong>   Wage Period:</strong> Monthly</td>
                                        <td colspan="3" style="text-align: left;"><strong>     Month:</strong> @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F') }}

                                                @endif
                                               </td>
                                        <td colspan="12" style="text-align: left;"><strong>    Year: </strong>@if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('Y') }}

                                                @endif</td>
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
                                                <td>{{ $item['society'] }}</td>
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
                                </thead>
                                <tbody>                                                       
                                <tr style="text-align: center;">
                                <td colspan="2" >Total</td>
                                            <th>{{ $details->sum('total_basic') }}</th>
                                            <th>{{ $details->sum('noOfPayableDays') }}</th>
                                            <th>{{ ceil($details->sum('otHours')) }}</th>
                                            <th>{{ $details->sum('total_basic') }}</th>
                                            <td>{{ $details->sum('spl_all') }}</td> 
                                            <th>{{ $details->sum('da_vda') }}</th>
                                            <td>{{ $details->sum('ot') }}</td>
                                            <th>{{ $details->sum('hra') }}</th>
                                            <th>{{ $details->sum('con') }}</th>
                                            <th>{{ $details->sum('spl_all') }}</th>
                                            <th>{{ $details->sum('others') }}</th>
                                            <th>{{ $details->sum('earned_wages_total') }}</th>
                                            <th>{{ $details->sum('pf') }}</th>
                                            <th>{{ $details->sum('esi') }}</th>
                                            <th>{{ $details->sum('society') }}</th>
                                            <th>0</th>
                                            <th>{{ $details->sum('pt') }}</th>
                                            <th>{{ $details->sum('insurance') }}</th>
                                            <th>{{ $details->sum('other_deductions') }}</th>
                                            <th>0</th>

                                            <th>{{ $details->sum('deductions_total') }}</th>
                                            <th>{{ $details->sum('net_payable') }}</th>                                                <th>0</th>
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


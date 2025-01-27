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
                                        <th colspan="21" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM A <br>&nbsp; [See Rule 29] <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            Register of Wages <br>
                                            The Karnatka Labour Welfare Fund Rules,1968
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <td colspan="4" >Name and Address of Establishment</td>
                                        <td colspan="17" style="font-weight: bold;"> @if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif
                                    </tr>
                                    <tr>
                                        <td colspan="4">For the month of</td>
                                        <td colspan="17">@if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') }}

                                                @endif</td>
                                    </tr>
                                    
                                   
                                    <tr style="text-align: center;">
                                        <td rowspan="2">SL No</td>
                                        <td rowspan="2">Name of the Employee</td>
                                        <td rowspan="2">Ticket no. and badge no.</td>
                                        <td rowspan="2">Occupation</td>
                                        <td colspan="5">Amount payable during the month</td>
                                        <td colspan="3">Amount deducted during the month</td>
                                        <td colspan="5">Amount actually paid during the month</td>
                                        <td colspan="4">Balance due to the employee</td>
                                    </tr>

                                    <!-- Deductions Columns -->
                                    <tr style="text-align: center;">
                                        <td>Basic wages</td>
                                        <td>Over Time</td>
                                        <td>D.A. and other allowances</td>
                                        <td>Bonus</td>
                                        <td>Total Amount payable</td>
                                        <td>Fines</td>
                                        <td>Other Deductions</td>
                                        <td>Total Amount deducted</td>
                                        <td>Basic wages</td>
                                        <td>Over Time</td>
                                        <td>D.A. and other allowances</td>
                                        <td>Bonus</td>
                                        <td>Total Amount paid</td>
                                        <td>Basic wages</td>
                                        <td>Over Time</td>
                                        <td>Bonus</td>
                                        <td>D.A. and other allowances</td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>1</td>
                                        <td>2</td>
                                        <td>3</td>
                                        <td>4</td>
                                        <td>5</td>
                                        <td>6</td>
                                        <td>7</td>
                                        <td>8</td>
                                        <td>9</td>
                                        <td>10</td>
                                        <td>11</td>
                                        <td>12</td>
                                        <td>13</td>
                                        <td>14</td>
                                        <td>15</td>
                                        <td>16</td>
                                        <td>17</td>
                                        <td>18</td>
                                        <td>19</td>
                                        <td>20</td>
                                        <td>21</td>
                                    </tr>
                                    @php
                                        $totalDeductionsMinusAllowance = 0;
                                    @endphp
                                    @if (isset($details) && count($details))
                                            @foreach ($details as $index => $item)
                                            
                                            @php
                                                $allowance = $item['da_vda'] + $item['others'] + $item['hra'] + $item['conv'] + $item['med_allow'] + $item['attendance_bonus'] + $item['spl_all'] + $item['ot'] + $item['nft'] + $item['maternity_benefit'] + $item['subsistence_allow'];
                                            @endphp      
                                            <tr style="text-align: center;">                                         
                                                 <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item['fullname'] }}</td>
                                                <td>{{ $item['employee_id'] }}</td>
                                                <td>{{ $item['designation_name'] }}</td>
                                                <td>{{ $item['total_basic'] }}</td>
                                                <td>{{ $item['ot'] }}</td>
                                                <td>{{ $allowance}}</td>
                                                <td>0</td>
                                                <td>{{ $item['earned_wages_total'] }}</td>
                                                <td>{{ $item['fines'] }}</td>
                                                <td>0</td>
                                                <td>{{ $item['deductions_total'] }}</td>
                                                <td>{{ $item['total_basic'] }}</td>
                                                <td>{{ $item['ot'] }}</td>
                                                <td>{{ $item['deductions_total']-$allowance}}</td>
                                                <td>0</td>
                                                <td>{{ $item['net_payable']}}</td>
                                                <td>{{ $item['basicwagesbalance']}}</td>
                                                <td>{{ $item['otbalance']}}</td>
                                                <td>{{ $item['bonusbalance']}}</td>
                                                <td>{{ $item['daVdabalance']}}</td>
                                                </tr>
                                            @endforeach
                                        
                                        <tr style="height: 80px;">
                                            <th colspan="4">Total</th>
                                            <th>{{ $details->sum('total_basic') }}</th>
                                            <th>{{ $details->sum('ot') }}</th>
                                            <th>{{ $details->sum('total_allowance') }}</th>
                                            <th>0</th>
                                            <th>{{ $details->sum('earned_wages_total') }}</th>
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['fines']) ? $item['fines'] : 0;}) }}</th>
                                            <th>0</th>
                                            <th>{{ $details->sum('deductions_total') }}</th>
                                            <th>{{ $details->sum('total_basic') }}</th>
                                            <th>{{ $details->sum('ot') }}</th>
                                            <th>{{ $details->sum('total_deduction_sum') }}</th>
                                            <th>0</th>
                                            <th>{{ $details->sum('net_payable') }}</th>
                                            
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['basicwagesbalance']) ? $item['basicwagesbalance'] : 0;}) }}</th>
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['otbalance']) ? $item['otbalance'] : 0;}) }}</th>
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['bonusbalance']) ? $item['bonusbalance'] : 0;}) }}</th>
                                            <th>{{ $details->sum(function ($item) {
                                                return is_numeric($item['daVdabalance']) ? $item['daVdabalance'] : 0;}) }}</th>                                       
                                             </tr>
                                        @endif

                                </thead>
                               
                            </table>



                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div> <!-- Column -->
            </div> <!-- Row -->
        </div> <!-- Container -->
    </div> <!-- Content Page -->
</div> <!-- Wrapper -->


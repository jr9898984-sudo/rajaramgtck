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
                                    <th colspan="24" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5; border: 1px solid black;">
                                                <div style="display: inline-block;">
                                                Form - X <br>
                                                (See sub-rule (1) of Rule 16)<br>
                                                Register Of Leave And Social Security Benefits <br>
                                                The Tamil Nadu Shops and Establishment Rules,1948
                                                </div>
                                            </th>
                                    </tr>
                                    <tr>
                                        <th style= "text-align: left;"   colspan="3">Name and Address of the Establishment:</th>
                                        <td style= "text-align: left;" colspan="8">
                                        @if (isset($tnDetails) && count($tnDetails))
                                                {{ $tnDetails[0]['company_name'] ?? ($tnDetails[0][0]['company_name'] ?? 'No company name available') }},<br>
                                                {{ $tnDetails[0]['branch_address'] ?? ($tnDetails[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $tnDetails[0]['location_code'] ?? ($tnDetails[0][0]['location_code'] ?? 'No location code available') }}, {{ $tnDetails[0]['state_name'] ?? ($tnDetails[0][0]['state_name'] ?? 'No State available')}}
                                                @endif
                                        </td>
                                        <th style=" text-align: center;" colspan="4"><strong>Month:</strong> @if (isset($tnDetails) && count($tnDetails))
                                                    {{ \Carbon\Carbon::parse($tnDetails[0]['monthly_start_date'])->format('F') }}

                                                @endif</th>
                                        <th style="text-align: center;" colspan="9"> <strong>Year:</strong>@if (isset($tnDetails) && count($tnDetails))
                                                    {{ \Carbon\Carbon::parse($tnDetails[0]['monthly_start_date'])->format('Y') }}

                                                @endif</th>

                                            </tr>
                                   


                                    
                                    
                                  
                                    <tr style="text-align: center;">
                                        <th rowspan="2" >Serial Number</th>
                                        <th rowspan="2" >Name</th>
                                        <th rowspan="2" >Employee Identification No</th>

                                        <th colspan="4" >Earned Leave</th>
                                        <th colspan="3" >Medical Leave</th>
                                        <th colspan="3">Casual Leave</th>
                                        <th colspan="3" >Other Leave</th>
                                        <th colspan="5" >Maternity Benefits</th>
                                        <th colspan="3" >Gratuity Benefits</th>
                                    </tr>


                                    
                                    
                                    <tr style="text-align: center;">
                                        <th >Leave at the beginning of the Month</th>
                                        <th >Leave earned during the Period</th>
                                        <th >Leave availed during the Month</th>
                                        <th >Leave balance at the end of the Month</th>
                                        <th >Leave at the beginning of the Month</th>
                                        <th >Leave availed during the Month</th>
                                        <th >Leave balance at the end of the Month</th>
                                        <th >Leave at the beginning of the Month</th>
                                        <th >Leave availed during the Month</th>
                                        <th >Leave balance at the end of the Month</th>
                                        <th >Leave at the beginning of the Month</th>
                                        <th >Leave availed during the Month</th>
                                        <th >Leave balance at the end of the Month</th>
                                        <th >Date of giving notice of pregnancy / delivery</th>
                                        <th >Amount of Maternity Benefit paid in advance, of expected delivery and Date of Payment</th>
                                        <th >Subsequent payment of Maternity Benefit and date of payment</th>
                                        <th >Amount paid as Medical Bonus and Date of Payment</th>
                                        <th >Leave with Wages as per section 9 or 10 under Maternity Benefit Act, 1961</th>
                                        <th >Whether nomination received from the employee</th>
                                        <th >Amount paid as Gratuity in case of exit of the employee</th>
                                        <th >Remarks</th> 
                                    </tr>
                                   
                                   
                                </thead>
                                <tbody>
                                <tr style="text-align: center;">
                                        <th>1</th>
                                        <th>2</th>
                                        <th>3</th>
                                        <th>4</th>
                                        <th>5</th>
                                        <th>6</th>
                                        <th>7</th>
                                        <th>8</th>
                                        <th>9</th>
                                        <th>10</th>
                                        <th>11</th>
                                        <th>12</th>
                                        <th>13</th>
                                        <th>14</th>
                                        <th>15</th>
                                        <th>16</th>
                                        <th>17</th>
                                        <th>18</th>
                                        <th>19</th>
                                        <th>20</th>
                                        <th>21</th>
                                        <th>22</th>
                                        <th>23</th>
                                        <th>24</th>
                                    </tr>
                                    @php
                // Initialize cumulative totals for summation
                $totalWorkedDaysSum = 0;
                $totalPLDaysSum = 0;
                $totalSickLeaveSum = 0;
                $totalCasualLeaveSum = 0;
                $leaveBalancedSum = 0;

                // Initialize previous month's balanced leaves to 0
                $previousBalancedLeaves = 0;
                $previousSLBalance = 0;
                $previousCLBalance = 0;
                $groupCount = count($tnDetails) + 1; // Assuming multiple rows per group
            @endphp

            @foreach ($tnDetails as $index => $detail)
                @php
                    // Decode employee tnDetails from JSON
                    $empDetails = json_decode($detail['emp_details'], true);
                    
                    // Initialize counters
                    $totalDaysWorked = 0;
                    $totalPLDays = 0;
                    $totalSLDays = 0;
                    $totalCLDays = 0;
                    
                    // Define start and end dates
                    $startDate = new DateTime($detail['monthly_start_date']);
                    $endDate = new DateTime($detail['monthly_end_date']);
                    
                    // Get total days in the month
                    $interval = new DateInterval('P1D');
                    $dateRange = new DatePeriod($startDate, $interval, $endDate->modify('+1 day'));

                    // Loop through all dates in the range to ensure complete processing
                    foreach ($dateRange as $date) {
                        $formattedDate = $date->format('d-m-Y');
                        if (isset($empDetails[$formattedDate])) {
                            $status = $empDetails[$formattedDate];
                            if ($status === "P") {
                                $totalDaysWorked++;
                            } elseif ($status === "PL") {
                                $totalPLDays++;
                            } elseif ($status === "SL") {
                                $totalSLDays++;
                            } elseif ($status === "CL") {
                                $totalCLDays++;
                            }
                        }
                    }

                    // Calculate leave earned
                    $leaveEarned = ($totalDaysWorked >= 30) ? 1.5 : (($totalDaysWorked >= 20) ? 1 : 0);

                    // ---- PL Calculation ----
                    if ($startDate->format('m') == "01") {
                        $leaveAtCredit = $detail['DECEMBER_CARRY_FORWARD_LEAVE'] ?? 0; // For January, fetch from DB
                    } else {
                        $leaveAtCredit = $previousBalancedLeaves; // For Feb & beyond, use previous month's balance
                    }

                    $balancedLeaves = $leaveAtCredit + $leaveEarned - $totalPLDays;
                    $previousBalancedLeaves = $balancedLeaves; // Store for next month


                    // ---- SL Calculation ----
                    $SLAtCredit = ($startDate->format('m') == "01") 
                        ? ($detail['DECEMBER_CARRY_FORWARD_SL'] ?? 0)  // Fetch from database for January
                        : $previousSLBalance;
                    $SLBalance = $SLAtCredit - $totalSLDays;
                    $previousSLBalance = $SLBalance;

                    // ---- CL Calculation ----
                    $CLAtCredit = ($startDate->format('m') == "01") ? 0 : $previousCLBalance;
                    $CLBalance = $CLAtCredit - $totalCLDays;
                    $previousCLBalance = $CLBalance;
                @endphp

                <tr style="text-align: center;">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail->fullname }}</td>
                    <td>{{ $detail->employee_id }}</td>

                    <!-- Paid Leave (PL) -->
                    <td>{{ $leaveAtCredit }}</td> <!-- Leave at beginning of month -->
                    <td>{{ max(0, $leaveEarned) }}</td> <!-- Earned leave -->
                    <td>{{ max(0, $totalPLDays) }}</td> <!-- PL taken -->
                    <td>{{ max(0, $balancedLeaves) }}</td> <!-- PL remaining -->
                    
                    <!-- Sick Leave (SL) -->
                    <td>{{ $SLAtCredit }}</td> <!-- Leave at beginning of month -->
                    <td>{{ max(0, $totalSLDays) }}</td> <!-- SL taken -->
                    <td>{{ max(0, $SLBalance) }}</td> <!-- SL remaining -->

                    <!-- Casual Leave (CL) -->
                    <td>{{ $CLAtCredit }}</td> <!-- CL at start (0 for January) -->
                    <td>{{ max(0, $totalCLDays) }}</td> <!-- CL taken -->
                    <td>{{ max(0, $CLBalance) }}</td> <!-- CL remaining -->
                </tr>
            @endforeach


 

                                                                            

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


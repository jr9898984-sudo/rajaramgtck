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
                                    <th style="text-align: left;" colspan="3">Name and Address of the Establishment:</th>
                                    <td style="text-align: left;" colspan="8">
                                        @if (isset($tnDetails) && $tnDetails->isNotEmpty())
                                            @php
                                                $firstMonthDetails = $tnDetails->first(); // This is an array
                                                $firstEmployee = reset($firstMonthDetails); // Use reset() instead of ->first()
                                            @endphp
                                            @if ($firstEmployee)
                                                {{ $firstEmployee['company_name'] ?? 'No company name available' }},<br>
                                                {{ $firstEmployee['branch_address'] ?? 'No branch address available' }} -
                                                {{ $firstEmployee['location_code'] ?? 'No location code available' }},
                                                {{ $firstEmployee['state_name'] ?? 'No state available' }}
                                            @else
                                                No employee details available.
                                            @endif
                                        @else
                                            No details available.
                                        @endif
                                    </td>

                                    <th style="text-align: center;" colspan="4">
                                        <strong>Month:</strong>
                                        @if (isset($firstEmployee['monthly_start_date']))
                                            {{ \Carbon\Carbon::parse($firstEmployee['monthly_start_date'])->format('F') }}
                                        @else
                                            No month available.
                                        @endif
                                    </th>

                                    <th style="text-align: center;" colspan="9">
                                        <strong>Year:</strong>
                                        @if (isset($firstEmployee['monthly_start_date']))
                                            {{ \Carbon\Carbon::parse($firstEmployee['monthly_start_date'])->format('Y') }}
                                        @else
                                            No year available.
                                        @endif
                                    </th>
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
                                    <?php $i = 1; ?>
                                    @foreach ($tnDetails as $index => $item)
                                    @php
                                        // Get current employee's leave details for the selected month
                                        $leaveInfo = collect($leaveData)->firstWhere('employee_id', $item->employee_id);

                                        // Get previous month's PL balance
                                        $previousPLBalance = $previousPLBalances[$item->employee_id] ?? 0;

                                        // Get carry forward leave for January from December
                                        $carryForwardLeave = $carryForwardLeaves[$item->employee_id] ?? 0;

                                        // Determine PL balance display
                                        $displayPreviousBalance = ($month == '01') ? $carryForwardLeave : $previousPLBalance;

                                        // Get previous month's SL & CL balances (Allow negative values)
                                        $previousSLBalance = $previousSLBalances[$item->employee_id] ?? 0;
                                        $previousCLBalance = $previousCLBalances[$item->employee_id] ?? 0;

                                        // In January, SL & CL reset to 1 but do not ignore negative carry forward
                                        $displayPreviousSLBalance = ($month == '01' && $previousSLBalance >= 0) ? 1 : $previousSLBalance;
                                        $displayPreviousCLBalance = ($month == '01' && $previousCLBalance >= 0) ? 1 : $previousCLBalance;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->fullname }}</td>
                                        <td>{{ $item->employee_id }}</td>

                                        <!-- PL -->
                                        <td>{{ $displayPreviousBalance }}</td> <!-- Carry Forward Leave (January) or Previous PL Balance -->
                                        <td>{{ $leaveInfo['earned_leave'] ?? '-' }}</td>
                                        <td>{{ $leaveInfo['total_pl_days'] ?? '-' }}</td>
                                        <td>{{ $leaveInfo['pl_balance'] ?? '-' }}</td>

                                        <!-- SL -->
                                        <td>{{ $displayPreviousSLBalance }}</td> <!-- Previous SL Balance or 1 in Jan -->
                                        <td>{{ $leaveInfo['total_sl_days'] ?? '-' }}</td>
                                        <td>{{ $leaveInfo['sl_balance'] ?? '-' }}</td>

                                        <!-- CL -->
                                        <td>{{ $displayPreviousCLBalance }}</td> <!-- Previous CL Balance or 1 in Jan -->
                                        <td>{{ $leaveInfo['total_cl_days'] ?? '-' }}</td>
                                        <td>{{ $leaveInfo['cl_balance'] ?? '-' }}</td>

                                        <td></td>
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


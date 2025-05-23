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
                                            @if (isset($firstEmployee))
                                                {{ isset($firstEmployee['company_name']) ? $firstEmployee['company_name'] : 'No company name available' }},<br>
                                                {{ isset($firstEmployee['branch_address']) ? $firstEmployee['branch_address'] : 'No branch address available' }} - 
                                                {{ isset($firstEmployee['location_code']) ? $firstEmployee['location_code'] : 'No location code available' }},
                                                {{ isset($firstEmployee['state_name']) ? $firstEmployee['state_name'] : 'No state available' }}
                                            @else
                                                No employee details available.
                                            @endif
                                        @else
                                            No details available.
                                        @endif
                                    </td>

                                    <th style="text-align: center;" colspan="4">
                                        <strong>Month:</strong>
                                        {{ isset($firstEmployee['monthly_start_date']) ? \Carbon\Carbon::parse($firstEmployee['monthly_start_date'])->format('F') : 'No month available.' }}
                                    </th>

                                    <th style="text-align: center;" colspan="9">
                                        <strong>Year:</strong>
                                        {{ isset($firstEmployee['monthly_start_date']) ? \Carbon\Carbon::parse($firstEmployee['monthly_start_date'])->format('Y') : 'No year available.' }}
                                    </th>

                                </tr>

                                <tr style="text-align: center;">
                                    <th rowspan="2">Serial Number</th>
                                    <th rowspan="2">Name</th>
                                    <th rowspan="2">Employee Identification No</th>

                                    <th colspan="4">Earned Leave</th>
                                    <th colspan="3">Medical Leave</th>
                                    <th colspan="3">Casual Leave</th>
                                    <th colspan="3">Other Leave</th>
                                    <th colspan="5">Maternity Benefits</th>
                                    <th colspan="3">Gratuity Benefits</th>
                                </tr>

                                <tr style="text-align: center;">
                                    <th>Leave at the beginning of the Month</th>
                                    <th>Leave earned during the Period</th>
                                    <th>Leave availed during the Month</th>
                                    <th>Leave balance at the end of the Month</th>
                                    <th>Leave at the beginning of the Month</th>
                                    <th>Leave availed during the Month</th>
                                    <th>Leave balance at the end of the Month</th>
                                    <th>Leave at the beginning of the Month</th>
                                    <th>Leave availed during the Month</th>
                                    <th>Leave balance at the end of the Month</th>
                                    <th>Leave at the beginning of the Month</th>
                                    <th>Leave availed during the Month</th>
                                    <th>Leave balance at the end of the Month</th>
                                    <th>Date of giving notice of pregnancy / delivery</th>
                                    <th>Amount of Maternity Benefit paid in advance, of expected delivery and Date of Payment</th>
                                    <th>Subsequent payment of Maternity Benefit and date of payment</th>
                                    <th>Amount paid as Medical Bonus and Date of Payment</th>
                                    <th>Leave with Wages as per section 9 or 10 under Maternity Benefit Act, 1961</th>
                                    <th>Whether nomination received from the employee</th>
                                    <th>Amount paid as Gratuity in case of exit of the employee</th>
                                    <th>Remarks</th>
                                </tr>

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
                                    @foreach ($tnDetails as $month => $employees) <!-- Loop through each month -->
                                        @foreach ($employees as $index => $item) <!-- Loop through each employee in the month -->
                                            <tr>
                                                <td>{{ $i++ }}</td> <!-- Row index (starting from 1) -->
                                                <td>{{ isset($item['fullname']) ? $item['fullname'] : 'No full name available' }}</td> <!-- Full name with fallback -->
                                                <td>{{ isset($item['employee_id']) ? $item['employee_id'] : 'No employee ID' }}</td> <!-- Employee ID with fallback -->

                                                <!-- PL (Previous Leave Balance) -->
                                                <td>{{ isset($item['pl_balance_previous_month']) ? $item['pl_balance_previous_month'] : 0 }}</td> <!-- Carry Forward Leave (January) or Previous PL Balance -->
                                                <td>{{ isset($item['pl_earned_current_month']) ? $item['pl_earned_current_month'] : 0 }}</td> <!-- PL Earned for Current Month -->
                                                <td>{{ isset($item['pl_availed_current_month']) ? $item['pl_availed_current_month'] : 0 }}</td> <!-- PL Availed for Current Month -->
                                                <td>{{ isset($item['pl_balance_end_of_month']) ? $item['pl_balance_end_of_month'] : 0 }}</td> <!-- PL Balance End of Current Month -->

                                                <!-- SL (Sick Leave) -->
                                                <td>0</td> <!-- Previous SL Balance or 1 in January -->
                                                <td>{{ isset($item['sl_availed_current_month']) ? $item['sl_availed_current_month'] : 0 }}</td> <!-- SL Availed for Current Month -->
                                                <td>0</td> <!-- SL Balance End of Current Month -->

                                                <!-- CL (Casual Leave) -->
                                                <td>{{ isset($item['cl_balance_previous_month']) ? $item['cl_balance_previous_month'] : 1 }}</td> <!-- Previous CL Balance or 1 in January -->
                                                <td>{{ isset($item['cl_availed_current_month']) ? $item['cl_availed_current_month'] : 0 }}</td> <!-- CL Availed for Current Month -->
                                                <td>{{ isset($item['cl_balance_end_of_month']) ? $item['cl_balance_end_of_month'] : 1 }}</td> <!-- CL Balance End of Current Month -->

                                                <!-- Empty Columns -->
                                                <td>0</td>
                                                <td>0</td>
                                                <td>0</td>

                                                <td>{{ isset($item['pregnancy_proof_date']) ? $item['pregnancy_proof_date'] : 'NIL' }} / {{ isset($item['proof_of_delivery_date']) ? $item['proof_of_delivery_date'] : 'NIL' }}</td>

                                                <td>{{ isset($item['benefit_amount_paid']) ? $item['benefit_amount_paid'] : 'NIL' }}, {{ isset($item['proof_of_delivery_date']) ? $item['proof_of_delivery_date'] : 'NIL' }} and {{ isset($item['wages_paid_date']) ? $item['wages_paid_date'] : 'NIL' }}</td>

                                                <td>{{ isset($item['subsequent_amount_paid']) ? $item['subsequent_amount_paid'] : 'NIL' }} And {{ isset($item['subsequent_payment_date']) ? $item['subsequent_payment_date'] : 'NIL' }}</td>

                                                <td>NIL</td>

                                                <td>{{ isset($item['wages_paid_sec_9']) ? $item['wages_paid_sec_9'] : (isset($item['wages_paid_sec_10']) ? $item['wages_paid_sec_10'] : 'NIL') }}</td>
                                                <td>{{ isset($item['nomination_received']) ? $item['nomination_received'] : 0 }}</td>
                                                <td>{{ isset($item['gratuity_amount']) ? $item['gratuity_amount'] : 0 }}</td>
                                                <td>Nill</td>
                                            </tr>
                                        @endforeach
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


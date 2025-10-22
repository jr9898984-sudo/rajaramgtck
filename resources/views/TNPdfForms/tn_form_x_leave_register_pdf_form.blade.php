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
                                                    The Tamil Nadu Shops and Establishment Rules, 1948
                                                </div>
                                            </th>
                                        </tr>

                                        <tr>
                                            <th style="text-align: left;" colspan="3">Name and Address of the Establishment:</th>
                                            <td style="text-align: left;" colspan="8">
                                                @php
                                                    $firstEmployee = null;

                                                    if(isset($tnDetails) && $tnDetails->isNotEmpty()) {
                                                        $firstMonthDetails = $tnDetails->first();

                                                        if(is_array($firstMonthDetails) && !empty($firstMonthDetails)) {
                                                            $candidate = reset($firstMonthDetails);
                                                            if(is_array($candidate)) {
                                                                $firstEmployee = $candidate;
                                                            }
                                                        }
                                                    }
                                                @endphp

                                                @if($firstEmployee)
                                                    {{ $firstEmployee['branch_name'] ?? 'No company name available' }},<br>
                                                    {{ $firstEmployee['branch_address'] ?? 'No branch address available' }} - 
                                                    {{ $firstEmployee['location_code'] ?? 'No location code available' }},
                                                    {{ $firstEmployee['state_name'] ?? 'No state available' }}
                                                @else
                                                    No employee details available.
                                                @endif
                                            </td>

                                            <th style="text-align: center;" colspan="4">
                                                <strong>Month:</strong>
                                                @if($firstEmployee && !empty($firstEmployee['monthly_start_date']))
                                                    {{ \Carbon\Carbon::parse($firstEmployee['monthly_start_date'])->format('F') }}
                                                @else
                                                    No month available.
                                                @endif
                                            </th>

                                            <th style="text-align: center;" colspan="9">
                                                <strong>Year:</strong>
                                                @if($firstEmployee && !empty($firstEmployee['monthly_start_date']))
                                                    {{ \Carbon\Carbon::parse($firstEmployee['monthly_start_date'])->format('Y') }}
                                                @else
                                                    No year available.
                                                @endif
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
                                    @php $hasData = false; @endphp

                                    @if((is_array($tnDetails) && !empty($tnDetails)) || (is_object($tnDetails) && $tnDetails->isNotEmpty()))
                                        @php $hasEmployee = false; @endphp

                                        @foreach ($tnDetails as $month => $employees)
                                            @foreach ($employees as $item)
                                                @if(isset($item['employee_id']) && !empty($item['employee_id']))
                                                    @php $hasEmployee = true; @endphp
                                                    <tr>
                                                        <td>{{ $i++ }}</td>
                                                        <td>{{ isset($item['fullname']) ? $item['fullname'] : 'No full name available' }}</td>
                                                        <td>{{ isset($item['employee_id']) ? $item['employee_id'] : 'No employee ID' }}</td>

                                                        <!-- PL (Previous Leave Balance) -->
                                                        <td>{{ isset($item['pl_balance_previous_month']) ? $item['pl_balance_previous_month'] : 0 }}</td>
                                                        <td>{{ isset($item['pl_earned_current_month']) ? $item['pl_earned_current_month'] : 0 }}</td>
                                                        <td>{{ isset($item['pl_availed_current_month']) ? $item['pl_availed_current_month'] : 0 }}</td>
                                                        <td>{{ isset($item['pl_balance_end_of_month']) ? $item['pl_balance_end_of_month'] : 0 }}</td>

                                                        <!-- SL (Sick Leave) -->
                                                        <td>0</td>
                                                        <td>{{ isset($item['sl_availed_current_month']) ? $item['sl_availed_current_month'] : 0 }}</td>
                                                        <td>0</td>

                                                        <!-- CL (Casual Leave) -->
                                                        <td>{{ isset($item['cl_balance_previous_month']) ? $item['cl_balance_previous_month'] : 1 }}</td>
                                                        <td>{{ isset($item['cl_availed_current_month']) ? $item['cl_availed_current_month'] : 0 }}</td>
                                                        <td>{{ isset($item['cl_balance_end_of_month']) ? $item['cl_balance_end_of_month'] : 1 }}</td>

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
                                                        <td>NIL</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @endforeach

                                        {{-- If no employee_id found at all, show one full NIL row --}}
                                        @if(!$hasEmployee)
                                            <tr>
                                                @for ($j = 0; $j < 24; $j++)
                                                    <td>NIL</td>
                                                @endfor
                                            </tr>
                                        @endif

                                    @else
                                        <tr>
                                            @for ($j = 0; $j < 24; $j++)
                                                <td>NIL</td>
                                            @endfor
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


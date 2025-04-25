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
                                        <td colspan="17" style="font-weight: bold;"> @if (isset($details) && count($details) > 0)
                                            {{ isset($details[0]['company_name']) ? $details[0]['company_name'] : 'Nill' }}, <br>
                                            {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'Nill' }} -
                                            {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'Nill' }},
                                            {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'Nill' }}
                                        @endif

                                    </tr>
                                    <tr>
                                        <td colspan="4">For the month of</td>
                                        <td colspan="17">@if (isset($details[0]['monthly_start_date']))
                                        {{ isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') : 'Nill' }}
                                        @else
                                            Nill
                                        @endif
                                        </td>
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
                                        @for ($i = 1; $i <= 21; $i++)
                                            <td>{{ $i }}</td>
                                        @endfor
                                    </tr>

                                    @if (isset($details) && count($details))
                                        @foreach ($details as $index => $item)
                                        <tr style="text-align: center;">
                                            <td>{{ $loop->iteration }}</td>
                                            <td style="text-align: left;">{{ isset($item['fullname']) ? $item['fullname'] : 'Nil' }}</td>
                                            <td>{{ isset($item['employee_id']) ? $item['employee_id'] : 'Nil' }}</td>
                                            <td style="text-align: left;">{{ isset($item['designation_name']) ? $item['designation_name'] : 'Nil' }}</td>
                                            <td>{{ isset($item['total_basic']) ? $item['total_basic'] : 0 }}</td>
                                            <td>{{ isset($item['ot']) ? $item['ot'] : 0 }}</td>
                                            <td>{{ isset($item['allowance']) ? $item['allowance'] : 0 }}</td>
                                            <td>0</td>
                                            <td>{{ isset($item['earned_wages_total']) ? $item['earned_wages_total'] : 0 }}</td>
                                            <td>{{ isset($item['fines']) ? $item['fines'] : 0 }}</td>
                                            <td>{{ isset($item['deductions_total']) ? $item['deductions_total'] : 0 }}</td>
                                            <td>{{ isset($item['deductions_total']) ? $item['deductions_total'] : 0 }}</td>
                                            <td>{{ isset($item['total_basic']) ? $item['total_basic'] : 0 }}</td>
                                            <td>{{ isset($item['ot']) ? $item['ot'] : 0 }}</td>
                                            <td>{{ isset($item['total_allowance_deductions']) ? $item['total_allowance_deductions'] : 0 }}</td>
                                            <td>0</td>
                                            <td>{{ isset($item['net_payable']) ? $item['net_payable'] : 0 }}</td>
                                            <td>{{ isset($item['basicwagesbalance']) ? $item['basicwagesbalance'] : 0 }}</td>
                                            <td>{{ isset($item['otbalance']) ? $item['otbalance'] : 0 }}</td>
                                            <td>{{ isset($item['bonusbalance']) ? $item['bonusbalance'] : 0 }}</td>
                                            <td>{{ isset($item['daVdabalance']) ? $item['daVdabalance'] : 0 }}</td>
                                        </tr>

                                        @endforeach

                                        <tr style="height: 80px;">
                                            <th colspan="4">Total</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['total_basic'] ?? null) ? (float)$item['total_basic'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['ot'] ?? null) ? (float)$item['ot'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['allowance'] ?? null) ? (float)$item['allowance'] : 0) }}</th>
                                            <th>0</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['earned_wages_total'] ?? null) ? (float)$item['earned_wages_total'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['fines'] ?? null) ? (float)$item['fines'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['deductions_total'] ?? null) ? (float)$item['deductions_total'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['deductions_total'] ?? null) ? (float)$item['deductions_total'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['total_basic'] ?? null) ? (float)$item['total_basic'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['ot'] ?? null) ? (float)$item['ot'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['total_allowance_deductions'] ?? null) ? (float)$item['total_allowance_deductions'] : 0) }}</th>
                                            <th>0</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['net_payable'] ?? null) ? (float)$item['net_payable'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['basicwagesbalance'] ?? null) ? (float)$item['basicwagesbalance'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['otbalance'] ?? null) ? (float)$item['otbalance'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['bonusbalance'] ?? null) ? (float)$item['bonusbalance'] : 0) }}</th>
                                            <th>{{ $details->sum(fn($item) => is_numeric($item['daVdabalance'] ?? null) ? (float)$item['daVdabalance'] : 0) }}</th>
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


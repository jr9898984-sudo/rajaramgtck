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
                                                The Karnataka Labour Welfare Fund Rules, 1968
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <td colspan="4">Name and Address of Establishment</td>
                                        <td colspan="17" style="font-weight: bold;">
                                            @if(isset($details) && count($details) > 0)
                                                {{ $details[0]['branch_name'] ?? 'NIL' }}, <br>
                                                {{ $details[0]['branch_address'] ?? 'NIL' }} -
                                                {{ $details[0]['location_code'] ?? 'NIL' }},
                                                {{ $details[0]['state_name'] ?? 'NIL' }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4">For the month of</td>
                                        <td colspan="17">{{ $details[0]['year'] ?? 'NIL' }}</td>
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
                                </thead>

                                <tbody>
                                    @php
                                        $hasEmployeeId = isset($details) && collect($details)->contains(fn($item) => !empty($item['employee_id']));
                                    @endphp

                                    @if($hasEmployeeId)
                                        @foreach($details as $item)
                                            <tr style="text-align: center;">
                                                <td>{{ $loop->iteration }}</td>
                                                <td style="text-align: left;">{{ $item['fullname'] ?? 'NIL' }}</td>
                                                <td>{{ $item['employee_id'] ?? 'NIL' }}</td>
                                                <td style="text-align: left;">{{ $item['designation_name'] ?? 'NIL' }}</td>
                                                <td>{{ $item['total_basic'] ?? 0 }}</td>
                                                <td>{{ $item['ot'] ?? 0 }}</td>
                                                <td>{{ $item['allowance'] ?? 0 }}</td>
                                                <td>0</td>
                                                <td>{{ $item['earned_wages_total'] ?? 0 }}</td>
                                                <td>{{ $item['fines'] ?? 0 }}</td>
                                                <td>{{ $item['deductions_total'] ?? 0 }}</td>
                                                <td>{{ $item['deductions_total'] ?? 0 }}</td>
                                                <td>{{ $item['total_basic'] ?? 0 }}</td>
                                                <td>{{ $item['ot'] ?? 0 }}</td>
                                                <td>{{ $item['total_allowance_deductions'] ?? 0 }}</td>
                                                <td>0</td>
                                                <td>{{ $item['net_payable'] ?? 0 }}</td>
                                                <td>{{ $item['basicwagesbalance'] ?? 0 }}</td>
                                                <td>{{ $item['otbalance'] ?? 0 }}</td>
                                                <td>{{ $item['bonusbalance'] ?? 0 }}</td>
                                                <td>{{ $item['daVdabalance'] ?? 0 }}</td>
                                            </tr>
                                        @endforeach

                                        {{-- Totals Row --}}
                                        <tr style="height: 80px;">
                                            <th colspan="4">Total</th>
                                            @foreach([
                                                'total_basic', 'ot', 'allowance', 'dummy', 'earned_wages_total',
                                                'fines', 'deductions_total', 'deductions_total', 'total_basic',
                                                'ot', 'total_allowance_deductions', 'dummy', 'net_payable',
                                                'basicwagesbalance', 'otbalance', 'bonusbalance', 'daVdabalance'
                                            ] as $field)
                                                <th>
                                                    @if($field === 'dummy')
                                                        0
                                                    @else
                                                        {{ $details->sum(fn($item) => is_numeric($item[$field] ?? null) ? (float)$item[$field] : 0) }}
                                                    @endif
                                                </th>
                                            @endforeach
                                        </tr>
                                    @else
                                        {{-- No employee_id present at all, show all NIL --}}
                                        <tr>
                                            @for($j = 0; $j < 21; $j++)
                                                <td style="text-align: center;">NIL</td>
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


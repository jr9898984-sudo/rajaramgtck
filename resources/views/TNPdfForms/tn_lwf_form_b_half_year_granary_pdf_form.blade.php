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
                                        <th colspan="7" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                        Form " B "<br>&nbsp; (See rule 29) <br>
                                        Register of wages
                                        <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            The Tamilnadu Labour Welfare Fund Act, 1972 and Rules, 1973
                                            </span>
                                        </th>
                                    </tr>
                                  
                                    
                                    <tr>
                                        <th colspan="2" style="text-align: left;">Name and Address of the
                                        establishment</th>
                                        <td colspan="5" style="text-align: left;"> 
                                        @if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif 
                                                  
                                            </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" style="text-align: left;">For the year of</th>
                                        <td colspan="5"  style="text-align: left;"> 
                                        @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('Y') }}

                                                @endif 
                                                  
                                            </td>
                                    </tr>
                                        
                                    <tr style="text-align: center;">
                                        <th rowspan="3">For the period of</th>
                                        <th rowspan="3">Total number of employees</th>
                                        <th rowspan="3">Total emoluments payable during the month including basic wages, D.A, O.T., and bonus</th>
                                        <th colspan="2">Amounts deducted during the month</th>
                                        <th rowspan="3">Amount actually paid during the month</th>
                                        <th rowspan="3">Balance due to the employees</th>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <th>Fine</th>
                                        <th>Other deductions</th>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <th>(a)</th>
                                        <th>(b)</th>
                                    </tr>

                                               
                                    
                                          
                                </thead>
                                <tbody>
                                <tr style="text-align: center;">
                                        <th>(1)</th>
                                        <th>(2)</th>
                                        <th>(3)</th>
                                        <th colspan="2">(4)</th>
                                        <th>(5)</th>
                                        <th>(6)</th>
                                       
                                      
                                        
                                        
                                        </tr>
                                        @if (isset($details) && count($details))
                                            @php
                                                // Safely get the year
                                                $year = isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('Y') : 'NIL';

                                                // Safely get values with fallback defaults
                                                $employeeCountForState = isset($details[0]['employee_count_for_state']) ? $details[0]['employee_count_for_state'] : 'NIL';
                                                $totalEmolumentsPayable = isset($details[0]['total_emoluments_payable']) ? $details[0]['total_emoluments_payable'] : 0;
                                                $totalFines = isset($details[0]['total_fines']) ? $details[0]['total_fines'] : 0;
                                                $totalDeductions = isset($details[0]['total_deductions']) ? $details[0]['total_deductions'] : 0;
                                                $totalnetpayable = isset($details[0]['total_net_payable']) ? $details[0]['total_net_payable'] : 0;

                                                $currentMonth = isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('m') : 'NIL';
                                            @endphp

                                            @foreach (range(7, 12) as $month)
                                                @php
                                                    $isCurrentMonth = false;
                                                    $monthName = \Carbon\Carbon::createFromFormat('m', $month)->format('M');

                                                    // Check for matching month in the data
                                                    foreach ($details as $item) {
                                                        if (isset($item['monthly_start_date'])) {
                                                            $itemMonth = \Carbon\Carbon::parse($item['monthly_start_date'])->format('m');
                                                            if ($itemMonth == $month) {
                                                                $isCurrentMonth = true;
                                                                break;
                                                            }
                                                        }
                                                    }

                                                    // Calculate balance due
                                                    $balanceDue = 0;
                                                    if ($isCurrentMonth) {
                                                        $balanceDue = ($totalFines + $totalDeductions + $totalnetpayable) - $totalEmolumentsPayable;
                                                    }
                                                @endphp

                                                <tr style="text-align: center;">
                                                    <th style="text-align: left;">{{ $monthName }}-{{ $year }}</th>
                                                    @if ($isCurrentMonth)
                                                        <td>{{ $employeeCountForState }}</td>
                                                        <td>{{ $totalEmolumentsPayable }}</td>
                                                        <td>{{ $totalFines }}</td>
                                                        <td>{{ $totalDeductions }}</td>
                                                        <td>{{ $totalnetpayable }}</td>
                                                        <td>{{ $balanceDue }}</td>
                                                    @else
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                        <td>NIL</td>
                                                    @endif
                                                </tr>
                                            @endforeach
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


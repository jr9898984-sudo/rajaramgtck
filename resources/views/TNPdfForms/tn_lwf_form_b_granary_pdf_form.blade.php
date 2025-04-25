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
                                       
                                      
                                        
                                        
                                        <tr>
                                @if (isset($details) && count($details))
                                    @php
                                        // Get the year from the first item's monthly_start_date
                                        $year = isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('Y') : 'NIL';

                                        // Get employee count, total emoluments, fines, and deductions for the first item
                                        $employeeCountForState = isset($details[0]['employee_count_for_state']) ? $details[0]['employee_count_for_state'] : 'NIL';
                                        $totalEmolumentsPayable = isset($details[0]['total_emoluments_payable']) ? $details[0]['total_emoluments_payable'] : 0;
                                        $totalFines = isset($details[0]['total_fines']) && is_numeric($details[0]['total_fines']) ? (int) $details[0]['total_fines'] : 0; // ✅ FIXED HERE
                                        $totalDeductions = isset($details[0]['total_deductions']) ? $details[0]['total_deductions'] : 0;
                                        $totalNetPayable = isset($details[0]['total_net_payable']) ? $details[0]['total_net_payable'] : 0; // Assuming total earned wages is included

                                        // Get the current month from the passed data
                                        $currentMonth = isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('m') : 'NIL';
                                    @endphp

                                    @foreach (range(1, 6) as $month)
                                        @php
                                            // Initialize flag to check if data exists for this month
                                            $isCurrentMonth = false;
                                            $monthName = \Carbon\Carbon::createFromFormat('m', $month)->format('M');

                                            // Loop through details to check if there is data for the current month
                                            foreach ($details as $item) {
                                                $itemMonth = isset($item['monthly_start_date']) ? \Carbon\Carbon::parse($item['monthly_start_date'])->format('m') : 'NIL';
                                                if ($itemMonth == $month) {
                                                    $isCurrentMonth = true;
                                                    break;
                                                }
                                            }

                                            // Calculate balance due if data is available
                                            $balanceDue = 0;
                                            if ($isCurrentMonth) {
                                                $balanceDue = ($totalFines + $totalDeductions + $totalNetPayable) - $totalEmolumentsPayable;
                                            }
                                        @endphp
                                        
                                        <tr style="text-align: center;">
                                            <th style="text-align: left;">{{ $monthName }}-{{ $year }}</th>
                                            @if ($isCurrentMonth)
                                                <td>{{ $employeeCountForState }}</td> <!-- Display employee count -->
                                                <td>{{ $totalEmolumentsPayable }}</td> <!-- Total emoluments -->
                                                <td>{{ $totalFines }}</td> <!-- Total fines -->
                                                <td>{{ $totalDeductions }}</td> <!-- Total deductions -->
                                                <td>{{ $totalNetPayable }}</td> <!-- Display total earned wages -->
                                                <td>{{ $balanceDue }}</td>
                                            @else
                                                <td>NIL</td>
                                                <td>NIL</td>
                                                <td>NIL</td>
                                                <td>NIL</td>
                                                <td>NIL</td> <!-- Add NIL for earned wages when not current month -->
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


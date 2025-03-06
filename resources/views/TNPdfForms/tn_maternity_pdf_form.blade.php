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
                              
                                    <tr>
                                        <th colspan="7" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM 'A' <br>&nbsp; (See Sub-rule (1) of rule 3)
                                            <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            Muster Roll <br>
                                            The Maternity Benefit Act, 1961 And (Tamil Nadu) Rules, 1967
                                            </span>
                                        </th>
                                    </tr>
                              
                                <tbody>
                                    <tr>
                                        <td colspan="3"  style="font-weight: bold;text-align: left;" >Name and Address of Establishment</td>
                                        <td colspan="4"  style=" text-align: left;"> @if (isset($details) && count($details))
                                          <h2>   {{ $details[0]['company_name'] ?? ($details[0][0]['company_name'] ?? 'No company name available') }},</h2>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                                @endif </td>
                                    </tr>
                                    <tr>
                                    <th>1</th>
                                    <th colspan="2"style="text-align: left;">Name of woman and age
                                    </th>
                                    <td colspan="4" style="text-align: left;">
                                    @if (isset($details) && count($details))
                                                {{ $details[0]['fullname'] ?? ($details[0][0]['fullname'] ?? 'No Employer name available') }},  <br>
                                                 {{ $details[0]['father_name'] ?? ($details[0][0]['father_name'] ?? 'No Employer name available') }}
                                            @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>1(a)</th>
                                    <th colspan="2"style="text-align: left;">Emp. ID</th>
                                    </td>
                                    <td colspan="4" style="text-align: left;">
                                    @if (isset($details) && count($details))
                                            {{ $details[0]['employee_id'] ?? ($details[0][0]['employee_id'] ?? 'No employee_id available') }}
                                        @else
                                            No details available
                                        @endif
                                    </td>
                                </tr>

                                    <tr>
                                        <th>2</th>
                                        <th colspan="2"style="text-align: left;">Name of husband or father</th>
                                        <td colspan="4" style="text-align: left;">   @if (isset($details) && count($details))
                                            
                                                 {{ $details[0]['father_name'] ?? ($details[0][0]['father_name'] ?? 'No Employer name available') }}
                                            @endif</td>
                                    </tr>
                                    <tr>
                                        <th>3</th>
                                        <th colspan="2" style="text-align: left;">Nature of work</th>
                                        <td colspan="4" style="text-align: left;"> @if (isset($details) && count($details))
                                        {{ $details[0]['nature_of_work'] ?? ($details[0][0]['nature_of_work'] ?? 'No Employer name available') }} @endif
                                           
                                        </td>


                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <th colspan="2" style="text-align: left;">Date on which employed</th>
                                        <td colspan="4" style="text-align: left;">   @if (isset($details) && count($details))
                                                {{ \Carbon\Carbon::parse($details[0]['group_date_of_joining'] ?? ($details[0][0]['group_date_of_joining'] ?? ''))->format('d-M-Y') ?? 'No Employer name available' }}
                                            @endif</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <th colspan="6" style="text-align: left;">Dates with month and year in which she is employed, laid off or not employed</th>
                                    </tr>
                                               
                                    
                                                                    
                                                <tr style="text-align: center;">
                                                <th></th>
                                                <th>Months</th> 
                                                <th>No. of days employed</th>
                                                <th>No. of days laid off</th>
                                                <th>No. of days not employed</th>
                                                <th colspan="2">Remarks</th>
                                            </tr>

                                                                             

                                            @php
                                                // Get employee details from JSON if available
                                                $empDetails = isset($details['emp_details']) ? json_decode($details['emp_details'], true) : [];

                                                // Check if 'maternity_start_date' exists and is not empty
                                                if (isset($details[0]['maternity_start_date']) && !empty($details[0]['maternity_start_date'])) {
                                                    // Get year and month from maternity start date
                                                    $maternityStartDate = $details[0]['maternity_start_date'];
                                                    $startYear = \Carbon\Carbon::parse($maternityStartDate)->format('Y');
                                                    $startMonth = \Carbon\Carbon::parse($maternityStartDate)->format('m'); // Start month (numeric format)

                                                    // Loop through all 12 months to display month-year and data for each month
                                                    for ($i = 0; $i < 12; $i++) {
                                                        // Calculate the month and year to display
                                                        $month = \Carbon\Carbon::parse("$startYear-01-01")->addMonths($i); // Starting from January of that year
                                                        $monthName = $month->format('F'); // Month name (e.g., January)
                                                        $year = $month->format('Y'); // Year remains the same for all months of the year

                                                        // Check if the current month is the same as the maternity start month
                                                        $isSameMonth = $month->format('m') == $startMonth;
                                            @endphp

                                            <tr style="text-align: center;">
                                                <!-- Display the month-year in the "Months" column -->
                                                <td></td>
                                                <td style="text-align: left;">{{ $monthName }} - {{ $year }}</td>

                                                <!-- Conditionally display data only for the start month -->
                                                @php
                                                    // Display the laidOffDays and loCount for the same month as maternity start date
                                                    if ($isSameMonth) {
                                                        $laidOffDays = isset($details[0]['laid_off_days']) ? $details[0]['laid_off_days'] : 0;
                                                        $loCount = isset($details[0]['lo_count']) ? $details[0]['lo_count'] : 0;
                                                    } else {
                                                        // For other months, set the values to 0 or leave them empty
                                                        $laidOffDays = 0;
                                                        $loCount = 0;
                                                    }
                                                @endphp

                                                <!-- Display the days -->
                                                <td>{{ $laidOffDays > 0 ? $laidOffDays : 'NIL' }}</td>
                                                <td>{{ $loCount > 0 ? $loCount : 'NIL' }}</td>
                                                <td>NIL</td>
                                                <td colspan="2"></td>
                                            </tr>

                                            @php
                                                    }
                                                }
                                            @endphp

                                            <tr>
                                                <th>6</th>
                                                <th colspan="4" style="text-align: left;">Date of giving notice of pregnancy</th>
                                                <td colspan="2"> @if (isset($details) && count($details))
                                        {{ $details[0]['women_notice_date'] ?? ($details[0][0]['women_notice_date'] ?? 'No Employer name available') }} @endif</td>                       
                                  </td>                       
                                            </tr>
                                            <tr>
                                                <th>7</th>
                                                <th colspan="4" style="text-align: left;">Date of giving notice of delivery</th>
                                                <td colspan="2">@if (isset($details) && count($details))
                                        {{ $details[0]['proof_of_delivery_date'] ?? ($details[0][0]['proof_of_delivery_date'] ?? 'No Employer name available') }} @endif</td>                       
                                 </td>                       
                                            </tr>
                                            <tr>
                                                <th>8</th>
                                                <th colspan="4" style="text-align: left;">Date of production of proof of birth</th>
                                                <td colspan="2"> @if (isset($details) && count($details))
                                        {{ $details[0]['proof_illness_date'] ?? ($details[0][0]['proof_illness_date'] ?? 'No Employer name available') }} @endif</td>                       
                                </td>                       
                                            </tr>
                                            <tr>
                                                <th>9</th>
                                                <th colspan="4" style="text-align: left;">Date of production of proof of death, if any</th>
                                                <td colspan="2"> @if (isset($details) && count($details))
                                        {{ $details[0]['women_died_date'] ?? ($details[0][0]['women_died_date'] ?? 'No Employer name available') }} @endif</td>                       
                               </td>                       
                                            </tr>
                                            <tr>
                                                <th>10</th>
                                                <th colspan="4" style="text-align: left;">Date on which payment was made</th>
                                                <th colspan="1">Amount</th>  
                                                <th colspan="1">Date</th>  
                                            </tr>
                                            <tr>
                                                <th>(a)</th>
                                                <th colspan="4" style="text-align: left;">Maternity benefit paid in advance, of expected delivery</th>
                                                <td colspan="1">NIL</td>  
                                                <td colspan="1">@if (isset($details) && count($details))
                                        {{ $details[0]['maternit_benefit_paid_date'] ?? ($details[0][0]['maternit_benefit_paid_date'] ?? 'No Employer name available') }} @endif</td>                       
                                                                
                                            </tr>
                                            <tr>
                                                <th>(b)</th>
                                                <th colspan="4" style="text-align: left;">Subsequent payment of maternity benefit</th>
                                                <td colspan="1">NIL</td>  
                                                <td colspan="1">@if (isset($details) && count($details))
                                        {{ $details[0]['subsequent_payment_date'] ?? ($details[0][0]['subsequent_payment_date'] ?? 'No Employer name available') }} @endif</td>                       
                                        </td>                                      
                                            </tr>
                                            <tr>
                                                <th>(c)</th>
                                                <th colspan="4" style="text-align: left;">Bonus</th>
                                                <td colspan="1">NIL</td>  
                                                <td colspan="1"> @if (isset($details) && count($details))
                                        {{ $details[0]['bonus_date'] ?? ($details[0][0]['bonus_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </td>                                      
                                            </tr>
                                            <tr>
                                                <th>(d)</th>
                                                <th colspan="4" style="text-align: left;">Leave wages as per Section 9</th>
                                                <td colspan="1">NIL </td>  
                                                <td colspan="1"> @if (isset($details) && count($details))
                                        {{ $details[0]['wages_paid_date'] ?? ($details[0][0]['wages_paid_date'] ?? 'No Employer name available') }} @endif</td>                   
                                 </td>                                      
                                            </tr>
                                            <tr>
                                                <th>(e)</th>
                                                <th colspan="4" style="text-align: left;">Leave wages as per Section 10</th>
                                                <td colspan="1">NIL</td>  
                                                <td colspan="1">@if (isset($details) && count($details))
                                        {{ $details[0]['leave_granted_date'] ?? ($details[0][0]['leave_granted_date'] ?? 'No Employer name available') }} @endif</td> 
                                    </td>                                      
                                            </tr>

                                        <td colspan="7" style="font-weight: bold;text-align: left;">Note * TF - Transfer From , TT - Transfer To , DOL - Date of Leaving</td>                       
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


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
                                    <th colspan="13" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                    Form 1 <br>&nbsp;(See rule 3) <br>
                                    Register of employees placed under suspension<br>
                                    <span style="font-weight: normal; font-size: 14px; font-weight: bold;">

                                            The Tamil Nadu Payment of Subsistence Allowance Rules, 1981         </th>
                            </span>
                                    </tr>
                                  
                                    <tr>
                                        <th  colspan="5" style="text-align: left;">Name of Establishment and postal address</th>
                                        <td colspan="8" style="text-align: left;">@if (isset($details) && count($details))
                                                {{ $details[0]['company_name'] ?? ($details[0][0]['company_name'] ?? 'No company name available') }},<br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                                @endif</td>
                                      
                                    </tr>
                                    <tr>
                                        <th  colspan="5" style="text-align: left;">    Name and residential address of the employer including the Managing Agent /
                                            Managing Director in-charge of day-to-day affairs of the establishment owned
                                            by a body corporate or Association</th>
                                        <td colspan="8" style="text-align: left;"> @if (isset($details) && count($details))
                                                {{ $details[0]['emp_name'] ?? ($details[0][0]['emp_name'] ?? 'No Employer name available') }}, Director <br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                            @endif </td>
                                    </tr>
                                  
                                    <tr>
                                        <th  colspan="5" style="text-align: left;">Month </th>
                                        <td colspan="8" style="text-align: left;">@if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['date_of_suspension'])->format('F-Y') }}

                                                @endif</td>
                                      
                                    </tr>
                                    
                                    
                    

                                
                                    
                                                <tr style="text-align: center;">
                                                <th colspan="1">SL No.</th>
                                                <th colspan="1">Employee Code</th>
                                                <th>Name and address of the employee kept under suspension</th>
                                                <th>Monthly emoluments (wages) paid to the employee</th>
                                                <th>Department in which the employee was working last and his designation</th>
                                                <th>Nature of offence committed and date of offence</th>
                                                <th>Date of suspension</th>
                                                <th>Date of revocation of suspension</th>
                                                <th>Rate at which subsistence allowance calculated and period for which calculation made</th>
                                                <th>Amount of subsistence allowance paid and the date of payment</th>
                                                <th>Whether the employee has been exonerated or awarded any punishment</th>
                                                <th>Remarks</th>
                                                <th>Signature of employee with date for receiving money or postal acknowledgement of money order</th>
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">1</th>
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
                                            </tr>

                                            <?php $i=1; ?>  
                                    @foreach($details as $detail)
                                        <tr style="text-align: center;">
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $detail->employee_id }}</td>
                                            <td>{{ $detail->fullname }} and {{ $detail->current_address_line1 }}</td>
                                            <td>{{ $detail->BASIC }}</td>
                                            <td>{{ $detail->designation_name }} and {{ $detail->department_name }}</td>
                                            <td>{{ $detail->nature_of_misconduct }} and {{ \Carbon\Carbon::parse($detail->date_of_offence)->format('d M, Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->date_of_suspension)->format('d M, Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->commencement_end_date)->format('d M, Y') }}</td>
                                            <td>{{ $detail->percentage_subsistance_allowance }} and {{ $detail->subsistence_allowance_period }} days</</td>
                                            <td>{{ $detail->amount_of_subsistance_allowance_paid }}</td>
                                            <td>{{ $detail->punishment }}</td>
                                            <td>{{ $detail->suspension_remarks }}</td>
                                            <td></td>
                                        </tr>
                                    @endforeach         
                                   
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


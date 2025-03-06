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
                                        <th colspan="13" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM 1 <br>&nbsp; [See Rule 3(3)] <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            (Register of employees placed under suspension)
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <td colspan="8">Name and Address of Establishment</td>
                                        <td colspan="5" style="font-weight: bold;">@if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif</td>

                                    </tr>
                                    <tr>
                                        <td colspan="8">Month</td>
                                        <td colspan="5">@if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['date_of_suspension'])->format('F-Y') }}

                                                @endif</td>
                                    </tr>
                                    
                                    
                                    <tr style="text-align: center;">
                                    <td rowspan="2">SL No</td>
                                    <td rowspan="2">Employee Code</td>
                                    <td rowspan="2">Emp. Name</td>
                                    <td rowspan="2">Emp. Designation</td>
                                    <td rowspan="2">Monthly wages paid to the employee</td>
                                    <td rowspan="2">Nature of misconduct and date of suspension</td>
                                    <td colspan="2">Date of enquiry</td>
                                    <td rowspan="2">Result of enquiry</td>
                                    <td rowspan="2">Percentage of subsistence allowance</td>
                                    <td rowspan="2">Amount of subsistence allowance paid</td>
                                    <td rowspan="2">Signature of the employee with date</td>
                                    <td rowspan="2">Remarks</td>
                                </tr>

                                    <!-- Deductions Columns -->
                                    <tr style="text-align: center;">
                                        <td>Commencement</td>
                                        <td>Commencement</td>
                                        
                                    </tr>


                                </thead>
                                <tbody>
                                    
                                    <?php $i=1; ?>  
                                    @foreach($details as $detail)
                                        <tr style="text-align: center;">
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $detail->employee_id }}</td>
                                            <td style="text-align: left;">{{ $detail->fullname }}</td>
                                            <td style="text-align: left;">{{ $detail->designation_name }}</td>
                                            <td>{{ $detail->BASIC }}</td>
                                            <td>{{ $detail->nature_of_misconduct }} and {{ \Carbon\Carbon::parse($detail->date_of_suspension)->format('d M, Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->commencement_start_date)->format('d M, Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->commencement_end_date)->format('d M, Y') }}</td>
                                            <td>{{ $detail->result_of_enquiry }}</td>
                                            <td>{{ $detail->percentage_subsistance_allowance }}</td>
                                            <td>{{ $detail->amount_of_subsistance_allowance_paid }}</td>
                                            <td></td>
                                            <td>{{ $detail->suspension_remarks }}</td>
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


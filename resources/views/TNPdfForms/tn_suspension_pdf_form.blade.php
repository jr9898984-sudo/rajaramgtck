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
                                                <th colspan="5" style="text-align: left;">Name of Establishment and postal address</th>
                                                <td colspan="8" style="text-align: left;">
                                                    @php 
                                                        $data = isset($details[0]) ? $details[0] : (isset($detailsnillData[0]) ? $detailsnillData[0] : []);
                                                    @endphp

                                                    {{ isset($data['company_name']) ? $data['company_name'] : 'No company name available' }},<br>
                                                    {{ isset($data['branch_address']) ? $data['branch_address'] : 'No branch name available' }} - 
                                                    {{ isset($data['location_code']) ? $data['location_code'] : 'No location code available' }}, 
                                                    {{ isset($data['state_name']) ? $data['state_name'] : 'No State available' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th colspan="5" style="text-align: left;">
                                                    Name and residential address of the employer including the Managing Agent / 
                                                    Managing Director in charge of day-to-day affairs of the establishment owned 
                                                    by a body corporate or Association
                                                </th>
                                                <td colspan="8" style="text-align: left;">
                                                    {{ isset($data['emp_name']) ? $data['emp_name'] : 'No Employer name available' }}, Director <br>
                                                    {{ isset($data['branch_address']) ? $data['branch_address'] : 'No branch name available' }} - 
                                                    {{ isset($data['location_code']) ? $data['location_code'] : 'No location code available' }}, 
                                                    {{ isset($data['state_name']) ? $data['state_name'] : 'No State available' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                    <th colspan="5" style="text-align: left;">Month</th>
                                                    <td colspan="8" style="text-align: left;">
                                                        @if (!empty($monthyear))
                                                            {{ \Carbon\Carbon::parse($monthyear)->format('F-Y') }}
                                                        @else
                                                            NIL
                                                        @endif
                                                    </td>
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
                                                @for ($i = 1; $i <= 13; $i++)
                                                    <td>{{ $i }}</td>
                                                @endfor
                                            </tr>

                                            <?php $i = 1; ?>  
                                            @if(isset($details) && !empty($details))
                                                @foreach($details as $detail)
                                                    <tr style="text-align: center;">
                                                        <td>{{ $i++ }}</td>
                                                        <td>{{ isset($detail->employee_id) ? $detail->employee_id : 'NIL' }}</td>
                                                        <td style="text-align: left;">
                                                            {{ isset($detail->fullname) ? $detail->fullname : 'NIL' }} and 
                                                            {{ isset($detail->current_address_line1) ? $detail->current_address_line1 : 'NIL' }}
                                                        </td>
                                                        <td>{{ isset($detail->BASIC) ? $detail->BASIC : 'NIL' }}</td>
                                                        <td>
                                                            {{ isset($detail->designation_name) ? $detail->designation_name : 'NIL' }} and 
                                                            {{ isset($detail->department_name) ? $detail->department_name : 'NIL' }}
                                                        </td>
                                                        <td>
                                                            {{ isset($detail->nature_of_misconduct) ? $detail->nature_of_misconduct : 'NIL' }} and 
                                                            {{ !empty($detail->date_of_offence) ? \Carbon\Carbon::parse($detail->date_of_offence)->format('d M, Y') : 'NIL' }}
                                                        </td>
                                                        <td>
                                                            {{ !empty($detail->date_of_suspension) ? \Carbon\Carbon::parse($detail->date_of_suspension)->format('d M, Y') : 'NIL' }}
                                                        </td>
                                                        <td>
                                                            {{ !empty($detail->commencement_end_date) ? \Carbon\Carbon::parse($detail->commencement_end_date)->format('d M, Y') : 'NIL' }}
                                                        </td>
                                                        <td>
                                                            {{ isset($detail->percentage_subsistance_allowance) ? $detail->percentage_subsistance_allowance : 'NIL' }} and 
                                                            {{ isset($detail->subsistence_allowance_period) ? $detail->subsistence_allowance_period : 'NIL' }} days
                                                        </td>
                                                        <td>{{ isset($detail->amount_of_subsistance_allowance_paid) ? $detail->amount_of_subsistance_allowance_paid : 'NIL' }}</td>
                                                        <td>{{ isset($detail->punishment) ? $detail->punishment : 'NIL' }}</td>
                                                        <td>{{ isset($detail->suspension_remarks) ? $detail->suspension_remarks : 'NIL' }}</td>
                                                        <td></td>
                                                    </tr>
                                                @endforeach  
                                            @else
                                                <tr>
                                                    <td colspan="13" style="text-align: center;"><b>No Suspension Data In This Month</b></td>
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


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
                                    <th colspan="24" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                    FORM U <br>&nbsp;(See sub-rule (1) of Rule 16)
                                    <br>
                                    EMPLOYEE REGISTER
                                    <br>
                                    <span style="font-weight: normal; font-size: 14px; font-weight: bold;">

                                    The Tamil Nadu Shops and Establishment Rules,1948
                                    </th>
                                </span>
                                    </tr>
                                        
                                    <tr>
                                        <th colspan="4" style="text-align: left;">Name of Establishment and postal address</th>
                                        <td colspan="8" style="text-align: left;">
                                            {{ isset($FHEDCData[0]->company_name) ? $FHEDCData[0]->company_name : '-' }},<br>
                                            {{ isset($FHEDCData[0]->branch_address) ? $FHEDCData[0]->branch_address : '-' }},
                                            - {{ isset($FHEDCData[0]->location_code) ? $FHEDCData[0]->location_code : '-' }},
                                            {{ isset($FHEDCData[0]->state_name) ? $FHEDCData[0]->state_name : '-' }}
                                        </td>
                                        <th colspan="4" style="text-align: left;">Registration Certificate No:</th>
                                        <td colspan="8" style="text-align: left;">
                                            {{ isset($FHEDCData[0]->reg_no) ? $FHEDCData[0]->reg_no : '-' }}
                                        </td>

                                    </tr>


                                    
                                                <tr style="text-align: center;">
                                                <th colspan="1">SL No.</th>
                                                <th colspan="1"> Name of the Employee </th>
                                                <th>Employee Identification No.</th>
                                                <th>Gender</th>
                                                <th>Father / Spouse Name</th>
                                                <th>Date of Birth</th>
                                                <th>Date of Entry</th>
                                                <th>Designation</th>
                                                <th>Present Address</th>
                                                <th>Permanent Address</th>
                                                <th>Employee's Provident Fund No</th>
                                                <th>Employee's State Insurance Corporation</th>
                                                <th>Aadhaar No</th>
                                                <th>Date on which Completion of 480 Days</th>
                                                <th>Date on which Made Permanent</th>
                                                <th>Period of Suspension (if any)</th>
                                                <th>Bank A/c Number, Name of Bank, Branch (IFSC Code)</th>
                                                <th>Photo</th>
                                                <th>Mobile Number</th>
                                                <th>E-mail ID</th>
                                                <th>Specimen Signature / Thumb Impression</th>
                                                <th>Date of Exit</th>
                                                <th>Reason for Exit</th>
                                                <th>Remarks</th>
                                            </tr>

                                            <tr style="text-align: center;">
                                            @for ($i = 1; $i <= 24; $i++)
                                                <th>{{ $i }}</th>
                                            @endfor
                                        </tr>


                                    <tr style="text-align: center;">
                                      
                                    @php
                                        function formatValue($value) {
                                            return empty(trim($value ?? '')) || $value === '-' ? 'NIL' : $value;
                                        }
                                    @endphp

                                    @foreach($FHEDCData as $index => $details)
                                        <tr>
                                        <td>{{ $index + 1 }}</td>
                                            <td style="text-align: left;">
                                                {{ isset($details->first_name) ? formatValue($details->first_name) : '' }}
                                                {{ isset($details->middle_name) ? formatValue($details->middle_name) : '' }}
                                                {{ isset($details->last_name) ? formatValue($details->last_name) : '' }}
                                            </td>
                                            <td>{{ isset($details->employee_id) ? formatValue($details->employee_id) : '' }}</td>
                                            <td style="text-align: left;">{{ isset($details->gender) ? formatValue($details->gender) : '' }}</td>
                                            <td style="text-align: left;">
                                                {{ isset($details->father_name) ? formatValue($details->father_name) : (isset($details->spouse_name) ? formatValue($details->spouse_name) : '') }}
                                            </td>
                                            <td>{{ isset($details->date_of_birth) ? formatValue($details->date_of_birth) : '' }}</td>
                                            <td>{{ isset($details->entity_date_of_joining) ? formatValue($details->entity_date_of_joining) : '' }}</td>
                                            <td>{{ isset($details->designation_name) ? formatValue($details->designation_name) : '' }}</td>
                                            <td>{{ isset($details->current_address_line1) ? formatValue($details->current_address_line1) : '' }}</td>
                                            <td>{{ isset($details->permanent_address_line1) ? formatValue($details->permanent_address_line1) : '' }}</td>
                                            <td>{{ isset($details->PF_NO) ? formatValue($details->PF_NO) : '' }}</td>
                                            <td>{{ isset($details->ESI_NO) ? formatValue($details->ESI_NO) : '' }}</td>
                                            <td>{{ isset($details->aadhaar_card_number) ? formatValue($details->aadhaar_card_number) : '' }}</td>
                                            <td>
                                                {{ isset($details->completion_480_days) ? \Carbon\Carbon::parse($details->completion_480_days)->format('d M Y') : '' }}
                                            </td>
                                            <td>
                                                {{ isset($details->completion_480_days) ? \Carbon\Carbon::parse($details->completion_480_days)->format('d M Y') : '' }}
                                            </td>
                                            <td>{{ isset($details->date_of_suspension) ? formatValue($details->date_of_suspension) : '' }}</td>
                                            <td>
                                                {{ implode(', ', array_filter([
                                                    isset($details->bank_account_number) ? formatValue($details->bank_account_number) : '',
                                                    isset($details->bank_name) ? formatValue($details->bank_name) : '',
                                                    isset($details->ifsc_code) ? formatValue($details->ifsc_code) : ''
                                                ])) }}
                                            </td>
                                            <td>NIL</td>
                                            <td>{{ isset($details->mobile_number) ? formatValue($details->mobile_number) : '' }}</td>
                                            <td>{{ isset($details->official_email) ? formatValue($details->official_email) : '' }}</td>
                                            <td>NIL</td>
                                            <td>{{ isset($details->employee_status_date) ? formatValue($details->employee_status_date) : '' }}</td>
                                            <td>{{ isset($details->employee_status) ? formatValue($details->employee_status) : '' }}</td>
                                            <td>{{ isset($details->REMARKS) ? formatValue($details->REMARKS) : '' }}</td>
                                        </tr>
                                    @endforeach


                                        
                                    </tr> 

                                    
                                   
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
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
                                            {{ optional($FHEDCData[0])->company_name ?: '-' }},<br>
                                            {{ optional($FHEDCData[0])->branch_address ?: '-' }},
                                            - {{ optional($FHEDCData[0])->location_code ?: '-' }},
                                            {{ optional($FHEDCData[0])->state_name ?: '-' }}
                                        </td>
                                        <th colspan="4" style="text-align: left;">Registration Certificate No:</th>
                                        <td colspan="8" style="text-align: left;">
                                            {{ optional($FHEDCData[0])->reg_no ?: '-' }}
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
                                            <td style="text-align: left;">{{ formatValue(optional($details)->first_name) }} {{ formatValue(optional($details)->middle_name) }} {{ formatValue(optional($details)->last_name) }}</td>
                                            <td>{{ formatValue(optional($details)->employee_id) }}</td>
                                            <td style="text-align: left;">{{ formatValue(optional($details)->gender) }}</td>
                                            <td style="text-align: left;">{{ formatValue(optional($details)->father_name ?: optional($details)->spouse_name) }}</td>
                                            <td>{{ formatValue(optional($details)->date_of_birth) }}</td>
                                            <td>{{ formatValue(optional($details)->entity_date_of_joining) }}</td>
                                            <td>{{ formatValue(optional($details)->designation_name) }}</td>
                                            <td>{{ formatValue(optional($details)->current_address_line1) }}</td>
                                            <td>{{ formatValue(optional($details)->permanent_address_line1) }}</td>
                                            <td>{{ formatValue(optional($details)->PF_NO) }}</td>
                                            <td>{{ formatValue(optional($details)->ESI_NO) }}</td>
                                            <td>{{ formatValue(optional($details)->aadhaar_card_number) }}</td>
                                            <td>{{ \Carbon\Carbon::parse(optional($details)->completion_480_days)->format('d M Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse(optional($details)->completion_480_days)->format('d M Y') }}</td>

                                            <td>{{ formatValue(optional($details)->date_of_suspension) }}</td>
                                            <td>{{ implode(', ', array_filter([
                                                formatValue(optional($details)->bank_account_number), 
                                                formatValue(optional($details)->bank_name), 
                                                formatValue(optional($details)->ifsc_code)
                                            ])) }}</td>
                                            <td>NIL</td>
                                            <td>{{ formatValue(optional($details)->mobile_number) }}</td>
                                            <td>{{ formatValue(optional($details)->official_email) }}</td>
                                            <td>NIL</td>
                                            <td>{{ formatValue(optional($details)->employee_status_date) }}</td>
                                            <td>{{ formatValue(optional($details)->employee_status) }}</td>
                                            <td>{{ formatValue(optional($details)->REMARKS) }}</td>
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


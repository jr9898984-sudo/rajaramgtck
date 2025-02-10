<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                    <div class="card-body">
                        
                        <div style="text-align: right; margin-top: 10px;">
                            @if(!isset($is_pdf)) <!-- Hide button when generating PDF -->
                            <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                <!-- <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">
                                    Generate PDF
                                </a>             -->
                            @endif
                        </div>
                        

                            <br>
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table style="border-collapse: collapse; width: 100%; text-align: center; border: 1px solid black;">
                                    <thead>
                                        <tr>
                                            <th colspan="30" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5; border: 1px solid black;">
                                                <div style="display: inline-block;">
                                                FORM-W <br>
                                                [See Sub-rule(1) of rule(16)]<br>
                                                Register Of Wages  <br>
                                                The Tamil Nadu Shops and Establishment Rules,1948
                                                </div>
                                            </th>

                                        </tr>
                                      
                                        
                                        <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="2">Name and Address of the Establishment:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="8">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['company_name'] ?? ($details[0][0]['company_name'] ?? 'No company name available') }},<br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                                @endif
                                        </td>
                                        <th style="border: 1px solid black; text-align: center;" colspan="20">Total Number of Persons employed :</th>
                                         </tr>
                                            <tr>
                                        <tr>
                                        <!-- Name and Address of the Employer -->
                                        <th style="border: 1px solid black; text-align: left;"  colspan="3">
                                            Name and Address of the Employer:
                                        </th>
                                        <td style="border: 1px solid black; text-align: left;"  colspan="8">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['emp_name'] ?? ($details[0][0]['emp_name'] ?? 'No Employer name available') }}, Director <br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                            @endif
                                        </td>

                                        <!-- Festival Holidays Approval -->
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">
                                            Men
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">
                                            Women
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">
                                        Male Young Person
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="7">
                                        Female Young Person 
                                        </th>
                                        
                                    </tr>

                                   

                                    

                                                                
                                    <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="3">Name of the Manager/In charge:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="8">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['branch_manager'] ?? ($details[0][0]['branch_manager'] ?? 'No registered available') }}<br>
                                            @endif                                        </td>
                                         <!-- Festival Holidays Approval -->
                                         <td style="border: 1px solid black; text-align: center;" colspan="4">
                                         @if (isset($details) && count($details))
                                                {{ $details[0]['male'] ?? ($details[0][0]['male'] ?? 'No registered available') }}<br>
                                            @endif
                                        </td>
                                        <td style="border: 1px solid black; text-align: center;" colspan="4">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['woman'] ?? ($details[0][0]['woman'] ?? 'No registered available') }}<br>
                                            @endif
                                        </td>
                                        <td style="border: 1px solid black; text-align: center;" colspan="4">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['young_male'] ?? ($details[0][0]['young_male'] ?? 'No registered available') }}<br>
                                            @endif
                                        </td>
                                        <td style="border: 1px solid black; text-align: center;" colspan="7">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['young_female'] ?? ($details[0][0]['young_female'] ?? 'No registered available') }}<br>
                                            @endif
                                        </td>
                                            </tr>
                                            <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="3"> Registration Cerificate No :</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="8">
                                        @if (isset($details) && count($details))
                                                {{ $details[0]['reg_no'] ?? ($details[0][0]['reg_no'] ?? 'No registered available') }}  <br>
                                                @endif                                        </td>
                                        <td style="border: 1px solid black; text-align: left;" colspan="8">
                                        <strong>Wage Period</strong>   Monthly
                                        </td>
                                        <td style="border: 1px solid black; text-align: left;" colspan="4">
                                         <strong> Month :</strong> @if (isset($details) && count($details))
                                        {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? ($details[0][0]['monthly_start_date'] ?? 'No registered available'))->format('M') }}
                                        @endif
                                        </td>
                                        <td style="border: 1px solid black; text-align: left;" colspan="7">
                                        <strong>Year </strong> @if (isset($details) && count($details))
                                        {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? ($details[0][0]['monthly_start_date'] ?? 'No registered available'))->format('Y') }}
                                        @endif 
                                         </td>
                                            </tr>
                                           
                                                                    
                                           
                                            <tr>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Serial Number</th>
                                                <th rowspan="3"style="border: 1px solid black; text-align: center;">Name of the Employee</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Employee Identification No.</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Number of Days Worked</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Basic Wage</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Dearness Allowance</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">House Rent Allowance</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Other Allowances (nature may be specified)</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Overtime Wages</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Overtime Wages (wages for EL availed / double wages for National Festival Holidays / wages for accumulated leave)</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Gross Wages</th>  <!-- 3 row spans for Gross Wages -->
                                                <th colspan="13" style="border: 1px solid black; text-align: center;">Deductions</th>  <!-- 12 column spans for Deductions -->
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Net Wages</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Date of Payment</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Unpaid Accumulations</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Rate at which subsistence allowance calculated and amount paid</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Receipt by Employee / Bank Transaction ID and Date</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Remarks</th>
                                            </tr>
                                            <tr>
                                            <th  colspan="7"  style="border: 1px solid black; text-align: center;">Advances</th>
                                            <th   colspan="4"style="border: 1px solid black; text-align: center;">Damages/Fine</th>
                                            <th style="border: 1px solid black; text-align: center;" rowspan="2" >Any Other Deductions</th>
                                            <th style="border: 1px solid black; text-align: center;" rowspan="2">Total Deductions</th>
                                            </tr>
                                            <tr>
                                                <th style="border: 1px solid black; text-align: center;" >Provident Fund</th>
                                                <th style="border: 1px solid black; text-align: center;">ESI</th>
                                                <th style="border: 1px solid black; text-align: center;">Labour Welfare Fund</th>
                                                <th style="border: 1px solid black; text-align: center;">Advance Paid</th>
                                                <th style="border: 1px solid black; text-align: center;">Advance Recovery Pending at Beginning of Month</th>
                                                <th style="border: 1px solid black; text-align: center;">Advance Recovered</th>
                                                <th style="border: 1px solid black; text-align: center;">Pending Recovery</th>
                                                <th style="border: 1px solid black; text-align: center;">Deduction Imposed on Damages, Loss, or Fines</th>
                                                <th style="border: 1px solid black; text-align: center;">Deduction Recovery Pending at Beginning of Month</th>
                                                <th style="border: 1px solid black; text-align: center;">Deduction Made on Damages, Loss, or Fines</th>
                                                <th style="border: 1px solid black; text-align: center;">Pending Recovery</th>
                                                
                                            
                                            </tr>
    



                                            <tr>
                                            <td style="border: 1px solid black;">1</td>
                                            <td style="border: 1px solid black;">2</td>
                                            <td style="border: 1px solid black;">3</td>
                                            <td style="border: 1px solid black;">4</td>
                                            <td style="border: 1px solid black;">5</td>
                                            <td style="border: 1px solid black;">6</td>
                                            <td style="border: 1px solid black;">7</td>
                                            <td style="border: 1px solid black;">8</td>
                                            <td style="border: 1px solid black;">9</td>
                                            <td style="border: 1px solid black;">10</td>
                                            <td style="border: 1px solid black;">11</td>

                                            <!-- Generating numbers from 12 to 22 -->
                                            <?php for ($i = 12; $i <= 24; $i++) { ?>
                                                <td style="border: 1px solid black; text-align: center; padding: 10px; min-width: 40px;">
                                                    <?php echo $i; ?>
                                                </td>
                                            <?php } ?>

                                            <!-- Manually adding columns for "Any Other Deductions" (23) and "Total Deductions" (24) -->
                                            <!-- <td style="border: 1px solid black; text-align: center;">23</td>
                                            <td style="border: 1px solid black; text-align: center;">24</td> -->

                                            <!-- Remaining columns -->
                                            <td style="border: 1px solid black;">25</td>
                                            <td style="border: 1px solid black;">26</td>
                                            <td style="border: 1px solid black;">27</td>
                                            <td style="border: 1px solid black;">28</td>
                                            <td style="border: 1px solid black;">29</td>
                                            <td style="border: 1px solid black;">30</td>
                                        </tr>
                                        @if (isset($details) && count($details))
                                            @foreach ($details as $index => $item)
                                        <tr>
                                            <td style="border: 1px solid black;">{{ $loop->iteration }}</td>
                                            <td style="border: 1px solid black;">{{ $item['fullname'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['employee_id'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['p_count'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['BASIC'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['DA_VDA'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['H_R_A'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['OTHERS'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['OT'] }}</td>
                                            <td style="border: 1px solid black;">{{ number_format($item['totalWagesForRegionalAndOptionalHolidays'], 2) }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['EARNED_WAGES_TOTAL'] }}</td>
                                            
                                            <!-- Advances (7 Columns) -->
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['PF'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['ESI'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['UNPAID_LWF'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['SAL_ADV'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['beginingOfMonth']}}</td>
                                            <td style="border: 1px solid black;">{{ $item['recovery'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['pending'] }}</td>

                                            <!-- Damages/Fine (4 Columns) -->
                                            <td style="border: 1px solid black;">{{ $item['current_damages'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['beginingOfMonth_damages'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['recovery_damages'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['pending_damages'] }}</td>

                                            <!-- Any Other Deductions (1 Column) -->
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['OTHER_DEDUCTION'] }}</td>

                                            <!-- Total Deductions (1 Column) -->
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['DEDUCTIONS_TOTAL'] }}</td>

                                            <!-- Remaining Columns -->
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['NET_PAYABLE'] }}</td>
                                            <td style="border: 1px solid black;">{{$item['emp_details']['DATE_OF_PAYMENT']}}</td>
                                            <td style="border: 1px solid black;">
                                                {{ $item['unpaid_accumulation'] }}
                                            </td>
                                            
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['SUSBSITENCE_ALLOWANCE_IF_ANY'] }}</td>
                                            <td style="border: 1px solid black;">{{ $item['emp_details']['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] }}</td>
                                            <td style="border: 1px solid black;">{{$item['emp_details']['REMARKS']}}</td>
                                        </tr>
                                        @endforeach
                                        @endif

                                        <!-- total -->
                                       
                                        <tr>
                                            <td style="border: 1px solid black;" colspan="3">Total</td>
                                            <!-- <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td> -->
                                            <td style="border: 1px solid black;">{{ $details->sum('p_count') }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum('total_basic') }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum('da_vda') }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum('hra') }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum('others') }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum('ot') }}</td>
                                            <td style="border: 1px solid black;">
                                            {{ $details->sum(function ($item) {
                                                return is_numeric($item['totalWagesForRegionalAndOptionalHolidays']) ? $item['totalWagesForRegionalAndOptionalHolidays'] : 0;}) }}
                                            </td>
                                            <td style="border: 1px solid black;">{{ $details->sum('earned_wages_total') }}</td>
                                            
                                            <!-- Advances (7 Columns) -->
                                            <td style="border: 1px solid black;">{{ $details->sum('pf') }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum('esi') }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['lwf']) ? $item['lwf'] : 0;}) }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum('sal_adv') }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['beginingOfMonth']) ? $item['beginingOfMonth'] : 0;}) }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['recovery']) ? $item['recovery'] : 0;}) }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['pending']) ? $item['pending'] : 0;}) }}</td>

                                            <!-- Damages/Fine (4 Columns) -->
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['current_damages']) ? $item['current_damages'] : 0;}) }}</td>
                                            <td style="border: 1px solid black;">
                                            {{ $details->sum(function ($item) {
                                                return is_numeric($item['beginingOfMonth_damages']) ? $item['current_damages'] : 0;}) }}
                                            </td>
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['recovery_damages']) ? $item['recovery_damages'] : 0;}) }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['pending_damages']) ? $item['pending_damages'] : 0;}) }}</td>

                                            <!-- Any Other Deductions (1 Column) -->
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['other_deduction']) ? $item['other_deduction'] : 0;}) }}</td>

                                            <!-- Total Deductions (1 Column) -->
                                            <td style="border: 1px solid black;">{{ $details->sum('deductions_total') }}</td>

                                            <!-- Remaining Columns -->
                                            <td style="border: 1px solid black;">{{ $details->sum('net_payable') }}</td>
                                            <td style="border: 1px solid black;">-</td>
                                            <td style="border: 1px solid black;">{{ $details->sum(function ($item) {
                                                return is_numeric($item['unpaid_accumulation']) ? $item['unpaid_accumulation'] : 0;}) }}</td>
                                            <td style="border: 1px solid black;">{{ $details->sum('subsistence_allow') }}</td>
                                            <td style="border: 1px solid black;">-</td>
                                            <td style="border: 1px solid black;">-</td>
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




    
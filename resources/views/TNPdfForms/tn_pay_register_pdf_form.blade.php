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
                                                <th style="border: 1px solid black; text-align: left;" colspan="3">Name and Address of the Establishment:</th>
                                                <td style="border: 1px solid black; text-align: left;" colspan="8">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : '' }},<br>
                                                        {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : '' }} - 
                                                        {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : '' }},
                                                        {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : '' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>
                                                <th style="border: 1px solid black; text-align: center;" colspan="19">Total Number of Persons employed:</th>
                                            </tr>

                                            <tr>
                                                <th style="border: 1px solid black; text-align: left;" colspan="3">Name and Address of the Employer:</th>
                                                <td style="border: 1px solid black; text-align: left;" colspan="8">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]['emp_name']) ? $details[0]['emp_name'] : '' }}, Director <br>
                                                        {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : '' }} - 
                                                        {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : '' }},
                                                        {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : '' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>

                                                <th style="border: 1px solid black; text-align: center;" colspan="4">Men</th>
                                                <th style="border: 1px solid black; text-align: center;" colspan="4">Women</th>
                                                <th style="border: 1px solid black; text-align: center;" colspan="4">Male Young Person</th>
                                                <th style="border: 1px solid black; text-align: center;" colspan="7">Female Young Person</th>
                                            </tr>

                                            <tr>
                                                <th style="border: 1px solid black; text-align: left;" colspan="3">Name of the Manager/In charge:</th>
                                                <td style="border: 1px solid black; text-align: left;" colspan="8">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]['branch_manager']) ? $details[0]['branch_manager'] : 'No registered available' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>

                                                <td style="border: 1px solid black; text-align: center;" colspan="4">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($malecount) ? $malecount : 'Nil' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>

                                                <td style="border: 1px solid black; text-align: center;" colspan="4">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($femalecount) ? $femalecount: 'Nil' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>

                                                <td style="border: 1px solid black; text-align: center;" colspan="4">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]['male_over_14']) ? $details[0]['male_over_14'] : 'Nil' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>

                                                <td style="border: 1px solid black; text-align: center;" colspan="7">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]['female_over_14']) ? $details[0]['female_over_14'] : 'Nil' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <th style="border: 1px solid black; text-align: left;" colspan="3">Registration Certificate No:</th>
                                                <td style="border: 1px solid black; text-align: left;" colspan="8">
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]['reg_no']) ? $details[0]['reg_no'] : '' }} 
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>
                                                <td style="border: 1px solid black; text-align: left;" colspan="8">
                                                    <strong>Wage Period</strong> Monthly
                                                </td>
                                                <td style="border: 1px solid black; text-align: left;" colspan="4">
                                                    <strong>Month:</strong> 
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]['monthly_start_date']) && !empty($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('M') : 'Nil' }}
                                                    @else
                                                        Nil
                                                    @endif
                                                </td>

                                                <td style="border: 1px solid black; text-align: left;" colspan="7">
                                                    <strong>Year:</strong> 
                                                    @if (isset($details) && isset($details[0]))
                                                        {{ isset($details[0]['monthly_start_date']) && !empty($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('Y') : 'Nil' }}
                                                    @else
                                                        Nil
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

                                        

                                            <!-- Remaining columns -->
                                            <td style="border: 1px solid black;">25</td>
                                            <td style="border: 1px solid black;">26</td>
                                            <td style="border: 1px solid black;">27</td>
                                            <td style="border: 1px solid black;">28</td>
                                            <td style="border: 1px solid black;">29</td>
                                            <td style="border: 1px solid black;">30</td>
                                        </tr>

                                        @php $hasEmployees = false; @endphp

                                        @forelse ($details as $index => $item)
                                            @if(isset($item['employee_ids']) && !empty($item['employee_ids']))
                                                @php $hasEmployees = true; @endphp

                                                <tr>
                                                    <td style="border: 1px solid black;">{{ $loop->iteration }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['employee_ids']) && !empty($item['employee_ids']) && $item['employee_ids'] !== '-' ? $item['employee_ids'] : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['fullname']) && !empty($item['fullname']) && $item['fullname'] !== '-' ? $item['fullname'] : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['p_count']) && is_numeric($item['p_count']) && $item['p_count'] !== '-' && (float) $item['p_count'] != 0 ? (int) round($item['p_count']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['BASIC']) && is_numeric($item['BASIC']) && $item['BASIC'] !== '-' && (float) $item['BASIC'] != 0 ? (int) round($item['BASIC']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['DA_VDA']) && is_numeric($item['DA_VDA']) && $item['DA_VDA'] !== '-' && (float) $item['DA_VDA'] != 0 ? (int) round($item['DA_VDA']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['H_R_A']) && is_numeric($item['H_R_A']) && $item['H_R_A'] !== '-' && (float) $item['H_R_A'] != 0 ? (int) round($item['H_R_A']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['OTHERS']) && is_numeric($item['OTHERS']) && $item['OTHERS'] !== '-' && (float) $item['OTHERS'] != 0 ? (int) round($item['OTHERS']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['OT']) && is_numeric($item['OT']) && $item['OT'] !== '-' && (float) $item['OT'] != 0 ? (int) round($item['OT']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['totalWagesForNationalHolidays']) && is_numeric($item['totalWagesForNationalHolidays']) && $item['totalWagesForNationalHolidays'] !== '-' && (float) $item['totalWagesForNationalHolidays'] != 0 ? (int) round($item['totalWagesForNationalHolidays']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['EARNED_WAGES_TOTAL']) && is_numeric($item['EARNED_WAGES_TOTAL']) && $item['EARNED_WAGES_TOTAL'] !== '-' ? (int) round($item['EARNED_WAGES_TOTAL']) : '0' }}</td>

                                                    <!-- Advances (7 Columns) -->
                                                    <td style="border: 1px solid black;">{{ isset($item['PF']) && is_numeric($item['PF']) && $item['PF'] !== '-' ? (int) round($item['PF']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['ESI']) && is_numeric($item['ESI']) && $item['ESI'] !== '-' ? (int) round($item['ESI']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['UNPAID_LWF']) && is_numeric($item['UNPAID_LWF']) && $item['UNPAID_LWF'] !== '-' ? (int) round($item['UNPAID_LWF']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['SAL_ADV']) && is_numeric($item['SAL_ADV']) && $item['SAL_ADV'] !== '-' ? (int) round($item['SAL_ADV']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['beginingOfMonth']) && is_numeric($item['beginingOfMonth']) && $item['beginingOfMonth'] !== '-' ? (int) round($item['beginingOfMonth']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['recovery']) && is_numeric($item['recovery']) && $item['recovery'] !== '-' ? (int) round($item['recovery']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['pending']) && is_numeric($item['pending']) && $item['pending'] !== '-' ? (int) round($item['pending']) : '0' }}</td>

                                                    <!-- Damages/Fine (4 Columns) -->
                                                    <td style="border: 1px solid black;">{{ isset($item['current_damages']) && is_numeric($item['current_damages']) && $item['current_damages'] !== '-' ? (int) round($item['current_damages']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['beginingOfMonth_damages']) && is_numeric($item['beginingOfMonth_damages']) && $item['beginingOfMonth_damages'] !== '-' ? (int) round($item['beginingOfMonth_damages']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['recovery_damages']) && is_numeric($item['recovery_damages']) && $item['recovery_damages'] !== '-' ? (int) round($item['recovery_damages']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['pending_damages']) && is_numeric($item['pending_damages']) && $item['pending_damages'] !== '-' ? (int) round($item['pending_damages']) : '0' }}</td>

                                                    <!-- Any Other Deductions -->
                                                    <td style="border: 1px solid black;">{{ isset($item['OTHER_DEDUCTION']) && is_numeric($item['OTHER_DEDUCTION']) && $item['OTHER_DEDUCTION'] !== '-' ? (int) round($item['OTHER_DEDUCTION']) : '0' }}</td>

                                                    <!-- Total Deductions -->
                                                    <td style="border: 1px solid black;">{{ isset($item['DEDUCTIONS_TOTAL']) && is_numeric($item['DEDUCTIONS_TOTAL']) && $item['DEDUCTIONS_TOTAL'] !== '-' ? (int) round($item['DEDUCTIONS_TOTAL']) : '0' }}</td>

                                                    <!-- Net Pay -->
                                                    <td style="border: 1px solid black;">{{ isset($item['NET_PAYABLE']) && is_numeric($item['NET_PAYABLE']) && $item['NET_PAYABLE'] !== '-' ? (int) round($item['NET_PAYABLE']) : '0' }}</td>

                                                    <td style="border: 1px solid black;">{{ isset($item['DATE_OF_PAYMENT']) && !empty($item['DATE_OF_PAYMENT']) && $item['DATE_OF_PAYMENT'] !== '-' ? $item['DATE_OF_PAYMENT'] : 'Nil' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['UNPAID_ACCUMULATIONS']) && is_numeric($item['UNPAID_ACCUMULATIONS']) && $item['UNPAID_ACCUMULATIONS'] !== '-' ? (int) round($item['UNPAID_ACCUMULATIONS']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['SUSBSITENCE_ALLOWANCE_IF_ANY']) && is_numeric($item['SUSBSITENCE_ALLOWANCE_IF_ANY']) && $item['SUSBSITENCE_ALLOWANCE_IF_ANY'] !== '-' ? (int) round($item['SUSBSITENCE_ALLOWANCE_IF_ANY']) : '0' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['MODE_OF_PAYMENT_CASH_CHEQUE_NO']) && !empty($item['MODE_OF_PAYMENT_CASH_CHEQUE_NO']) && $item['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] !== '-' ? $item['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] : 'Nil' }}</td>
                                                    <td style="border: 1px solid black;">{{ isset($item['REMARKS']) && !empty($item['REMARKS']) && $item['REMARKS'] !== '-' ? $item['REMARKS'] : 'Nil' }}</td>
                                                </tr>
                                            @endif
                                        @empty
                                        @endforelse

                                        {{-- If no employee rows exist, show 30 NILs --}}
                                        @if(!$hasEmployees)
                                        <tr>
                                            <td style="border: 1px solid black;;">NIL</td>
                                            <td style="border: 1px solid black;;">NIL</td>
                                            <td style="border: 1px solid black;;">NIL</td>
                                            @for ($i = 0; $i < 25; $i++)
                                                <td style="border: 1px solid black;;">0</td>
                                            @endfor
                                            <td style="border: 1px solid black;;">NIL</td>
                                            <td style="border: 1px solid black;;">NIL</td>
                                        </tr>
                                        @endif

                                        @if($hasEmployees)
                                            <!-- total -->
                                            <tr>
                                                <!-- Header -->
                                                <th style="border: 1px solid black;" colspan="3">Total</th>

                                                <!-- Wage Related Totals -->
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['p_count']) && is_numeric($d['p_count']) ? $d['p_count'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['BASIC']) && is_numeric($d['BASIC']) ? $d['BASIC'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['DA_VDA']) && is_numeric($d['DA_VDA']) ? $d['DA_VDA'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['H_R_A']) && is_numeric($d['H_R_A']) ? $d['H_R_A'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['OTHERS']) && is_numeric($d['OTHERS']) ? $d['OTHERS'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['OT']) && is_numeric($d['OT']) ? $d['OT'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['totalWagesForNationalHolidays']) && is_numeric($item['totalWagesForNationalHolidays']) ? $item['totalWagesForNationalHolidays'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['EARNED_WAGES_TOTAL']) && is_numeric($d['EARNED_WAGES_TOTAL']) ? $d['EARNED_WAGES_TOTAL'] : 0) }}
                                                </th>

                                                <!-- Statutory Deductions -->
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['PF']) && is_numeric($d['PF']) ? $d['PF'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['ESI']) && is_numeric($d['ESI']) ? $d['ESI'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['UNPAID_LWF']) && is_numeric($item['UNPAID_LWF']) ? $item['UNPAID_LWF'] : 0) }}
                                                </th>

                                                <!-- Advances -->
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['SAL_ADV']) && is_numeric($d['SAL_ADV']) ? $d['SAL_ADV'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['beginingOfMonth']) && is_numeric($item['beginingOfMonth']) ? $item['beginingOfMonth'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['recovery']) && is_numeric($item['recovery']) ? $item['recovery'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['pending']) && is_numeric($item['pending']) ? $item['pending'] : 0) }}
                                                </th>

                                                <!-- Damages / Fines -->
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['current_damages']) && is_numeric($item['current_damages']) ? $item['current_damages'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['beginingOfMonth_damages']) && is_numeric($item['beginingOfMonth_damages']) ? $item['beginingOfMonth_damages'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['recovery_damages']) && is_numeric($item['recovery_damages']) ? $item['recovery_damages'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['pending_damages']) && is_numeric($item['pending_damages']) ? $item['pending_damages'] : 0) }}
                                                </th>

                                                <!-- Other Deductions -->
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['OTHER_DEDUCTION']) && is_numeric($item['OTHER_DEDUCTION']) ? $item['OTHER_DEDUCTION'] : 0) }}
                                                </th>

                                                <!-- Total Deductions -->
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['DEDUCTIONS_TOTAL']) && is_numeric($d['DEDUCTIONS_TOTAL']) ? $d['DEDUCTIONS_TOTAL'] : 0) }}
                                                </th>

                                                <!-- Final Net Pay & Other Columns -->
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['NET_PAYABLE']) && is_numeric($d['NET_PAYABLE']) ? $d['NET_PAYABLE'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">-</th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($item) => isset($item['UNPAID_ACCUMULATIONS']) && is_numeric($item['UNPAID_ACCUMULATIONS']) ? $item['UNPAID_ACCUMULATIONS'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    {{ $details->sum(fn($d) => isset($d['SUSBSITENCE_ALLOWANCE_IF_ANY']) && is_numeric($d['SUSBSITENCE_ALLOWANCE_IF_ANY']) ? $d['SUSBSITENCE_ALLOWANCE_IF_ANY'] : 0) }}
                                                </th>
                                                <th style="border: 1px solid black;">-</th>
                                                <th style="border: 1px solid black;">-</th>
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




    
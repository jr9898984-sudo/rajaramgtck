<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Wage Register Table -->
                            <div style="text-align: right;">
                                @if(!isset($is_pdf))  <!-- Hide button when generating PDF -->
                                    <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                    <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">
                                        Generate PDF
                                    </a>
                                @endif
                            </div>
                            <br>
                    
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <tr>
                                            <th colspan="30" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    FORM 'T' <br>
                                                    Combined Muster Roll-cum-Register of Wages <br>
                                                    [See Rule 24(9-B) of the Karnataka Shops and Commercial Establishments Rules, 1963] <br>
                                                    in lieu of <br> [part II]
                                                </div>
                                            </th>
                                        </tr>
                                        <tr style="text-align: left;">
                                        <td colspan="5">Name and Address of the Establishment</td>
                                        <td colspan="10" style="font-weight: bold;">
                                            @if (isset($details) && isset($details[0]))
                                                {{ isset($details[0]['company_name']) ? $details[0]['company_name'] : '' }}, <br>
                                                {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : '' }} - 
                                                {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : '' }}, 
                                                {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : '' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                        <td colspan="5">Name and Address of the Employer</td>
                                        <td colspan="10">
                                            @if (isset($details) && isset($details[0]))
                                                {{ isset($details[0]['emp_name']) ? $details[0]['emp_name'] : '' }}, Director <br>
                                                {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : '' }} - 
                                                {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : '' }}, 
                                                {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : '' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align: left;">Month and Year</td>
                                        <td colspan="25" style="text-align: left;">
                                            @if (isset($details) && isset($details[0]) && isset($details[0]['monthly_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>

                                        <tr>
                                            <td>1</td>
                                            <td colspan="29" style="text-align: left;">Forms I and II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td colspan="29" style="text-align: left;">Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td colspan="29" style="text-align: left;">Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td colspan="29" style="text-align: left;">Form XIII of Rule 43; Forms XVII, XVIII, XIX, XX, XXI, XXII of Rule 46(2)(a), (c) and (d) of the Inter-State Migrant Workmen (Regulation of Employment and Conditions of Service) Karnataka Rules, 1981</td>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td rowspan="2">S.No</td>
                                            <td rowspan="2">E. Code</td>
                                            <td rowspan="2">Name of the Employee</td>
                                            <td colspan="13">Earned wages and other allowances</td>
                                            <td colspan="11">Deductions</td>
                                            <td rowspan="2">Net payable</td>
                                            <td rowspan="2">Mode of Payment Cash / Cheque No.</td>
                                            <td rowspan="2">Employee Signature / Thumb Impression</td>
                                        </tr>

                                        <tr>
                                            <!-- Earned Wages Columns -->
                                            <td>Basic</td><td>DA/VDA</td><td>HRA</td><td>Conv.</td><td>Med.Allow</td><td>Attendance Bonus</td><td>Spl.All</td>
                                            <td>OT</td><td>NFH</td><td>Maternity</td><td>Others</td><td>Subsistence allowance if any</td><td>Total</td>
                                            <!-- Deductions -->
                                            <td>ESI</td>
                                            <td>PF</td><td>PT</td><td>TDS</td><td>Society</td><td>Insurance</td><td>Sal.Adv</td><td>Fines</td>
                                            <td>Damages/Loss</td><td>Others</td><td>Total</td>
                                        </tr>

                                        @if (isset($details) && !empty($details))
                                            @foreach ($details as $index => $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ isset($item['employee_id']) && !empty($item['employee_id']) && $item['employee_id'] !== '-' ? $item['employee_id'] : 'Nil' }}</td>
                                                    <td style="text-align: left;">{{ isset($item['fullname']) && !empty($item['fullname']) && $item['fullname'] !== '-' ? $item['fullname'] : 'Nil' }}</td>

                                                    @php $empDetails = isset($item['emp_details']) ? $item['emp_details'] : []; @endphp

                                                    <td>{{ isset($empDetails['BASIC']) && !empty($empDetails['BASIC']) && $empDetails['BASIC'] !== '-' ? $empDetails['BASIC'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['DA_VDA']) && !empty($empDetails['DA_VDA']) && $empDetails['DA_VDA'] !== '-' ? $empDetails['DA_VDA'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['H_R_A']) && !empty($empDetails['H_R_A']) && $empDetails['H_R_A'] !== '-' ? $empDetails['H_R_A'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['CONV']) && !empty($empDetails['CONV']) && $empDetails['CONV'] !== '-' ? $empDetails['CONV'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['MED_ALLOW']) && !empty($empDetails['MED_ALLOW']) && $empDetails['MED_ALLOW'] !== '-' ? $empDetails['MED_ALLOW'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['ATTENDANCE_BONUS']) && !empty($empDetails['ATTENDANCE_BONUS']) && $empDetails['ATTENDANCE_BONUS'] !== '-' ? $empDetails['ATTENDANCE_BONUS'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['SPL_ALL']) && !empty($empDetails['SPL_ALL']) && $empDetails['SPL_ALL'] !== '-' ? $empDetails['SPL_ALL'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['OT']) && !empty($empDetails['OT']) && $empDetails['OT'] !== '-' ? $empDetails['OT'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['NFT']) && !empty($empDetails['NFT']) && $empDetails['NFT'] !== '-' ? $empDetails['NFT'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['MATERNITY_BENEFIT']) && !empty($empDetails['MATERNITY_BENEFIT']) && $empDetails['MATERNITY_BENEFIT'] !== '-' ? $empDetails['MATERNITY_BENEFIT'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['OTHERS']) && !empty($empDetails['OTHERS']) && $empDetails['OTHERS'] !== '-' ? $empDetails['OTHERS'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['SUSBSITENCE_ALLOWANCE_IF_ANY']) && !empty($empDetails['SUSBSITENCE_ALLOWANCE_IF_ANY']) && $empDetails['SUSBSITENCE_ALLOWANCE_IF_ANY'] !== '-' ? $empDetails['SUSBSITENCE_ALLOWANCE_IF_ANY'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['EARNED_WAGES_TOTAL']) && !empty($empDetails['EARNED_WAGES_TOTAL']) && $empDetails['EARNED_WAGES_TOTAL'] !== '-' ? $empDetails['EARNED_WAGES_TOTAL'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['ESI']) && !empty($empDetails['ESI']) && $empDetails['ESI'] !== '-' ? $empDetails['ESI'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['PF']) && !empty($empDetails['PF']) && $empDetails['PF'] !== '-' ? $empDetails['PF'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['PT']) && !empty($empDetails['PT']) && $empDetails['PT'] !== '-' ? $empDetails['PT'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['TDS']) && !empty($empDetails['TDS']) && $empDetails['TDS'] !== '-' ? $empDetails['TDS'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['SOCIETY']) && !empty($empDetails['SOCIETY']) && $empDetails['SOCIETY'] !== '-' ? $empDetails['SOCIETY'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['INSURANCE']) && !empty($empDetails['INSURANCE']) && $empDetails['INSURANCE'] !== '-' ? $empDetails['INSURANCE'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['SAL_ADV']) && !empty($empDetails['SAL_ADV']) && $empDetails['SAL_ADV'] !== '-' ? $empDetails['SAL_ADV'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['FINES']) && !empty($empDetails['FINES']) && $empDetails['FINES'] !== '-' ? $empDetails['FINES'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['DAMAGES_LOSS']) && !empty($empDetails['DAMAGES_LOSS']) && $empDetails['DAMAGES_LOSS'] !== '-' ? $empDetails['DAMAGES_LOSS'] : 'Nil' }}</td>
                                                    <td>0.0</td>
                                                    <td>{{ isset($empDetails['DEDUCTIONS_TOTAL']) && !empty($empDetails['DEDUCTIONS_TOTAL']) && $empDetails['DEDUCTIONS_TOTAL'] !== '-' ? $empDetails['DEDUCTIONS_TOTAL'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['NET_PAYABLE']) && !empty($empDetails['NET_PAYABLE']) && $empDetails['NET_PAYABLE'] !== '-' ? $empDetails['NET_PAYABLE'] : 'Nil' }}</td>
                                                    <td>{{ isset($empDetails['MODE_OF_PAYMENT_CASH_CHEQUE_NO']) && !empty($empDetails['MODE_OF_PAYMENT_CASH_CHEQUE_NO']) && $empDetails['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] !== '-' ? $empDetails['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] : 'Nil' }}</td>
                                                    <td></td>
                                                </tr>
                                            @endforeach
                                        @endif
                                        <tr style="height: 80px;">
                                        <th colspan="3">Total</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['total_basic']) ? $d['total_basic'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['da_vda']) ? $d['da_vda'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['hra']) ? $d['hra'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['conv']) ? $d['conv'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['med_allow']) ? $d['med_allow'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['attendance_bonus']) ? $d['attendance_bonus'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['spl_all']) ? $d['spl_all'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['ot']) ? $d['ot'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['nft']) ? $d['nft'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['maternity_benefit']) ? $d['maternity_benefit'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['others']) ? $d['others'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['subsistence_allow']) ? $d['subsistence_allow'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['earned_wages_total']) ? $d['earned_wages_total'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['esi']) ? $d['esi'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['pf']) ? $d['pf'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['pt']) ? $d['pt'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['tds']) ? $d['tds'] : 0) }}</th>
                                        <th>-</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['insurance']) ? $d['insurance'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['sal_adv']) ? $d['sal_adv'] : 0) }}</th>
                                        <th>-</th>
                                        <th>-</th>
                                        <th>-</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['deductions_total']) ? $d['deductions_total'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['net_payable']) ? $d['net_payable'] : 0) }}</th>
                                        <th>-</th>
                                        <th></th>
                                    </tr>


                                        <tr>
                                            <th colspan="30">
                                                <div style="text-align: left;">
                                                    <br><br> Other Allowances:
                                                    <br><br> Other Deductions
                                                </div>
                                                <div style="text-align: right;">
                                                    Signature of Employer / Manager / Contractor / Authorised Person
                                                </div>
                                            </th>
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
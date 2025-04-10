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
                                                    <td>{{ isset($item['employee_ids']) && !empty($item['employee_ids']) && $item['employee_ids'] !== '-' ? $item['employee_ids'] : 'Nil' }}</td>
                                                    <td style="text-align: left;">{{ isset($item['fullname']) && !empty($item['fullname']) && $item['fullname'] !== '-' ? $item['fullname'] : 'Nil' }}</td>
                                                    
                                                    <td>{{ isset($item['BASIC']) && is_numeric($item['BASIC']) && $item['BASIC'] !== '-' && (float) $item['BASIC'] != 0 ? (int) round($item['BASIC']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['DA_VDA']) && is_numeric($item['DA_VDA']) && $item['DA_VDA'] !== '-' && (float) $item['DA_VDA'] != 0 ? (int) round($item['DA_VDA']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['H_R_A']) && is_numeric($item['H_R_A']) && $item['H_R_A'] !== '-' && (float) $item['H_R_A'] != 0 ? (int) round($item['H_R_A']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['CONV']) && is_numeric($item['CONV']) && $item['CONV'] !== '-' && (float) $item['CONV'] != 0 ? (int) round($item['CONV']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['MED_ALLOW']) && is_numeric($item['MED_ALLOW']) && $item['MED_ALLOW'] !== '-' && (float) $item['MED_ALLOW'] != 0 ? (int) round($item['MED_ALLOW']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['ATTENDANCE_BONUS']) && is_numeric($item['ATTENDANCE_BONUS']) && $item['ATTENDANCE_BONUS'] !== '-' && (float) $item['ATTENDANCE_BONUS'] != 0 ? (int) round($item['ATTENDANCE_BONUS']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['SPL_ALL']) && is_numeric($item['SPL_ALL']) && $item['SPL_ALL'] !== '-' && (float) $item['SPL_ALL'] != 0 ? (int) round($item['SPL_ALL']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['OT']) && is_numeric($item['OT']) && $item['OT'] !== '-' && (float) $item['OT'] != 0 ? (int) round($item['OT']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['NFT']) && is_numeric($item['NFT']) && $item['NFT'] !== '-' && (float) $item['NFT'] != 0 ? (int) round($item['NFT']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['MATERNITY_BENEFIT']) && is_numeric($item['MATERNITY_BENEFIT']) && $item['MATERNITY_BENEFIT'] !== '-' && (float) $item['MATERNITY_BENEFIT'] != 0 ? (int) round($item['MATERNITY_BENEFIT']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['OTHERS']) && is_numeric($item['OTHERS']) && $item['OTHERS'] !== '-' && (float) $item['OTHERS'] != 0 ? (int) round($item['OTHERS']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['SUSBSITENCE_ALLOWANCE_IF_ANY']) && is_numeric($item['SUSBSITENCE_ALLOWANCE_IF_ANY']) && $item['SUSBSITENCE_ALLOWANCE_IF_ANY'] !== '-' && (float) $item['SUSBSITENCE_ALLOWANCE_IF_ANY'] != 0 ? (int) round($item['SUSBSITENCE_ALLOWANCE_IF_ANY']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['EARNED_WAGES_TOTAL']) && is_numeric($item['EARNED_WAGES_TOTAL']) && $item['EARNED_WAGES_TOTAL'] !== '-' && (float) $item['EARNED_WAGES_TOTAL'] != 0 ? (int) round($item['EARNED_WAGES_TOTAL']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['ESI']) && is_numeric($item['ESI']) && $item['ESI'] !== '-' && (float) $item['ESI'] != 0 ? (int) round($item['ESI']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['PF']) && is_numeric($item['PF']) && $item['PF'] !== '-' && (float) $item['PF'] != 0 ? (int) round($item['PF']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['PT']) && is_numeric($item['PT']) && $item['PT'] !== '-' && (float) $item['PT'] != 0 ? (int) round($item['PT']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['TDS']) && is_numeric($item['TDS']) && $item['TDS'] !== '-' && (float) $item['TDS'] != 0 ? (int) round($item['TDS']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['SOCIETY']) && is_numeric($item['SOCIETY']) && $item['SOCIETY'] !== '-' && (float) $item['SOCIETY'] != 0 ? (int) round($item['SOCIETY']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['INSURANCE']) && is_numeric($item['INSURANCE']) && $item['INSURANCE'] !== '-' && (float) $item['INSURANCE'] != 0 ? (int) round($item['INSURANCE']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['SAL_ADV']) && is_numeric($item['SAL_ADV']) && $item['SAL_ADV'] !== '-' && (float) $item['SAL_ADV'] != 0 ? (int) round($item['SAL_ADV']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['FINES']) && is_numeric($item['FINES']) && $item['FINES'] !== '-' && (float) $item['FINES'] != 0 ? (int) round($item['FINES']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['DAMAGES_LOSS']) && is_numeric($item['DAMAGES_LOSS']) && $item['DAMAGES_LOSS'] !== '-' && (float) $item['DAMAGES_LOSS'] != 0 ? (int) round($item['DAMAGES_LOSS']) : 'Nil' }}</td>
                                                    <td>Nil</td>
                                                    <td>{{ isset($item['DEDUCTIONS_TOTAL']) && is_numeric($item['DEDUCTIONS_TOTAL']) && $item['DEDUCTIONS_TOTAL'] !== '-' && (float) $item['DEDUCTIONS_TOTAL'] != 0 ? (int) round($item['DEDUCTIONS_TOTAL']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['NET_PAYABLE']) && is_numeric($item['NET_PAYABLE']) && $item['NET_PAYABLE'] !== '-' && (float) $item['NET_PAYABLE'] != 0 ? (int) round($item['NET_PAYABLE']) : 'Nil' }}</td>
                                                    <td>{{ isset($item['MODE_OF_PAYMENT_CASH_CHEQUE_NO']) && $item['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] !== '-' && !empty($item['MODE_OF_PAYMENT_CASH_CHEQUE_NO']) ? $item['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] : 'Nil' }}</td>
                                                    <td></td>


                                                </tr>
                                            @endforeach
                                        @endif
                                        <tr style="height: 80px;">
                                        <th colspan="3">Total</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['BASIC']) ? $d['BASIC'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['DA_VDA']) ? $d['DA_VDA'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['H_R_A']) ? $d['H_R_A'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['CONV']) ? $d['CONV'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['MED_ALLOW']) ? $d['MED_ALLOW'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['ATTENDANCE_BONUS']) ? $d['ATTENDANCE_BONUS'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['SPL_ALL']) ? $d['SPL_ALL'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['OT']) ? $d['OT'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['NFT']) ? $d['NFT'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['MATERNITY_BENEFIT']) ? $d['MATERNITY_BENEFIT'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['OTHERS']) ? $d['OTHERS'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['SUSBSITENCE_ALLOWANCE_IF_ANY']) ? $d['SUSBSITENCE_ALLOWANCE_IF_ANY'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['EARNED_WAGES_TOTAL']) ? $d['EARNED_WAGES_TOTAL'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['ESI']) ? $d['ESI'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['PF']) ? $d['PF'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['PT']) ? $d['PT'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['TDS']) ? $d['TDS'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['SOCIETY']) ? $d['SOCIETY'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['INSURANCE']) ? $d['INSURANCE'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['SAL_ADV']) ? $d['SAL_ADV'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['FINES']) ? $d['FINES'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['DAMAGES_LOSS']) ? $d['DAMAGES_LOSS'] : 0) }}</th>
                                        <th>0.0</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['DEDUCTIONS_TOTAL']) ? $d['DEDUCTIONS_TOTAL'] : 0) }}</th>
                                        <th>{{ $details->sum(fn($d) => is_numeric($d['NET_PAYABLE']) ? $d['NET_PAYABLE'] : 0) }}</th>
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
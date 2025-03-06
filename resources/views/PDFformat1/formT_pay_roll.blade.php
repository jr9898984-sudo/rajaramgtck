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
                                            <td colspan="5" >Name and Address of the Establishment</td>
                                            <td colspan="10" style="font-weight: bold;">
                                                @if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif
                                            </td>
                                            <td colspan="5">Name and Address of the Employer</td>
                                            <td colspan="10">
                                            @if (isset($details) && count($details))
                                                    {{ $details[0]['emp_name'] }}, Director <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="5" style="text-align: left;">Month and year</td>
                                            <td colspan="25" style="text-align: left;">@if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') }}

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

                                        @if (isset($details) && count($details))
                                            @foreach ($details as $index => $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item['employee_id'] }}</td>
                                                <td style="text-align: left;">{{ $item['fullname'] }}</td>

                                                <!-- Access the decoded emp_details properties correctly -->
                                                <td>{{ $item['emp_details']['BASIC'] }}</td>
                                                <td>{{ $item['emp_details']['DA_VDA'] }}</td>
                                                <td>{{ $item['emp_details']['H_R_A'] }}</td>
                                                <td>{{ $item['emp_details']['CONV.'] }}</td>
                                                <td>{{ $item['emp_details']['MED_ALLOW'] }}</td>
                                                <td>{{ $item['emp_details']['ATTENDANCE_BONUS'] }}</td>
                                                <td>{{ $item['emp_details']['SPL_ALL'] }}</td>
                                                <td>{{ $item['emp_details']['OT'] }}</td>
                                                <td>{{ $item['emp_details']['NFT'] }}</td>
                                                <td>{{ $item['emp_details']['MATERNITY_BENEFIT'] }}</td>
                                                <td>{{ $item['emp_details']['OTHERS'] }}</td>
                                                <td>{{ $item['emp_details']['SUSBSITENCE_ALLOWANCE_IF_ANY'] }}</td>
                                                <td>{{ $item['emp_details']['EARNED_WAGES_TOTAL'] }}</td>
                                                <td>{{ $item['emp_details']['ESI'] }}</td>
                                                <td>{{ $item['emp_details']['PF'] }}</td>
                                                <td>{{ $item['emp_details']['PT'] }}</td>
                                                <td>{{ $item['emp_details']['TDS'] }}</td>
                                                <td>{{ $item['emp_details']['SOCIETY'] }}</td>
                                                <td>{{ $item['emp_details']['INSURANCE'] }}</td>
                                                <td>{{ $item['emp_details']['SAL_ADV'] }}</td>
                                                <td>{{ $item['emp_details']['FINES'] }}</td>
                                                <td>{{ $item['emp_details']['DAMAGES_LOSS'] }}</td>
                                                <td>0.0</td>
                                                <td>{{ $item['emp_details']['DEDUCTIONS_TOTAL'] }}</td>
                                                <td>{{ $item['emp_details']['NET_PAYABLE'] }}</td>
                                                <td>{{ $item['emp_details']['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] }}</td>
                                                <td></td>
                                            </tr>
                                            @endforeach
                                        @endif
                                        <tr style="height: 80px;">
                                            <th colspan="3">Total</th>
                                            <th>{{ $details->sum('total_basic') }}</th>
                                            <th>{{ $details->sum('da_vda') }}</th>
                                            <th>{{ $details->sum('hra') }}</th>
                                            <th>{{ $details->sum('con') }}</th>
                                            <th>{{ $details->sum('med_allow') }}</th>
                                            <th>{{ $details->sum('attendance_bonus') }}</th>
                                            <th>{{ $details->sum('spl_all') }}</th>
                                            <th>{{ $details->sum('ot') }}</th>
                                            <th>{{ $details->sum('nft') }}</th>
                                            <th>{{ $details->sum('maternity_benefit') }}</th>
                                            <th>{{ $details->sum('others') }}</th>
                                            <th>{{ $details->sum('subsistence_allow') }}</th>
                                            <th>{{ $details->sum('earned_wages_total') }}</th>
                                            <th>{{ $details->sum('esi') }}</th>
                                            <th>{{ $details->sum('pf') }}</th>
                                            <th>{{ $details->sum('pt') }}</th>
                                            <th>{{ $details->sum('tds') }}</th>
                                            <th>-</th>
                                            <th>{{ $details->sum('insurance') }}</th>
                                            <th>{{ $details->sum('sal_adv') }}</th>
                                            <th>-</th>
                                            <th>-</th>
                                            <th>-</th>
                                            <th>{{ $details->sum('deductions_total') }}</th>
                                            <th>{{ $details->sum('net_payable') }}</th>
                                            <th>-</th> <!-- Empty cell for any additional column if needed -->
                                            <th></th> <!-- Empty cell for any additional column if needed -->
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
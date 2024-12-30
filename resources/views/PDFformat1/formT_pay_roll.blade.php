<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Wage Register Table -->
                            <div>
                                <a href="{{ url('formT-pay-roll') }}" class="btn btn-danger mt-3" target="_blank">
                                    Generate PDF
                                </a>
                            </div><br>
                    
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <tr>
                                            <th colspan="30" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    FORM 'T' <br>
                                                    Combined Muster Roll-cum-Register of Wages <br>
                                                    [See Rule 24(9-B) of the Karnataka Shops and Commercial Establishments Rules, 1963] <br>
                                                    in lieu of [part II]
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td colspan="7" style="text-align: left;">Name and address of the Establishment</td>
                                            <th colspan="10" style="text-align: left;">
                                                @if (isset($payregDetails) && count($payregDetails))
                                                    {{ $payregDetails[0]['company_name'] }},
                                                    {{ $payregDetails[0]['branch_address'] }}
                                                @endif
                                            </th>
                                            <td colspan="5">Name and address of the employer</td>
                                            <td colspan="10" style="text-align: left;">
                                                Mr. Tarun Mangal, Director <br> 
                                                Khatha No. 458/660/ 641/3/1A, Harlur Main Road, Marathahalli, Sub Zone, 
                                                Mahadevapura Zone, Ward No. 150, Bengaluru, Karnataka, 560103
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="7" style="text-align: left;">Month and year</td>
                                            <td colspan="25" style="text-align: left;">June 2023</td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: left;">1</td>
                                            <td colspan="29" style="text-align: left;">Forms I and II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958</td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: left;">2</td>
                                            <td colspan="29" style="text-align: left;">Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963</td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: left;">3</td>
                                            <td colspan="29" style="text-align: left;">Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974</td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: left;">4</td>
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

                                        @if (isset($payregDetails) && count($payregDetails))
                                            @foreach ($payregDetails as $index => $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item['employee_id'] }}</td>
                                                <td>{{ $item['fullname'] }}</td>

                                                <!-- Access the decoded emp_details properties correctly -->
                                                <td>{{ $item['emp_details']['BASIC'] }}</td>
                                                <td>0.00</td>
                                                <td>{{ $item['emp_details']['H_R_A'] }}</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>{{ $item['emp_details']['SPECIAL_ALLOWANCE'] }}</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>{{ $item['emp_details']['TOTAL_GROSS'] }}</td>
                                                <td>{{ $item['emp_details']['ESIC'] }}</td>
                                                <td>{{ $item['emp_details']['PF_WAGES'] }}</td>
                                                <td>{{ $item['emp_details']['PROF_TAX'] }}</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>0.00</td>
                                                <td>{{ $item['emp_details']['OTHER_EARNINGS'] }}</td>
                                                <td>{{ $item['emp_details']['TOTAL_GROSS'] }}</td>
                                                <td>{{ $item['emp_details']['NET_SALARY'] }}</td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            @endforeach
                                        @endif
                                        <tr style="height: 80px;">
                                            <th colspan="3">Total</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('total_basic') }}</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('hra') }}</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('totalSpecialAllowance') }}</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('total_gross') }}</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('esic') }}</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('pf_wages') }}</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('prof_tax') }}</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">0.00</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('other_earnings') }}</th>
                                            <th style="transform: rotate(-90deg);">{{ $payregDetails->sum('net_salary') }}</th>
                                            <th style="transform: rotate(-90deg);"></th> <!-- Empty cell for any additional column if needed -->
                                            <th style="transform: rotate(-90deg);"></th> <!-- Empty cell for any additional column if needed -->
                                            <th style="transform: rotate(-90deg);"></th> <!-- Empty cell for any additional column if needed -->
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

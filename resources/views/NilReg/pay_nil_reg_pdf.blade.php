<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- Action Buttons -->
                            <div style="text-align: right; margin-bottom: 10px;">
                                @if(!isset($is_pdf))  <!-- Hide button when generating PDF -->
                                    <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                    <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">Generate PDF</a>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <!-- Table Title -->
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

                                        <!-- Establishment & Employer Info -->
                                        <tr style="text-align: left;">
                                            <td colspan="5">Name and Address of the Establishment</td>
                                            <td colspan="10" style="font-weight: bold;">
                                                KN Support Services Private Limited,<br>
                                                Obeya Gusto, L367, 3rd Floor (Rear Wing), 5th Main, Sector 6, HSR Layout, Bengaluru, Karnataka - 560102.
                                            </td>
                                            <td colspan="5">Name and Address of the Employer</td>
                                            <td colspan="10">
                                                Mr Pradeep Bhaskaran Menon,<br>
                                                Obeya Gusto, L367, 3rd Floor (Rear Wing), 5th Main, Sector 6, HSR Layout, Bengaluru, Karnataka - 560102.
                                            </td>
                                        </tr>

                                        <!-- Month and Year -->
                                        <tr>
                                            <td colspan="5" style="text-align: left;">Month and Year</td>
                                            <td colspan="25" style="text-align: left;">April-2025</td>
                                        </tr>

                                        <!-- References -->
                                        <tr>
                                            <td>1</td>
                                            <td colspan="29" style="text-align:left;">Forms I and II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td colspan="29" style="text-align:left;">Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td colspan="29" style="text-align:left;">Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td colspan="29" style="text-align:left;">Form XIII of Rule 43; Forms XVII, XVIII, XIX, XX, XXI, XXII of Rule 46(2)(a), (c) and (d) of the Inter-State Migrant Workmen (Regulation of Employment and Conditions of Service) Karnataka Rules, 1981</td>
                                        </tr>

                                        <!-- Column Headers -->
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
                                            <td>ESI</td><td>PF</td><td>PT</td><td>TDS</td><td>Society</td><td>Insurance</td><td>Sal.Adv</td><td>Fines</td>
                                            <td>Damages/Loss</td><td>Others</td><td>Total</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <!-- NIL Row -->
                                        <tr>
                                            <td>1</td>
                                            @for($i = 0; $i < 29; $i++)
                                                <td>NIL</td>
                                            @endfor
                                        </tr>

                                        <!-- Footer Row -->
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

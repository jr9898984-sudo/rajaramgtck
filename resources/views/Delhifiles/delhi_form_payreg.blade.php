<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- Action Buttons -->
                            <div class="text-end">
                                @if(!isset($is_pdf))
                                    <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                    <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">Generate PDF</a>
                                @endif
                            </div>

                            <br>

                            <!-- Register Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <tr>
                                            <th colspan="16"  style="font-size: 18px; font-weight: bold;">
                                                FORM 'H' <br>
                                                Register of Employment and Remuneration of Employees <br>
                                                [See Rule 14 of Delhi Shops and Establishments Rules, 1954] <br>
                                                <span style="font-weight: normal;">(Part II)</span>
                                            </th>
                                        </tr>

                                        <tr style="text-align: left;">
                                        <td colspan="6" rowspan = "2" >Name and Address of the Establishment</td>
                                        <td colspan="6"  rowspan = "2" style="font-weight: bold;">
                                            @if (isset($details) && isset($details[0]))
                                                {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : '' }}, <br>
                                                {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : '' }} - 
                                                {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : '' }}, 
                                                {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : '' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                        <td colspan="2" >Registration Num</td>
                                        <td colspan="2">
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
                                        <td colspan="2" style="text-align: left;">Month&Year</td>
                                        <td colspan="2" style="text-align: left;">
                                            @if (isset($details) && isset($details[0]) && isset($details[0]['monthly_start_date']))
                                            {{ isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') : 'Nill' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>

                                        <!-- Table Headers -->
                                        <tr>
                                            <th colspan="4"></th>
                                            <th colspan="5">Remuneration Due</th>
                                            <th colspan="5">Less Deductions</th>
                                            <th colspan="2"></th>

                                  

                                        </tr>
                                        <tr>
                                            <th>SL.No</th>
                                            <th>Emp ID</th>
                                            <th>Name</th>
                                            <th>Designation</th>
                                            <th>Basic Salary Of wages</th>
                                            <th>Dearness Allowance</th>
                                            <th>Other Allowances, If Any</th>
                                            <th>Consolidated Salary Or Wages </th>
                                            <th>Overtime</th>
                                            <th>Advance Taken</th>
                                            <th>FinesAnd Deduction on account Damage</th>
                                            <th>Other Deduction </th>
                                            <th> Total Deduction </th>
                                            <th>Net Amount Deductions </th>
                                            <th>Employees Signature or Thumb Impression </th>
                                            <th>Date Of Payment</th>

                                        </tr>
                                         <tr>
                                            @for($i = 1; $i <= 16; $i++)
                                                <th>{{ $i }}</th>
                                            @endfor
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @if (!empty($details))
                                            @foreach ($details as $index => $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item['employee_ids'] ?? 'Nil' }}</td>
                                                    <td style="text-align: left;">{{ $item['fullname'] ?? 'Nil' }}</td>
                                                    <td>{{ $item['Designation'] ?? 'Nil' }}</td>

                                                    <td>{{ round($item['BASIC'] ?? 0) }}</td>
                                                    <td>{{ round($item['DA_VDA'] ?? 0) }}</td>
                                                    <td>{{ round($item['OTHERS'] ?? 0) }}</td>

                                                    <td>{{ round(($item['BASIC'] ?? 0) + ($item['DA_VDA'] ?? 0) + ($item['OTHERS'] ?? 0) + ($item['OT'] ?? 0)) }}</td>
                                                    <td>{{ round($item['OT'] ?? 0) }}</td>

                                                    <td>{{ round($item['SAL_ADV'] ?? 0) }}</td>
                                                    <td>{{ round(($item['FINES'] ?? 0) + ($item['DAMAGES_LOSS'] ?? 0)) }}</td>
                                                    <td>{{ round($item['OTHER_DEDUCTION'] ?? 0) }}</td>
                                                    <td>{{ round($item['DEDUCTIONS_TOTAL'] ?? 0) }}</td>
                                                    <td>{{ round($item['NET_PAYABLE'] ?? 0) }}</td>


                                                    <td></td>
                                                <td>{{ $item['DATE_OF_PAYMENT'] ?? 'Nil' }}</td>


                                                </tr>
                                            @endforeach
                                        @endif

                                    <tr style="height: 60px; font-weight: bold;">
                                            <td colspan="4">Total</td>
                                            <td>{{ round($details->sum(fn($d) => $d['BASIC'] ?? 0)) }}</td>
                                            <td>{{ round($details->sum(fn($d) => $d['DA_VDA'] ?? 0)) }}</td>
                                            <td>{{ round($details->sum(fn($d) => $d['OTHERS'] ?? 0)) }}</td>

                                            @php
                                                $consolidatedTotal = $details->sum(function ($d) {
                                                    return ($d['BASIC'] ?? 0) + ($d['DA_VDA'] ?? 0) + ($d['OTHERS'] ?? 0) + ($d['OT'] ?? 0);
                                                });
                                            @endphp
                                            <td>{{ round($consolidatedTotal) }}</td>

                                            <td>{{ round($details->sum(fn($d) => $d['OT'] ?? 0)) }}</td>

                                            <td>{{ round($details->sum(fn($d) => $d['SAL_ADV'] ?? 0)) }}</td>
                                            <td>{{ round($details->sum(fn($d) => ($d['FINES'] ?? 0) + ($d['DAMAGES_LOSS'] ?? 0))) }}</td>
                                            <td>{{ round($details->sum(fn($d) => $d['OTHER_DEDUCTION'] ?? 0)) }}</td>

                                            <td>{{ round($details->sum(fn($d) => $d['DEDUCTIONS_TOTAL'] ?? 0)) }}</td>
                                            <td>{{ round($details->sum(fn($d) => $d['NET_PAYABLE'] ?? 0)) }}</td>
                                            
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>

                                        <!-- Footer Notes -->
                                        <!-- <tr>
                                            <td colspan="16" style="text-align: left; padding: 20px;">
                                                Other Allowances: ____________________________ <br><br>
                                                Other Deductions: ____________________________
                                                <div style="text-align: right; margin-top: 40px;">
                                                    Signature of Employer / Manager / Authorised Person
                                                </div>
                                            </td>
                                        </tr> -->
                                    </tbody>
                                </table>
                            </div> <!-- .table-responsive -->

                        </div> <!-- .card-body -->
                    </div> <!-- .card -->
                </div>
            </div>
        </div>
    </div>
</div>

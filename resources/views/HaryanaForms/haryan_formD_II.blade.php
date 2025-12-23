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
                                            <th colspan="23" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    FORM D<br>
                                                    REGISTER OF WAGES OF EMPLOYEES<br>
                                                    <span style=" font-size:14px;">  [ Rule 5 of Haryana Shops and Commercial Establishments Rules, 1958 ]  </span>
                                                    </div>
                                            </th>
                                        </tr>
                                      

                                     <tr>
                                        <td colspan="5" style="text-align: left;">Name and Address of the Establishment</td>
                                        <td colspan="18" style="text-align: left;">
                                           @if (isset($details) && isset($details[0]))
                                                {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : '' }}, <br>
                                                {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : '' }} - 
                                                {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : '' }}, 
                                                {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : '' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>


                                    
                                    <tr>
                                        <td colspan="5" style="text-align: left;">Wage period</td>
                                        <td colspan="18" style="text-align: left;">
                                            @if (isset($details) && isset($details[0]) && isset($details[0]['monthly_start_date']))
                                            {{ isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') : 'Nill' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>

                                        

                                    </thead>
                                   <tbody>
                           
                                        <!-- Column Headings -->
                                        <tr>
                                            <th rowspan="3">S.No</th>
                                            <th rowspan="3">Emp Code</th>
                                            <th rowspan="3">Name of the Employee</th>
                                            <th rowspan="3">Father's / Husband's Name</th>
                                            <th rowspan="3">Wage Fixed</th>
                                            <th rowspan="3">Arrear from last month</th>

                                            <th colspan="5">Wages earned during the month</th>

                                            <th rowspan="3">Gross Wages</th>
                                            <th rowspan="3">Deductions as shown in Register E</th>

                                            <th colspan="4" rowspan="2">Other Deductions</th> <!-- EPF, ESI, LWF, Other -->
                                            
                                            <th rowspan="3">Total Deduction</th>
                                            <th rowspan="3">Advance Made on (Date)</th>
                                            <th rowspan="3"> Payment Made (Net Pay)</th>
                                            <th rowspan="3">Signature of Employee</th>
                                            <th rowspan="3">Signature of Employer</th>
                                            <th rowspan="3">Remarks</th>
                                        </tr>

                                        <tr>
                                            <th colspan="4">Ordinary</th>
                                            <th rowspan="2">Overtime</th>
                                            <!-- EPF, ESI, LWF, Other appear under Other Deductions automatically -->
                                        </tr>

                                        <tr>
                                            <th>Basic</th>
                                            <th>HRA</th>
                                            <th>Conveyance</th>
                                            <th>Other Allowances</th>

                                            <th>EPF</th>
                                            <th>ESI</th>
                                            <th>LWF</th>
                                            <th>Other Deductions</th>
                                        </tr>
                                    </thead>
                                        <tbody>
                                            @php
                                                $details = $details ?? [];
                                                $hasEmployees = false;
                                            @endphp

                                            @forelse ($details as $index => $item)
                                                @if(!empty($item['employee_ids']))
                                                    @php $hasEmployees = true; @endphp
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $item['employee_ids'] ?? 'NIL' }}</td>
                                                        <td style="text-align:left;">{{ $item['fullname'] ?? 'NIL' }}</td>
                                                        <td>{{ $item['father_name'] ?? $item['husband_name'] ?? 'NIL' }}</td>

                                                        <td>{{ (int) round($item['EARNED_WAGES_TOTAL'] ?? 0) }}</td>
                                                        <td>NIL</td>

                                                        <td>{{ (int) round($item['BASIC'] ?? 0) }}</td>
                                                        <td>{{ (int) round($item['DA_VDA'] ?? 0) }}</td>
                                                        <td>{{ (int) round($item['H_R_A'] ?? 0) }}</td>
                                                        <td>{{ (int) round($item['CONV'] ?? 0) }}</td>
                                                        <td>{{ (int) round($item['OTHERS'] ?? 0) }}</td>
                                                        <td>{{ (int) round($item['OT'] ?? 0) }}</td>

                                                        <td>NIL</td>

                                                        <td>{{ (int) round($item['PF'] ?? 0) }}</td>
                                                        <td>{{ (int) round($item['ESI'] ?? 0) }}</td>
                                                        <td>NIL</td>
                                                        <td>{{ (int) round($item['PT'] ?? 0) }}</td>
                                                        <td>{{ (int) round($item['OTHER_DEDUCTIONS'] ?? 0) }}</td>

                                                        <td>{{ (int) round($item['DEDUCTIONS_TOTAL'] ?? 0) }}</td>
                                                        <td>{{ $item['ADVANCE_DATE'] ?? 'NIL' }}</td>
                                                        <td>{{ (int) round($item['NET_PAYABLE'] ?? 0) }}</td>
                                                        <td></td>
                                                        <td>{{ $item['REMARKS'] ?? '' }}</td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <!-- No employee -->
                                                <tr>
                                                    @for ($i = 0; $i < 24; $i++)
                                                        <td style="text-align:center;">NIL</td>
                                                    @endfor
                                                </tr>
                                            @endforelse

                                            {{-- TOTAL ROW --}}
                                            @if($hasEmployees)
                                                <tr style="font-weight:bold;">
                                                    <td colspan="5">TOTAL</td>
                                                    <td>NIL</td>

                                                    <td>{{ $details->sum(fn($d) => $d['BASIC'] ?? 0) }}</td>
                                                    <td>{{ $details->sum(fn($d) => $d['DA_VDA'] ?? 0) }}</td>
                                                    <td>{{ $details->sum(fn($d) => $d['H_R_A'] ?? 0) }}</td>
                                                    <td>{{ $details->sum(fn($d) => $d['CONV'] ?? 0) }}</td>
                                                    <td>{{ $details->sum(fn($d) => $d['OTHERS'] ?? 0) }}</td>
                                                    <td>{{ $details->sum(fn($d) => $d['OT'] ?? 0) }}</td>

                                                    <td>NIL</td>

                                                    <td>{{ $details->sum(fn($d) => $d['PF'] ?? 0) }}</td>
                                                    <td>{{ $details->sum(fn($d) => $d['ESI'] ?? 0) }}</td>
                                                    <td>NIL</td>
                                                    <td>{{ $details->sum(fn($d) => $d['PT'] ?? 0) }}</td>
                                                    <td>{{ $details->sum(fn($d) => $d['OTHER_DEDUCTIONS'] ?? 0) }}</td>

                                                    <td>{{ $details->sum(fn($d) => $d['DEDUCTIONS_TOTAL'] ?? 0) }}</td>
                                                    <td>-</td>
                                                    <td>{{ $details->sum(fn($d) => $d['NET_PAYABLE'] ?? 0) }}</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            @endif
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
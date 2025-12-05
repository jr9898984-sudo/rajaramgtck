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
                  padding: 4px;
                  text-align: center;
                  font-size: 11px;
                  vertical-align: middle;
                }
                .text-left { text-align: left; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">

                  {{-- Table Head --}}
                  <thead>
                    <tr>
                      <th colspan="{{ 8 + count($details[0]['periodMonths']) * 3 + 4 }}" class="text-center" style="font-size:18px; font-weight:bold;">
                        FORM - 6<br>
                        REGISTER OF EMPLOYEES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Regulation 32 of Employees' State Insurance (General) Regulations, 1950 ]
                        </span>
                      </th>
                    </tr>

                    {{-- Factory Details --}}
                    <tr>
                      <td colspan="{{ 8 + count($details[0]['periodMonths']) * 3 + 4 }}" class="text-left">
                        <strong>Name of the Factory/Establishment:</strong>
                        {{ $details[0]['branch_name'] ?? 'NIL' }},
                        {{ $details[0]['branch_address'] ?? 'NIL' }} -
                        {{ $details[0]['location_code'] ?? 'NIL' }},
                        {{ $details[0]['state_name'] ?? 'NIL' }}
                      </td>
                    </tr>

                    {{-- ESI Details --}}
                    <tr>
                      <th colspan="11" class="text-left" style="font-weight: normal;">
                        <strong>ESI Code No: </strong>{{ $details[0]['esi_code'] ?? 'NIL' }}
                      </th>
                      <th colspan="9" class="text-left" style="font-weight: normal;">
                        <strong>ESI Local Office:</strong> {{ $details[0]['esi_office'] ?? 'NIL' }}
                      </th>
                      <th colspan="10" class="text-left" style="font-weight: normal;">
                        <strong>Contribution Period From:</strong> {{ $details[0]['Contribution_Period_From'] ?? 'NIL' }}
                        <strong> To: </strong> {{ $details[0]['Contribution_Period_To'] ?? 'NIL' }}
                      </th>
                    </tr>

                    {{-- Header Row 1 --}}
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Employee Id</th>
                      <th rowspan="2">Insurance Number</th>
                      <th rowspan="2">Name of Insured Person</th>
                      <th rowspan="2">Name of Dispensary to which attached</th>
                      <th rowspan="2">Occupation</th>
                      <th rowspan="2">Dept. and Shift, if any</th>
                      <th rowspan="2">Date of Appointment</th>

                      @foreach($details[0]['periodMonths'] as $month)
                        <th colspan="3">Month - {{ $month }}</th>
                      @endforeach

                      <th rowspan="2">Total No. of days in contribution period</th>
                      <th rowspan="2">Total Amount of wages paid/payable</th>
                      <th rowspan="2">Total Employees share of contribution (Rs)</th>
                      <th rowspan="2">Daily Wages 25/26</th>
                    </tr>

                    {{-- Header Row 2 --}}
                    <tr style="background-color:#e9e9e9;">
                      @foreach($details[0]['periodMonths'] as $month)
                        <th>No. of days</th>
                        <th>Total Amount of Wages</th>
                        <th>Employees' Share</th>
                      @endforeach
                    </tr>
                  </thead>

                  {{-- Table Body --}}
                  <tbody>
                    @foreach($details[0]['employees'] as $index => $emp)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $emp['employee_id'] ?? 'NIL' }}</td>
                        <td>{{ $emp['employee_esi'] ?? 'NIL' }}</td>
                        <td>{{ $emp['fullname'] ?? 'NIL' }}</td>
                        <td>NIL</td>
                        <td>{{ $emp['designation_name'] ?? 'NIL' }}</td>
                        <td>{{ $emp['department_name'] ?? 'NIL' }}</td>
                        <td>{{ $emp['group_date_of_joining'] ?? 'NIL' }}</td>

                        @foreach($details[0]['periodMonths'] as $month)
                          @php $monthData = $emp['months'][$month] ?? []; @endphp
                          <td>{{ $monthData['no_of_payable_days'] ?? 'NIL' }}</td>
                          <td>{{ isset($monthData['earned_wages_total']) ? round($monthData['earned_wages_total'], 2) : 'NIL' }}</td>
                          <td>{{ isset($monthData['employeeshareContribution']) ? round($monthData['employeeshareContribution'], 2) : 'NIL' }}</td>
                        @endforeach

                        <td>{{ $emp['totalPayableDays'] ?? 'NIL' }}</td>
                        <td>{{ isset($emp['totalWages']) ? round($emp['totalWages'], 2) : 'NIL' }}</td>
                        <td>{{ isset($emp['totalContribution']) ? round($emp['totalContribution'], 2) : 'NIL' }}</td>
                        <td>NIL</td>
                      </tr>
                    @endforeach

                 {{-- Branch Totals --}}
                    <tr>
                        <td colspan="8" class="text-left"><b>Total</b></td>

                        @foreach($details[0]['periodMonths'] as $month)
                            <td style="border:none;">&nbsp;</td>

                            {{-- Total Wages per month --}}
                            <td>{{ isset($details[0]['monthWiseTotals'][$month]) 
                                    ? number_format($details[0]['monthWiseTotals'][$month], 2) : '0' }}</td>

                            {{-- Total Employee Share per month --}}
                            <td>{{ isset($details[0]['monthwiseEmployeeShare'][$month]) 
                                    ? number_format($details[0]['monthwiseEmployeeShare'][$month], 2) : '0' }}</td>
                        @endforeach

                        <td>{{ $details[0]['branchTotalPayableDays'] ?? '0' }}</td>
                        <td>{{ number_format($details[0]['branchTotalWages'], 2) }}</td>
                        <td>{{ number_format($details[0]['branchTotalContribution'], 2) }}</td>
                        <td>NIL</td>
                    </tr>


                    {{-- Employer Share --}}
                    <tr>
                        <td colspan="8" class="text-left"><b>Employer's Share</b></td>

                        @foreach($details[0]['periodMonths'] as $month)
                            <td style="border:none;">&nbsp;</td>

                            {{-- Employer Total Wages per month --}}
                            <td>{{ isset($details[0]['employerTotals'][$month]) 
                                    ? number_format($details[0]['employerTotals'][$month], 2) : '0' }}</td>

                            {{-- Employer Share 3.25% --}}
                            <td>{{ isset($details[0]['employerShare'][$month]) 
                                    ? number_format($details[0]['employerShare'][$month], 2) : '0' }}</td>
                        @endforeach

                        <td>{{ $details[0]['branchTotalPayableDays'] ?? '0' }}</td>
                        <td>{{ number_format($details[0]['branchTotalWages'], 2) }}</td>
                        <td>{{ number_format($details[0]['branchEmployeerContribution'], 2) }}</td>
                        <td>NIL</td>
                    </tr>


                    {{-- Grand Total --}}
                    <tr>
                        <td colspan="8" class="text-left"><b>Grand Total</b></td>

                        @foreach($details[0]['periodMonths'] as $month)
                            <td style="border:none;">&nbsp;</td>

                        <td>{{ isset($details[0]['monthWiseTotals'][$month]) 
                                    ? number_format($details[0]['monthWiseTotals'][$month], 2) : '0' }}</td>


                            {{-- Grand Total Contributions --}}
                            <td>{{ isset($details[0]['grandTotalEmployeeShare'][$month]) 
                                    ? number_format($details[0]['grandTotalEmployeeShare'][$month], 2) : '0' }}</td>
                        @endforeach

                        <td>{{ $details[0]['branchTotalPayableDays'] ?? '0' }}</td>
                        <td>{{ number_format($details[0]['branchTotalWages'], 2) }}</td>
                        <td>{{ number_format($details[0]['branchGrandtotal'], 2) }}</td>
                        
                        <td>NIL</td>

                    </tr>


                    
                  </tbody>

                </table>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

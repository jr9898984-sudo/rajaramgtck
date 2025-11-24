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
                  <thead>
                    <!-- Title -->
                    <tr>
                      <th colspan="30" class="text-center" style="font-size:18px; font-weight:bold;">
                        FORM - 6<br>
                        REGISTER OF EMPLOYEES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Regulation 32 of Employees' State Insurance (General) Regulations, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Factory Details -->
                    <tr>
                    <td colspan="30" class="text-left">
                        <strong>Name of the Factory/Establishment:</strong>

                        @if(isset($details[0]) && !empty($details[0]))
                            {{ isset($details[0]['branch_name']) && !empty($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                            {{ isset($details[0]['branch_address']) && !empty($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                            {{ isset($details[0]['location_code']) && !empty($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                            {{ isset($details[0]['state_name']) && !empty($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                        @else
                            NIL
                        @endif
                    </td>

                    </tr>

                    <!-- ESI Details -->
                        <tr>
                        <th colspan="11" class="text-left" style="font-weight: normal;">
                            <strong>ESI Code No: </strong> 
                            {{ $details[0]['esi_code'] ?? 'NIL' }}
                        </th>

                        <th colspan="9" class="text-left" style="font-weight: normal;">
                            <strong>ESI Local Office:</strong>
                          {{ $details[0]['esi_office'] ?? 'NIL' }}
                        </th>

                      <th colspan="10" class="text-left" style="font-weight: normal;">
                        <strong>Contribution Period From:</strong>
                        {{ isset($fromDate) && !empty($fromDate) ? $fromDate : 'NIL' }}
                        <strong> To: </strong>
                        {{ isset($toDate) && !empty($toDate) ? $toDate : 'NIL' }}
                    </th>

                    </tr>

                    <!-- Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">Serial Number</th>
                      <th rowspan="2">Employee Id</th>
                      <th rowspan="2">Insurance Number</th>
                      <th rowspan="2">Name of Insured Person</th>
                      <th rowspan="2">Name of Dispensary to which attached</th>
                      <th rowspan="2">Occupation</th>
                      <th rowspan="2">Dept. and Shift, if any</th>
                      <th rowspan="2">If appointed during the contribution period<br>Date of Appointment</th>

                      <th colspan="3">Month - April / October</th>
                      <th colspan="3">Month - May / November</th>
                      <th colspan="3">Month - June / December</th>
                      <th colspan="3">Month - July / January</th>
                      <th colspan="3">Month - August / February</th>
                      <th colspan="3">Month - September / March</th>

                      <th rowspan="2">Total No. of days in contribution period for which wages paid/payable</th>
                      <th rowspan="2">Total Amount of wages paid/payable in the contribution period</th>
                      <th rowspan="2">Total Employees share of contribution in the contribution period (Rs)</th>
                      <th rowspan="2">Daily Wages 25 / 26</th>
                    </tr>

                    <!-- Header Row 2 -->
                    <tr style="background-color:#e9e9e9;">
                      @for($m=1; $m<=6; $m++)
                        <th>No. of days for which wages paid/payable</th>
                        <th>Total Amount of Wages paid/payable</th>
                        <th>Employees' Share of Contribution</th>
                      @endfor
                    </tr>

                    <!-- Column Numbers -->
                    <tr>
                      @for ($i = 1; $i <= 30; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                 <tbody>
                  @php
                      // Check if ANY employee has emp_id
                      $hasEmployee = !empty($details) && collect($details)->contains(function($item){
                          return !empty($item->emp_id);
                      });
                  @endphp

                  @if($hasEmployee)
                      {{-- Show all employee records --}}
                      @foreach($details as $index => $emp)
                          <tr>
                              <td>{{ $loop->iteration }}</td>
                              <td>{{ $emp->emp_id ?? 'NIL' }}</td>
                              <td>{{ $emp->insurance_no ?? 'NIL' }}</td>
                              <td>{{ $emp->fullname ?? 'NIL' }}</td>
                              <td>{{ $emp->dispensary ?? 'NIL' }}</td>
                              <td>{{ $emp->occupation ?? 'NIL' }}</td>
                              <td>{{ $emp->department_shift ?? 'NIL' }}</td>
                              <td>{{ !empty($emp->date_of_joining) ? \Carbon\Carbon::parse($emp->date_of_joining)->format('d-m-Y') : 'NIL' }}</td>

                              @for($i=1;$i<=18;$i++)
                                  <td>{{ $emp->{'month_'.$i} ?? 'NIL' }}</td>
                              @endfor

                              <td>{{ $emp->total_days ?? 'NIL' }}</td>
                              <td>{{ $emp->total_wages ?? 'NIL' }}</td>
                              <td>{{ $emp->employee_share ?? 'NIL' }}</td>
                              <td>{{ $emp->daily_wages ?? 'NIL' }}</td>
                          </tr>
                      @endforeach

                      @else
                          {{-- No employee present → show one NIL row --}}
                          <tr>
                              <td>1</td>
                              @for($j = 1; $j <= 29; $j++)
                                  <td>NIL</td>
                              @endfor
                          </tr>
                      @endif
              </tbody>


                    <!-- Summary Rows -->
                    @foreach (['Total', "Employers' Share", 'Grand Total'] as $label)
                      <tr>
                        <td colspan="8" class="text-left"><b>{{ $label }}</b></td>
                        @for ($i = 1; $i <= 22; $i++)
                          @if ($i % 3 == 1 && $i <= 18)
                            <td style="border:none;">&nbsp;</td>
                          @else
                            <td>NIL</td>
                          @endif
                        @endfor
                      </tr>
                    @endforeach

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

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
                .table-responsive { overflow-x: auto; }
                .text-left { text-align: left; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">

                  <thead>
                    <!-- Main Title -->
                    <tr>
                      <th colspan="16" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - C<br>
                        REGISTER OF EMPLOYEES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 5 of Haryana Shops and Commercial Establishments Rules, 1958 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="16" class="text-left">
                         <strong>    Name of the Establishment/Shop: </strong>
                                  
                            @if(!empty($details) && isset($details[0]))
                                {{ $details[0]['branch_name'] ?? 'NIL' }}.
                            @else
                                NIL
                            @endif
                      </th>
                    </tr>

                    <tr>
                      <th colspan="8" class="text-left">Name of the Employee :</th>
                      <th colspan="8" class="text-left">E.Code :</th>
                    </tr>

                    <tr>
                      <th colspan="8" class="text-left">Father’s / Husband’s Name :</th>
                      <th colspan="8" class="text-left">Age :</th>
                    </tr>

                    <tr>
                      <th colspan="8" class="text-left">Nature of work :</th>
                      <th colspan="8" class="text-left">Date of Appointment :</th>
                    </tr>

                    <tr>
                      <th colspan="8" class="text-left">Whether employed on daily, monthly, contract or piece-rate wages, with rate :</th>
                      <th colspan="8" class="text-left">Year & Month :    {{ $year ?? 'NIL' }} - {{ $month ?? 'NIL' }}</th>
                    </tr>

                    <!-- Header Rows -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">Date</th>
                      <th colspan="2">Spread over</th>
                      <th colspan="2">Interval for rest and meals</th>
                      <th rowspan="2">Total working hours</th>
                      <th colspan="3">Over time</th>
                      <th rowspan="2">Remuneration due</th>
                      <th rowspan="2">Deduction</th>
                      <th colspan="2">Leave</th>
                      <th rowspan="2">Remarks</th>
                      <th colspan="2">Signature</th>
                    </tr>

                    <tr>
                      <th>From</th>
                      <th>To</th>
                      <th>From</th>
                      <th>To</th>
                      <th>From</th>
                      <th>To</th>
                      <th>Total</th>
                      <th>Date of application</th>
                      <th>Date of grant</th>
                      <th>Employer</th>
                      <th>Employee</th>
                    </tr>
                  </thead>

                  <tbody>
                    @if(!empty($details))
                      @foreach($details as $index => $emp)
                        <tr>
                          <td>{{ $emp->date ?? 'NIL' }}</td>
                          <td>{{ $emp->shift_start ?? 'NIL' }}</td>
                          <td>{{ $emp->shift_end ?? 'NIL' }}</td>
                          <td>{{ $emp->interval_start ?? 'NIL' }}</td>
                          <td>{{ $emp->interval_end ?? 'NIL' }}</td>
                          <td>{{ $emp->total_working_hours ?? 'NIL' }}</td>
                          <td>{{ $emp->ot_start ?? 'NIL' }}</td>
                          <td>{{ $emp->ot_end ?? 'NIL' }}</td>
                          <td>{{ $emp->ot_total ?? '0' }}</td>
                          <td>{{ $emp->remuneration_due ?? 'NIL' }}</td>
                          <td>{{ $emp->deduction ?? 'NIL' }}</td>
                          <td>{{ $emp->leave_date_from ?? 'NIL' }}</td>
                          <td>{{ $emp->leave_date_to ?? 'NIL' }}</td>
                          <td>{{ $emp->remarks ?? 'NIL' }}</td>
                          <td>{{ $emp->employer_signature ?? 'NIL' }}</td>
                          <td>{{ $emp->employee_signature ?? 'NIL' }}</td>
                        </tr>
                      @endforeach
                    @else
                      @for ($i = 1; $i <= 1; $i++)
                        <tr>
                          @for ($j = 1; $j <= 16; $j++)
                            <td>NIL</td>
                          @endfor
                        </tr>
                      @endfor
                    @endif

                    <!-- Summary / Bottom Rows -->
                    <tr>
                      <th colspan="16" class="text-left" style="padding:8px;">
                        1. Total hours of overtime employment during the month: {{ $totalOvertime ?? 0 }}
                      </th>
                    </tr>

                    <tr>
                      <th colspan="16" class="text-left" style="padding:8px;">
                        2. Leave availed during the month: {{ $totalLeave ?? 0 }}
                      </th>
                    </tr>

                    <tr>
                      <th colspan="16" class="text-left" style="padding:8px;">
                        Holiday List: {{ $holidayList ?? 'NIL' }}
                      </th>
                    </tr>

                    <tr>
                      <th colspan="16" class="text-left" style="padding:8px;">
                        Shift Timings: {{ $shiftTimings ?? 'NIL' }}
                      </th>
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

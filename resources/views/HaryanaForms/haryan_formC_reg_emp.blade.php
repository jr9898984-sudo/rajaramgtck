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
                        <th colspan="16" class="text-left" style="font-weight: normal;">
                            <strong>Name of the Establishment/Shop:</strong>

                            @if(isset($details[0]) && !empty($details[0]))
                                {{ isset($details[0]['branch_name']) && !empty($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }}
                            @else
                                NIL
                            @endif
                        </th>
                    </tr>

               <tr>
                  <td colspan="8" class="text-left">
                      <strong>Name of the Employee :</strong> 
                      {{ isset($details[0]['employee_name']) && !empty($details[0]['employee_name']) ? $details[0]['employee_name'] : 'NIL' }}
                  </td>
                  <td colspan="8" class="text-left">
                      <strong>E.Code :</strong> 
                      {{ isset($details[0]['employee_code']) && !empty($details[0]['employee_code']) ? $details[0]['employee_code'] : 'NIL' }}
                  </td>
              </tr>

              <tr>
                  <td colspan="8" class="text-left">
                      <strong>Father’s / Husband’s Name :</strong> 
                      {{ isset($details[0]['father_name']) && !empty($details[0]['father_name']) ? $details[0]['father_name'] : 'NIL' }}
                  </td>
                  <td colspan="8" class="text-left">
                      <strong>Age :</strong> 
                      {{ isset($details[0]['age']) && !empty($details[0]['age']) ? $details[0]['age'] : 'NIL' }}
                  </td>
              </tr>

              <tr>
                  <td colspan="8" class="text-left">
                      <strong>Nature of work :</strong> 
                      {{ isset($details[0]['work_nature']) && !empty($details[0]['work_nature']) ? $details[0]['work_nature'] : 'NIL' }}
                  </td>
                  <td colspan="8" class="text-left">
                      <strong>Date of Appointment :</strong> 
                      {{ isset($details[0]['appointment_date']) && !empty($details[0]['appointment_date']) ? $details[0]['appointment_date'] : 'NIL' }}
                  </td>
              </tr>

              <tr>
                  <td colspan="8" class="text-left">
                      <strong>Whether employed on daily, monthly, contract or piece-rate wages, with rate :</strong>
                      {{ isset($details[0]['employment_type']) && !empty($details[0]['employment_type']) ? $details[0]['employment_type'] : 'NIL' }}
                  </td>
                  <td colspan="8" class="text-left">
                      <strong>Year & Month :</strong> 
                      {{ isset($year) && !empty($year) ? $year : 'NIL' }} - {{ isset($month) && !empty($month) ? $month : 'NIL' }}
                  </td>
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

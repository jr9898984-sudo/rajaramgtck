<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-11">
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

                    <!-- TITLE -->
                    <tr>
                      <th colspan="17" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - X<br>
                        REGISTER OF WAGES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 26(1) of Delhi Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="9" class="text-left">
                        <strong>Name and Address of the Establishment:</strong>
                        @if(isset($details[0]))
                          {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                          {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                          {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                          {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                        @else
                          NIL
                        @endif
                      </th>

                      <th colspan="8" class="text-left">
                        <strong>Wage Period:</strong>
                        {{ isset($details[0]) && isset($details[0]->wage_period_from) ? $details[0]->wage_period_from : 'NIL' }}
                      </th>
                    </tr>

                    <tr>
                      <th colspan="9" class="text-left">
                        <strong>Name and Location of Work:</strong>
                        {{ isset($details[0]) && isset($details[0]->location) ? $details[0]->location : 'NIL' }}
                      </th>

                      <th colspan="8" class="text-left">
                        <strong>Month:</strong>
                        {{ isset($details[0]) && isset($details[0]->month) ? $details[0]->month : 'NIL' }}
                      </th>
                    </tr>

                    <!-- TABLE HEADER -->
                    <tr>
                      <th rowspan="3">Sl.No</th>
                      <th rowspan="3">E.Code</th>
                      <th rowspan="3">Name of Employee</th>
                      <th rowspan="3">Father's / Husband's Name</th>
                      <th rowspan="3">Designation</th>
                      <th rowspan="3">Total Attendance Unit of Work Done</th>

                      <th colspan="4">Rate of Wages actually paid</th>
                      <th colspan="4">Deductions</th>

                      <th rowspan="3">Wages Paid</th>
                      <th rowspan="3">Date of Payment</th>
                      <th rowspan="3">Signature With Date</th>
                    </tr>

                    <tr>
                      <th rowspan="2">Basic</th>
                      <th rowspan="2">D.A.</th>
                      <th rowspan="2">Overtime Worked</th>
                      <th rowspan="2">Gross Wages Payable</th>

                      <th rowspan="2">Employee Contribution to PF</th>
                      <th rowspan="2">H.R.</th>
                      <th rowspan="2">Other Deductions</th>
                      <th rowspan="2">Total Deductions</th>
                    </tr>

                    <!-- COLUMN NUMBERS -->
                    <tr>
                      <th>1</th><th>1A</th><th>2</th><th>3</th><th>4</th><th>5</th>
                      <th>6</th><th>7</th><th>8</th><th>9</th><th>10</th><th>11</th>
                      <th>12</th><th>13</th><th>14</th><th>15</th><th>16</th>
                    </tr>

                  </thead>

                  <tbody>

                    @php
                      $hasEmployee = !empty($details) && collect($details)->contains(function($item){
                        return !empty($item->emp_id);
                      });
                    @endphp

                    @if($hasEmployee)

                      @foreach($details as $index => $emp)
                        <tr>
                          <td>{{ $index + 1 }}</td>

                          <td>{{ isset($emp->emp_code) ? $emp->emp_code : 'NIL' }}</td>
                          <td>{{ isset($emp->emp_name) ? $emp->emp_name : 'NIL' }}</td>
                          <td>{{ isset($emp->father_name) ? $emp->father_name : 'NIL' }}</td>
                          <td>{{ isset($emp->designation) ? $emp->designation : 'NIL' }}</td>

                          <td>{{ isset($emp->attendance) ? $emp->attendance : 'NIL' }}</td>

                          <td>{{ isset($emp->basic) ? $emp->basic : 'NIL' }}</td>
                          <td>{{ isset($emp->da) ? $emp->da : 'NIL' }}</td>
                          <td>{{ isset($emp->ot) ? $emp->ot : 'NIL' }}</td>
                          <td>{{ isset($emp->gross_wages) ? $emp->gross_wages : 'NIL' }}</td>

                          <td>{{ isset($emp->pf) ? $emp->pf : 'NIL' }}</td>
                          <td>{{ isset($emp->hr) ? $emp->hr : 'NIL' }}</td>
                          <td>{{ isset($emp->other_deductions) ? $emp->other_deductions : 'NIL' }}</td>
                          <td>{{ isset($emp->total_deductions) ? $emp->total_deductions : 'NIL' }}</td>

                          <td>{{ isset($emp->wages_paid) ? $emp->wages_paid : 'NIL' }}</td>
                          <td>{{ isset($emp->payment_date) ? $emp->payment_date : 'NIL' }}</td>
                          <td>{{ isset($emp->signature) ? $emp->signature : 'NIL' }}</td>
                        </tr>
                      @endforeach

                    @else

                      <!-- NIL ROW IF NO EMPLOYEES -->
                      <tr>
                        <td>1</td>
                        @for($x = 1; $x <= 16; $x++)
                          <td>NIL</td>
                        @endfor
                      </tr>

                    @endif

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

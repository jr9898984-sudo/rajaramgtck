@if(isset($finalData) && !empty($finalData))
    @foreach ($finalData as $empId => $empData)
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
                                                        {{ isset($empData['employee_details']->branch_name) ? $empData['employee_details']->branch_name : 'NIL' }}
                                                    </th>
                                                </tr>

                                                <tr>
                                                    <td colspan="9" class="text-left">
                                                        <strong>Name of the Employee :</strong> 
                                                        {{ isset($empData['employee_details']->fullname) ? $empData['employee_details']->fullname : 'NIL' }}
                                                    </td>
                                                    <td colspan="7" class="text-left">
                                                        <strong>E.Code :</strong> 
                                                        {{ isset($empData['employee_details']->employee_id) ? $empData['employee_details']->employee_id : 'NIL' }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td colspan="9" class="text-left">
                                                        <strong>Father’s / Husband’s Name :</strong> 
                                                        {{ isset($empData['employee_details']->father_name) ? $empData['employee_details']->father_name : 'NIL' }}
                                                    </td>
                                                    <td colspan="7" class="text-left">
                                                        <strong>Age :</strong> 
                                                        {{ isset($empData['employee_details']->date_of_birth) ? \Carbon\Carbon::parse($empData['employee_details']->date_of_birth)->age : 'NIL' }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td colspan="9" class="text-left">
                                                        <strong>Nature of work :</strong> 
                                                        {{ isset($empData['employee_details']->designation_name) ? $empData['employee_details']->designation_name : 'NIL' }}
                                                    </td>
                                                    <td colspan="7" class="text-left">
                                                        <strong>Date of Appointment :</strong> 
                                                        {{ isset($empData['employee_details']->group_date_of_joining) ? $empData['employee_details']->group_date_of_joining : 'NIL' }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td colspan="9" class="text-left">
                                                        <strong>Whether employed on daily, monthly, contract or piece-rate wages, with rate :</strong>
                                                        {{ isset($empData['employee_details']->employment_type) ? $empData['employee_details']->employment_type : 'NIL' }}
                                                    </td>
                                                    <td colspan="7" class="text-left">
                                                        <strong>Year & Month :</strong> 
                                                        {{ isset($year) ? $year : 'NIL' }} & {{ isset($month) ? $month : 'NIL' }}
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
                                                @foreach($empData['attendance'] as $date => $status)
                                                    @php
                                                        $leaveDisplay = [];
                                                        foreach($empData['leaves'] as $leaveType => $dates) {
                                                            if($leaveType !== 'total_leaves' && in_array($date, $dates)) {
                                                                $leaveDisplay[] = $leaveType . ' : ' . $date;
                                                            }
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $date }}</td>
                                                        <td>{{ isset($empData['employee_details']->shift_start_time) ? $empData['employee_details']->shift_start_time : 'NIL' }}</td>
                                                        <td>{{ isset($empData['employee_details']->shift_end_time) ? $empData['employee_details']->shift_end_time : 'NIL' }}</td>
                                                        <td>{{ isset($empData['employee_details']->break_start) ? $empData['employee_details']->break_start : 'NIL' }}</td>
                                                        <td>{{ isset($empData['employee_details']->break_end) ? $empData['employee_details']->break_end : 'NIL' }}</td>
                                                        <td>8</td>
                                                        <td>{{ isset($empData['ot_from_time']) ? $empData['ot_from_time'] : 'NIL' }}</td>
                                                        <td>{{ isset($empData['ot_to_time']) ? $empData['ot_to_time'] : 'NIL' }}</td>
                                                        <td>{{ isset($empData['total_ot_hours_worked']) ? $empData['total_ot_hours_worked'] : '0' }}</td>
                                                        <td>{{ isset($empData['earned_wages_total']) ? $empData['earned_wages_total'] : '0' }}</td>
                                                        <td>{{ isset($empData['deductions_total']) ? $empData['deductions_total'] : '0' }}</td>
                                                        <td>
                                                            {{ !empty($leaveDisplay) ? implode(', ', $leaveDisplay) : '-' }}
                                                        </td>
                                                        <td>
                                                            {{ !empty($leaveDisplay) ? implode(', ', $leaveDisplay) : '-' }}
                                                        </td>
                                                        <td>{{ isset($empData['remarks']) ? $empData['remarks'] : '-' }}</td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                @endforeach

                                                <!-- Summary Rows -->
                                                <tr>
                                                    <th colspan="16" class="text-left" style="padding:8px;">
                                                        1. Total hours of overtime employment during the month: {{ isset($empData['total_ot_hours_worked']) ? $empData['total_ot_hours_worked'] : 0 }}
                                                    </th>
                                                </tr>

                                                <tr>
                                                    <th colspan="16" class="text-left" style="padding:8px;">
                                                        2. Leave availed during the month: {{ isset($empData['leaves']['total_leaves']) ? $empData['leaves']['total_leaves'] : 0 }}
                                                    </th>
                                                </tr>

                                                <tr>
                                                    <th colspan="16" class="text-left" style="padding:8px;">
                                                        3. Holiday List: 
                                                        @php
                                                            $counter = 1;
                                                        @endphp
                                                        {{ collect(isset($empData['holidays']) ? $empData['holidays'] : [])->except('total_Holidaylist')->map(function($dates, $type) use (&$counter) {
                                                            if(empty($dates)) return null;
                                                            $str = "({$counter}) {$type}: ".implode(', ', $dates);
                                                            $counter++;
                                                            return $str;
                                                        })->filter()->implode(', ') ?: 'NIL' }}
                                                    </th>
                                                </tr>

                                                <tr>
                                                    <th colspan="16" class="text-left" style="padding:8px;">
                                                        4. Shift Timings: {{ isset($empData['employee_details']->shift_start_time) ? $empData['employee_details']->shift_start_time : 'NIL' }} - {{ isset($empData['employee_details']->shift_end_time) ? $empData['employee_details']->shift_end_time : 'NIL' }}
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

        <div class="page-break"></div>
    @endforeach
@else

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
                    <tr>
                      <th colspan="16" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - C<br>
                        REGISTER OF EMPLOYEES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 5 of Haryana Shops and Commercial Establishments Rules, 1958 ]
                        </span>
                      </th>
                    </tr>

                    <tr>
                      <th colspan="16" class="text-left" style="font-weight: normal;">
                        <strong>Name of the Establishment/Shop:</strong>
                        {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }}
                      </th>
                    </tr>

                    <tr>
                      <td colspan="8" class="text-left">
                        <strong>Name of the Employee :</strong>
                        {{ isset($details[0]['employee_name']) ? $details[0]['employee_name'] : 'NIL' }}
                      </td>
                      <td colspan="8" class="text-left">
                        <strong>E.Code :</strong>
                        {{ isset($details[0]['employee_code']) ? $details[0]['employee_code'] : 'NIL' }}
                      </td>
                    </tr>

                    <tr>
                      <td colspan="8" class="text-left">
                        <strong>Father’s / Husband’s Name :</strong>
                        {{ isset($details[0]['father_name']) ? $details[0]['father_name'] : 'NIL' }}
                      </td>
                      <td colspan="8" class="text-left">
                        <strong>Age :</strong>
                        {{ isset($details[0]['age']) ? $details[0]['age'] : 'NIL' }}
                      </td>
                    </tr>

                    <tr>
                      <td colspan="8" class="text-left">
                        <strong>Nature of work :</strong>
                        {{ isset($details[0]['work_nature']) ? $details[0]['work_nature'] : 'NIL' }}
                      </td>
                      <td colspan="8" class="text-left">
                        <strong>Date of Appointment :</strong>
                        {{ isset($details[0]['appointment_date']) ? $details[0]['appointment_date'] : 'NIL' }}
                      </td>
                    </tr>

                    <tr>
                      <td colspan="8" class="text-left">
                        <strong>Whether employed on daily, monthly, contract or piece-rate wages, with rate :</strong>
                        {{ isset($details[0]['employment_type']) ? $details[0]['employment_type'] : 'NIL' }}
                      </td>
                      <td colspan="8" class="text-left">
                        <strong>Year & Month :</strong>
                        {{ isset($year) ? $year : 'NIL' }} & {{ isset($month) ? $month : 'NIL' }}
                      </td>
                    </tr>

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

                    <tr>
                        @for ($i = 1; $i <= 16; $i++)
                            <td>NIL</td>
                        @endfor
                    </tr>

                    <tr>
                      <th colspan="16" class="text-left" style="padding:8px;">
                        1. Total hours of overtime employment during the month: NIL
                      </th>
                    </tr>

                    <tr>
                      <th colspan="16" class="text-left" style="padding:8px;">
                        2. Leave availed during the month: NIL
                      </th>
                    </tr>

                    <tr>
                      <th colspan="16" class="text-left" style="padding:8px;">
                        Holiday List: NIL
                      </th>
                    </tr>

                    <tr>
                      <th colspan="16" class="text-left" style="padding:8px;">
                        Shift Timings: NIL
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

@endif

<style>
.page-break { page-break-after: always; }
</style>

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
                <table style="width:100%; border-collapse:collapse;">

                  <thead>
                    <!-- TITLE ROW -->
                    <tr>
                      <th colspan="18" style="text-align:center; font-size:18px; font-weight:bold;">

                        @if(isset($stwa->form_name) && !empty($stwa->form_name) && is_string($stwa->form_name))
                              {!! $stwa->form_name !!}
                          @else
                              NIL
                          @endif
                      </th>
                    </tr>      

                    <!-- ESTABLISHMENT INFO -->
                  <tr>
                    <th colspan="18" class="text-left" style="font-weight: normal;">
                        <strong>Name and Address of the Establishment:</strong>
                        @if(isset($details[0]) && !empty($details[0]))
                            {{ isset($details[0]['branch_name']) && !empty($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                            {{ isset($details[0]['branch_address']) && !empty($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                            {{ isset($details[0]['location_code']) && !empty($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                            {{ isset($details[0]['state_name']) && !empty($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                        @else
                            NIL
                        @endif
                    </th>
                </tr>




                 <tr>
                      <th colspan="18" class="text-left">
                          Month: {{ (!empty($month) && !empty($year)) ? $month.' - '.$year : 'NIL' }}
                      </th>
                  </tr>

                    <!-- TABLE HEADER -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Emp ID</th>
                      <th>Name of the employee</th>
                      <th>Father's / Husband Name</th>
                      <th>Sex</th>
                      <th>Designation</th>
                      <th>Department</th>
                      <th>Dates on which overtime worked</th>
                      <th>Extent of overtime on each occasion</th>
                      <th>Total overtime worked or production (piece workers)</th>
                      <th>Normal hours</th>
                      <th>Normal rate</th>
                      <th>Overtime rate</th>
                      <th>Normal earnings</th>
                      <th>Overtime earnings</th>
                      <th>Total earnings</th>
                      <th colspan="2">Dates on which overtime payments made</th>
                    </tr>

                    <!-- COLUMN NUMBERS ROW -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 15; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                      <th colspan="2">16</th>
                    </tr>
                  </thead>
                    <tbody>
                        @php $hasData = false; @endphp

                        @foreach ($details as $index => $item)
                            @if (isset($item['ot_dates']) && !empty($item['ot_dates']))
                                @php
                                    $hasData = true;

                                    $earned_wages_total = isset($item['earned_wages_total']) ? (float) $item['earned_wages_total'] : 0;
                                    $no_of_payable_days = isset($item['payable_days']) ? (float) $item['payable_days'] : 0;
                                    $total_ot_hours_worked = isset($item['ot_hours']) ? (float) $item['ot_hours'] : 0;

                                    if ($no_of_payable_days <= 0) {
                                        $normalrate = $overtimerate = $normalearnings = $overtimeearnings = $totalearnings = 'NIL';
                                    } else {
                                        $normalrate = $earned_wages_total / ($no_of_payable_days * 8);
                                        $overtimerate = ($earned_wages_total * 2) / ($no_of_payable_days * 8);
                                        $normalearnings = $normalrate * 8;
                                        $overtimeearnings = $overtimerate * $total_ot_hours_worked;
                                        $totalearnings = $overtimeearnings;
                                    }
                                @endphp

                                <tr style="text-align: center;">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ isset($item['employee_id']) ? $item['employee_id'] : 'NIL' }}</td>
                                    <td style="text-align: center;">{{ isset($item['employee_name']) ? $item['employee_name'] : 'NIL' }}</td>
                                    <td style="text-align: center;">{{ isset($item['father_name']) ? $item['father_name'] : 'NIL' }}</td>
                                    <td style="text-align: center;">{{ isset($item['gender']) ? $item['gender'] : 'NIL' }}</td>
                                    <td style="text-align: center;">
                                        {{ isset($item['designation']) ? $item['designation'] : 'NIL' }} & {{ isset($item['department']) ? $item['department'] : 'NIL' }}
                                    </td>

                                    <td>
                                        @foreach ($item['ot_dates'] as $date)
                                            {{ \Carbon\Carbon::parse($date)->format('d, M Y') }}<br>
                                        @endforeach
                                    </td>
                                    <td>{{ $total_ot_hours_worked ?: 'NIL' }}</td>
                                    <td>{{ $total_ot_hours_worked ?: 'NIL' }}</td>
                                    <td>8</td>
                                    <td>{{ is_numeric($normalrate) ? number_format($normalrate, 2) : 'NIL' }}</td>
                                    <td>{{ is_numeric($overtimerate) ? number_format($overtimerate, 2) : 'NIL' }}</td>
                                    <td>{{ is_numeric($normalearnings) ? number_format($normalearnings, 2) : 'NIL' }}</td>
                                    <td>{{ is_numeric($overtimeearnings) ? number_format($overtimeearnings, 2) : 'NIL' }}</td>
                                    <td>{{ is_numeric($totalearnings) ? number_format($totalearnings, 2) : 'NIL' }}</td>
                                    <td>-</td> <!-- date_of_payment not returned -->
                                </tr>
                            @endif
                        @endforeach

                        @if (!$hasData)
                            <tr>
                      <th>NIL</th>
                      <th>NIL</th>
                      @for ($i = 2; $i <= 15; $i++)
                        <th>NIL</th>
                      @endfor
                      <th colspan="2">NIL</th>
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

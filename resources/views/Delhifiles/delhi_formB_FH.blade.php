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
                .table-responsive { overflow-x: auto; }
                .text-left { text-align: left; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">

                  <thead>
                    <!-- Main Heading -->
                    <tr>
                      <th colspan="9" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        Register of Festival Holidays, Casual and Sick Leave <br>
                        <span style="font-size:12px; font-weight:bold;">
                          [ See Rule 7(2) of the Punjab Industrial Establishments 
                          (National and Festival Holidays and Casual and Sick Leave) Rules, 1966 ]
                        </span>
                      </th>
                    </tr>

                                      <!-- Establishment Details -->
                    <tr>
                      <th colspan="9" class="text-left" style="font-weight: normal;">
                          <strong>Name and address of Establishment:</strong>
                          @if(isset($details[0]))
                              {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                              {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                              {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                              {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                          @else
                              NIL
                          @endif
                      </th>
                  </tr>

                  <tr>
                      <th colspan="9" class="text-left" style="font-weight: normal;">
                          <strong>Name and Location of Work:</strong>
                              {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                              {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }}                       </th>
                  </tr>

                  <tr>
                      <th colspan="9" class="text-left" style="font-weight: normal;">
                          <strong>Month:</strong>
                          {{ isset($month) ? $month : 'NIL' }}
                      </th>
                  </tr>

                  <tr>
                      <th colspan="9" class="text-left" style="font-weight: normal;">
                          <strong>Wage Period From:</strong>
                          {{ isset($details[0]['wage_period_from']) ? $details[0]['wage_period_from'] : 'NIL' }}

                          &nbsp;&nbsp; <strong>To:</strong>
                          {{ isset($details[0]['wage_period_to']) ? $details[0]['wage_period_to'] : 'NIL' }}
                      </th>
                  </tr>


                    <!-- Table Headers -->
                    <tr style="background-color:#f1f1f1; text-align:center;">
                      <th>S.No.</th>
                      <th>Employee ID</th>
                      <th>Name of the Employee</th>
                      <th>Date of Joining</th>
                      <th>Whether Covered by Employee State Insurance Scheme</th>
                      <th>Name of Festival/Casual/Sick leave due at beginning of year</th>
                      <th>Period of leave applied for</th>
                      <th>Whether granted or refused</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>

              <tbody>
                @php
                    $hasEmployeeId = false;

                    // Check if at least one record has employee_id
                    if(!empty($details)) {
                        for($i = 0; $i < count($details); $i++) {
                            if(isset($details[$i]->employee_id) && !empty($details[$i]->employee_id)) {
                                $hasEmployeeId = true;
                                break;
                            }
                        }
                    }
                @endphp

                @if($hasEmployeeId)
                    @for($i = 0; $i < count($details); $i++)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ isset($details[$i]->employee_id) ? $details[$i]->employee_id : 'NIL' }}</td>
                        <td>{{ isset($details[$i]->employee_name) ? $details[$i]->employee_name : 'NIL' }}</td>
                        <td>{{ isset($details[$i]->date_of_joining) ? $details[$i]->date_of_joining : 'NIL' }}</td>
                        <td>{{ isset($details[$i]->esi_covered) ? $details[$i]->esi_covered : 'NIL' }}</td>
                        <td>{{ isset($details[$i]->leave_due) ? $details[$i]->leave_due : 'NIL' }}</td>
                        <td>{{ isset($details[$i]->leave_period) ? $details[$i]->leave_period : 'NIL' }}</td>
                        <td>{{ isset($details[$i]->leave_granted) ? $details[$i]->leave_granted : 'NIL' }}</td>
                        <td>{{ isset($details[$i]->remarks) ? $details[$i]->remarks : 'NIL' }}</td>
                    </tr>
                    @endfor
                @else
                    <tr>
                    <td>1</td>
                    <td>NIL</td>
                    <td>NIL</td>
                    <td>NIL</td>
                    <td>NIL</td>
                    <td>NIL</td>
                    <td>NIL</td>
                    <td>NIL</td>
                    <td>NIL</td>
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

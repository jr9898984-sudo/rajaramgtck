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
                }
                .text-left { text-align: left; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">

                  <thead>
                    <!-- Title -->
                    <tr>
                      <th colspan="11" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - I<br>
                        REGISTER OF LEAVE<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 14 of Delhi Shops and Establishments Rules, 1954]
                        </span>
                      </th>
                    </tr>

                   <!-- Establishment Info -->
                      <tr>
                          <th colspan="6" class="text-left" style="font-weight: normal;">
                              <strong>Name and Address of the Establishment: </strong>

                              @if(isset($details[0]))
                                  {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                                  {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                                  {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                                  {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                              @else
                                  NIL
                              @endif
                          </th>

                            <tr>
                                <th colspan="5" class="text-left" style="font-weight: normal;">
                                    <strong>Date of Employment: </strong> 
                                    {{ isset($details['date_of_joining']) ? $details['date_of_joining'] : 'NIL' }}
                                </th>
                            </tr>

                            <!-- Employee Info -->
                            <tr>
                                <th colspan="6" class="text-left" style="font-weight: normal;">
                                    <strong>Name of Employee: </strong> 
                                    {{ isset($details['employee_name']) ? $details['employee_name'] : 'NIL' }}
                                </th>

                                <th colspan="5" class="text-left" style="font-weight: normal;">
                                    <strong>Employee ID: </strong> 
                                    {{ isset($details['employee_id']) ? $details['employee_id'] : 'NIL' }}
                                </th>
                            </tr>



                      <!-- Header Row 1 -->
                      <tr style="background-color:#f1f1f1; font-weight:bold;">
                        <th colspan="5">Casual or Sickness Leave</th>
                        <th colspan="6">Privilege Leave</th>
                      </tr>

                      <!-- Header Row 2 -->
                      <tr style="background-color:#f9f9f9; font-weight:bold;">
                        <!-- Casual / Sick Leave -->
                        <th rowspan="2">Amount of Leave</th>
                        <th rowspan="2">Date of Application if any</th>
                        <th colspan="2">Leave Availed</th>
                        <th rowspan="2">Total Leave Availed</th>

                        <!-- Privilege Leave -->
                        <th rowspan="2">Date of Application</th>
                        <th rowspan="2">Whether Application Granted or Refused Fully/Partly</th>
                        <th colspan="2">Leave Availed</th>
                        <th rowspan="2">Total Availed</th>
                        <th rowspan="2">Balance at the End of Year</th>
                      </tr>

                      <!-- Subcolumns Row -->
                      <tr style="background-color:#f9f9f9; font-weight:bold;">
                        <th>From</th>
                        <th>To</th>
                        <th>From</th>
                        <th>To</th>
                      </tr>

                    </thead>

                    <tbody>
                      @php
                        $hasEmployee = !empty($details) &&
                        collect($details)->contains(fn($x) => !empty($x->emp_id));
                      @endphp

                      @if($hasEmployee)
                        @foreach($details as $emp)
                          <tr>
                            <td>{{ $emp->amount_of_leave ?? 'NIL' }}</td>
                            <td>{{ $emp->application_date ?? 'NIL' }}</td>
                            <td>{{ $emp->leave_from ?? 'NIL' }}</td>
                            <td>{{ $emp->leave_to ?? 'NIL' }}</td>
                            <td>{{ $emp->total_leave_availed ?? 'NIL' }}</td>

                            <td>{{ $emp->pl_application_date ?? 'NIL' }}</td>
                            <td>{{ $emp->pl_granted_or_refused ?? 'NIL' }}</td>
                            <td>{{ $emp->pl_leave_from ?? 'NIL' }}</td>
                            <td>{{ $emp->pl_leave_to ?? 'NIL' }}</td>
                            <td>{{ $emp->pl_total_availed ?? 'NIL' }}</td>
                            <td>{{ $emp->balance_end_year ?? 'NIL' }}</td>
                          </tr>
                        @endforeach
                      @else
                        <tr>
                          @for ($i = 1; $i <= 11; $i++)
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

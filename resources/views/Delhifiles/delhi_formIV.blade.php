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

                    <!-- FORM TITLE -->
                    <tr>
                      <th colspan="17" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - IV<br>
                        OVERTIME REGISTER FOR WORKERS<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 25(2) of Delhi Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="17" class="text-left" style="font-weight: normal;">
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
                    </tr>

                    <!-- Month -->
                    <tr>
                      <th colspan="17" class="text-left" style="font-weight: normal;">
                        <strong>Month:</strong>
                        {{ isset($month) ? $month : 'NIL' }}
                      </th>
                    </tr>

                    <!-- Header Row -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Emp ID</th>
                      <th>Name of the Employee</th>
                      <th>Father's / Husband's Name</th>
                      <th>Sex</th>
                      <th>Designation</th>
                      <th>Department</th>
                      <th>Dates on which overtime worked</th>
                      <th>Extent of overtime on each occasion</th>
                      <th>Total overtime worked of production in case of piece workers</th>
                      <th>Normal hours</th>
                      <th>Normal rate</th>
                      <th>Overtime rate</th>
                      <th>Normal earnings</th>
                      <th>Overtime earnings</th>
                      <th>Total earnings</th>
                      <th>Dates on which overtime payments made</th>
                    </tr>

                    <!-- Column Numbering (17 columns) -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 16; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                  <tbody>

                    @php
                      $hasEmployees = isset($details) && count($details) > 0;
                    @endphp

                    <!-- If employee data exists -->
                    @if($hasEmployees)
                      @foreach($details as $index => $row)
                        <tr>
                          <td>{{ $index + 1 }}</td>

                          <td>{{ isset($row['emp_id']) ? $row['emp_id'] : 'NIL' }}</td>
                          <td>{{ isset($row['emp_name']) ? $row['emp_name'] : 'NIL' }}</td>
                          <td>{{ isset($row['father_name']) ? $row['father_name'] : 'NIL' }}</td>
                          <td>{{ isset($row['gender']) ? $row['gender'] : 'NIL' }}</td>

                          <td>{{ isset($row['designation']) ? $row['designation'] : 'NIL' }}</td>
                          <td>{{ isset($row['department']) ? $row['department'] : 'NIL' }}</td>

                          <td>{{ isset($row['ot_dates']) ? $row['ot_dates'] : 'NIL' }}</td>
                          <td>{{ isset($row['ot_extent']) ? $row['ot_extent'] : 'NIL' }}</td>
                          <td>{{ isset($row['ot_total']) ? $row['ot_total'] : 'NIL' }}</td>

                          <td>{{ isset($row['normal_hours']) ? $row['normal_hours'] : 'NIL' }}</td>
                          <td>{{ isset($row['normal_rate']) ? $row['normal_rate'] : 'NIL' }}</td>
                          <td>{{ isset($row['ot_rate']) ? $row['ot_rate'] : 'NIL' }}</td>

                          <td>{{ isset($row['normal_earnings']) ? $row['normal_earnings'] : 'NIL' }}</td>
                          <td>{{ isset($row['ot_earnings']) ? $row['ot_earnings'] : 'NIL' }}</td>
                          <td>{{ isset($row['total_earnings']) ? $row['total_earnings'] : 'NIL' }}</td>

                          <td>{{ isset($row['ot_payment_date']) ? $row['ot_payment_date'] : 'NIL' }}</td>
                        </tr>
                      @endforeach

                    @else
                      <!-- NIL row with exactly 17 columns -->
                      <tr>
                        @for($i = 0; $i < 17; $i++)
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

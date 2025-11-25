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
                .text-center { text-align: center; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>

                    <!-- FORM TITLE -->
                    <tr>
                      <th colspan="12" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - II<br>
                          REGISTER OF DEDUCTIONS FOR DAMAGES OR LOSS CAUSED TO THE EMPLOYER BY THE NEGLECT OR DEFAULT OF THE EMPLOYED PERSONS<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 21(4) of Delhi Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="12" class="text-left" style="font-weight: normal;">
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
                      <th colspan="12" class="text-left" style="font-weight: normal;">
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
                      <th>Department</th>
                      <th>Damage or loss caused with date</th>
                      <th>Whether worker showed cause against deduction<br>
                          If yes, date & name of person before whom cause was shown</th>
                      <th>Date and amount of deduction imposed</th>
                      <th>No. of instalments, if any</th>
                      <th>Date on which total amount realised</th>
                      <th>Remarks</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 11; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                  <!-- BODY START -->
                  <tbody>

                    @php
                      $hasEmployees = isset($details) && count($details) > 0;
                    @endphp

                    <!-- If employees exist -->
                    @if($hasEmployees)
                      @foreach($details as $index => $row)
                        <tr>
                          <td>{{ $index + 1 }}</td>

                          <td>{{ isset($row['emp_id']) ? $row['emp_id'] : 'NIL' }}</td>
                          <td>{{ isset($row['emp_name']) ? $row['emp_name'] : 'NIL' }}</td>
                          <td>{{ isset($row['father_name']) ? $row['father_name'] : 'NIL' }}</td>
                          <td>{{ isset($row['gender']) ? $row['gender'] : 'NIL' }}</td>
                          <td>{{ isset($row['department']) ? $row['department'] : 'NIL' }}</td>

                          <!-- Damage / loss -->
                          <td>{{ isset($row['damage_loss_details']) ? $row['damage_loss_details'] : 'NIL' }}</td>

                          <!-- Cause shown -->
                          <td>{{ isset($row['cause_details']) ? $row['cause_details'] : 'NIL' }}</td>

                          <!-- Deduction imposed -->
                          <td>{{ isset($row['deduction_amount']) ? $row['deduction_amount'] : 'NIL' }}</td>

                          <!-- Installments -->
                          <td>{{ isset($row['installments']) ? $row['installments'] : 'NIL' }}</td>

                          <!-- Amount realised -->
                          <td>{{ isset($row['realised_date']) ? $row['realised_date'] : 'NIL' }}</td>

                          <td>{{ isset($row['remarks']) ? $row['remarks'] : 'NIL' }}</td>
                        </tr>
                      @endforeach

                    <!-- If NO employees, print NIL ROW -->
                    @else
                      <tr>
                        @for($i = 0; $i < 12; $i++)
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

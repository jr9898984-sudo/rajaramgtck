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
                      <th colspan="11" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - I<br>
                        REGISTER OF FINES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 3 of Tamil Nadu Payment of Wages Rules, 1937 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="11" class="text-left" style="font-weight: normal;">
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
                      <th colspan="11" class="text-left" style="font-weight: normal;">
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
                      <th>Department</th>
                      <th>Act or Omission for which fine was imposed</th>
                      <th>Whether workman showed cause against fine or not, if so, enter date</th>
                      <th>Rate of wages</th>
                      <th>Date and amount of fine imposed</th>
                      <th>Date on which fine realised</th>
                      <th>Remarks</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 10; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                  <tbody>

                    @php
                      $hasEmployees = isset($details) && count($details) > 0;
                    @endphp

                    @if($hasEmployees)
                      @foreach($details as $index => $row)
                        <tr>
                          <td>{{ $index + 1 }}</td>

                          <td>{{ isset($row['emp_id']) ? $row['emp_id'] : 'NIL' }}</td>
                          <td>{{ isset($row['emp_name']) ? $row['emp_name'] : 'NIL' }}</td>
                          <td>{{ isset($row['father_name']) ? $row['father_name'] : 'NIL' }}</td>

                          <td>{{ isset($row['department']) ? $row['department'] : 'NIL' }}</td>

                          <td>{{ isset($row['offence_details']) ? $row['offence_details'] : 'NIL' }}</td>
                          <td>{{ isset($row['cause_details']) ? $row['cause_details'] : 'NIL' }}</td>

                          <td>{{ isset($row['wage_rate']) ? $row['wage_rate'] : 'NIL' }}</td>
                          <td>{{ isset($row['fine_amount']) ? $row['fine_amount'] : 'NIL' }}</td>
                          <td>{{ isset($row['fine_realised_date']) ? $row['fine_realised_date'] : 'NIL' }}</td>

                          <td>{{ isset($row['remarks']) ? $row['remarks'] : 'NIL' }}</td>
                        </tr>
                      @endforeach

                    @else
                      <!-- NIL Row - Exactly 11 Columns -->
                      <tr>
                        @for($i = 0; $i < 11; $i++)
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

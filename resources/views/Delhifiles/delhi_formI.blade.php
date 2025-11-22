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
                        FORM - I<br>
                        REGISTER OF FINES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 21(4) of Delhi Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="12" class="text-left"  style="font-weight: normal;">
                        <strong>Name and Address of the Establishment:</strong>

                        @if(isset($details[0]))

                          {{ $details[0]['branch_name'] ?? 'NIL' }},
                          {{ $details[0]['branch_address'] ?? 'NIL' }} -
                          {{ $details[0]['location_code'] ?? 'NIL' }},
                          {{ $details[0]['state_name'] ?? 'NIL' }}

                        @else
                          NIL
                        @endif
                      </th>
                    </tr>

                    <!-- Month -->
                    <tr>
                      <th colspan="12" class="text-left"  style="font-weight: normal;" >
                        <strong>Month:</strong>
                        {{ $month ?? 'NIL' }} 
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
                      <th>Nature & date of offence</th>
                      <th>Whether worker showed cause</th>
                      <th>Rate of wages</th>
                      <th>Date & amount of fine</th>
                      <th>Date fine realised</th>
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

                          <td>{{ $row['emp_id'] ?? 'NIL' }}</td>
                          <td>{{ $row['emp_name'] ?? 'NIL' }}</td>
                          <td>{{ $row['father_name'] ?? 'NIL' }}</td>
                          <td>{{ $row['gender'] ?? 'NIL' }}</td>
                          <td>{{ $row['department'] ?? 'NIL' }}</td>
                          <td>{{ $row['offence_details'] ?? 'NIL' }}</td>
                          <td>{{ $row['cause_details'] ?? 'NIL' }}</td>
                          <td>{{ $row['wage_rate'] ?? 'NIL' }}</td>
                          <td>{{ $row['fine_amount'] ?? 'NIL' }}</td>
                          <td>{{ $row['fine_realised_date'] ?? 'NIL' }}</td>
                          <td>{{ $row['remarks'] ?? 'NIL' }}</td>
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

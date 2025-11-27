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
                        FORM - III<br>
                        REGISTER OF ADVANCES MADE TO EMPLOYED PERSONS<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 17(4) of Tamil Nadu Payment of Wages Rules, 1937 ]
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
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Emp ID</th>
                      <th rowspan="2">Name Of the Person Employed</th>
                      <th rowspan="2">Father's / Husband's Name</th>
                      <th rowspan="2">Designation</th>
                      <th rowspan="2">Sex</th>

                      <th colspan="4">Advance Paid</th>
                    <th rowspan="2">Signature or Thumb Impression of the Person Employed</th>
                      <th rowspan="2">Remarks</th>
                    </tr>

                    <tr>
                      <th>Date Of Payment</th>
                      <th>Amount Paid</th>
                      <th>Number of instalments to be recovered</th>
                      <th>Date on which recovery Completed</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      <th>2</th>
                      <th>3</th>
                      <th>4</th>
                      <th>5</th>
                      <th>6</th>
                      <th>7</th>
                      <th>8</th>
                      <th>9</th>
                      <th>10</th>
                      <th>11</th>
                    </tr>

                  </thead>

                  <!-- BODY START -->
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
                          <td>{{ isset($row['designation']) ? $row['designation'] : 'NIL' }}</td>
                          <td>{{ isset($row['gender']) ? strtolower($row['gender']) : 'NIL' }}</td>

                          <td>{{ isset($row['payment_date']) ? $row['payment_date'] : 'NIL' }}</td>
                          <td>{{ isset($row['amount_paid']) ? $row['amount_paid'] : 'NIL' }}</td>
                          <td>{{ isset($row['installment_count']) ? $row['installment_count'] : 'NIL' }}</td>
                          <td>{{ isset($row['recovery_completed_date']) ? $row['recovery_completed_date'] : 'NIL' }}</td>

                          <td>{{ isset($row['signature']) ? $row['signature'] : 'NIL' }}</td>
                          <td>{{ isset($row['remarks']) ? $row['remarks'] : 'NIL' }}</td>
                        </tr>

                      @endforeach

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

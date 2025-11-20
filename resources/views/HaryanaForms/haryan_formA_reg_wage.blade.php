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
                .text-left { text-align: left; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>
                    <!-- Title -->
                    <tr>
                      <th colspan="21" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - A<br>
                        REGISTER OF WAGES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 22(a) of Haryana Labour Welfare Fund Rules, 1966 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                 <tr>
                  <th colspan="21" class="text-left" style="font-weight: normal;">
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



                    <!-- Month Info -->
                    <tr>
                      <th colspan="21" class="text-left" style="font-weight: normal;">
                      <strong>For the Month of:</strong> {{ isset($month) && !empty($month) ? $month : 'NIL' }}
                      </th>
                    </tr>

                    <!-- Grouped Header Row -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S. No</th>
                      <th rowspan="2">Name of the Employee</th>
                      <th rowspan="2">Ticket No / Badge No</th>
                      <th rowspan="2">Occupation</th>

                      <th colspan="5">Amount Payable During the Month</th>
                      <th colspan="3">Total Amount Deducted During the Month</th>
                      <th colspan="5">Amount Actually Paid During the Month</th>
                      <th colspan="4">Balance Due to Employee</th>
                    </tr>

                    <!-- Sub Header Row -->
                    <tr style="background-color:#f9f9f9;">
                      <th>Basic Wages</th>
                      <th>Over Time</th>
                      <th>D.A. & Other Allowances</th>
                      <th>Bonus</th>
                      <th>Total Amount Payable</th>

                      <th>Fines</th>
                      <th>Other Deductions</th>
                      <th>Total Amount Deducted</th>

                      <th>Basic Wages</th>
                      <th>Over Time</th>
                      <th>D.A. & Other Allowances</th>
                      <th>Bonus</th>
                      <th>Total Amount Paid</th>

                      <th>Basic Wages</th>
                      <th>Over Time</th>
                      <th>Bonus</th>
                      <th>D.A. & Other Allowances</th>
                    </tr>

                    <!-- Column Numbers -->
                    <tr>
                      @for ($i = 1; $i <= 21; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                  <tbody>
                    @if(!empty($details))
                      @foreach($details as $index => $emp)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td>{{ $emp->fullname ?? 'NIL' }}</td>
                          <td>{{ $emp->ticket_no ?? 'NIL' }}</td>
                          <td>{{ $emp->occupation ?? 'NIL' }}</td>

                          <td>{{ $emp->basic_wages ?? '0' }}</td>
                          <td>{{ $emp->overtime ?? '0' }}</td>
                          <td>{{ $emp->da_allowance ?? '0' }}</td>
                          <td>{{ $emp->bonus ?? '0' }}</td>
                          <td>{{ $emp->total_payable ?? '0' }}</td>

                          <td>{{ $emp->fines ?? '0' }}</td>
                          <td>{{ $emp->other_deductions ?? '0' }}</td>
                          <td>{{ $emp->total_deducted ?? '0' }}</td>

                          <td>{{ $emp->paid_basic ?? '0' }}</td>
                          <td>{{ $emp->paid_overtime ?? '0' }}</td>
                          <td>{{ $emp->paid_da ?? '0' }}</td>
                          <td>{{ $emp->paid_bonus ?? '0' }}</td>
                          <td>{{ $emp->total_paid ?? '0' }}</td>

                          <td>{{ $emp->balance_basic ?? '0' }}</td>
                          <td>{{ $emp->balance_overtime ?? '0' }}</td>
                          <td>{{ $emp->balance_bonus ?? '0' }}</td>
                          <td>{{ $emp->balance_da ?? '0' }}</td>
                        </tr>
                      @endforeach
                    @else
                      @for ($i = 1; $i <= 1; $i++)
                        <tr>
                          @for ($j = 1; $j <= 21; $j++)
                            <td>NIL</td>
                          @endfor
                        </tr>
                      @endfor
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

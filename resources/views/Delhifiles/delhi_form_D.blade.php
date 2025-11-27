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
                .text-center { text-align: center; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>
                    <tr>
                      <th colspan="22" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - D<br>
                      REGISTER OF WAGES<br>
                        <span style="font-size:14px; font-weight:bold;">
                       [ See Rule 27(1)(a) of Delhi Labour Welfare Fund Rules, 1997 ]
                        </span>
                      </th>
                    </tr>


                    <!-- Establishment Info -->
                    <tr>

                    
                      <th colspan="22" class="text-left" style="font-weight: normal;"> <strong> Name and Address of the Establishment: </strong>  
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
                      <th colspan="22" class="text-left" style="font-weight: normal;"><strong>For the Month of: </strong> {{ isset($month) && !empty($month) ? $month : 'NIL' }}</th>
                    </tr>

                    <!-- Grouped Header Row -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S. No</th>
                    <th rowspan="2">Emp Id</th>

                      <th rowspan="2">Name of the Employee</th>
                      <th rowspan="2">Ticket No</th>
                      <th rowspan="2">Occupation</th>

                      <!-- Amount Payable -->
                      <th colspan="5">Amount Payable During the Month</th>

                      <!-- Deductions -->
                      <th colspan="3">Total Amount Deducted During the Month</th>

                      <!-- Amount Actually Paid -->
                      <th colspan="5">Amount Actually Paid During the Month</th>

                      <!-- Balance -->
                      <th colspan="4">Balance Due to Employee</th>
                    </tr>

                    <!-- Sub Header Row -->
                    <tr style="background-color:#f9f9f9;">
                      <!-- Amount Payable -->
                      <th>Basic Wages</th>
                      <th>Over Time</th>
                      <th>D.A. & Other Allowances</th>
                      <th>Bonus</th>
                      <th>Total Amount Payable</th>

                      <!-- Deductions -->
                      <th>Fines</th>
                      <th>Other Deductions</th>
                      <th>Total Amount Deducted During the Month</th>

                      <!-- Amount Actually Paid -->
                      <th>Basic Wages</th>
                      <th>Over Time</th>
                      <th>D.A. & Other Allowances</th>
                      <th>Bonus</th>
                      <th>Total Amount Paid</th>

                         <!-- Balance Due to Employee-->
                      <th>Basic Wages</th>
                      <th>Over Time</th>
                      <th>D.A. & Other Allowances</th>
                      <th>Bonus</th>
                    </tr>

                    <!-- Column Numbers -->
                    <tr>
                          <td>1</td>
                        <td>1A</td>
                      @for ($i = 2; $i <= 21; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                  <tbody>
                    @php
                      // Check if any employee has emp_id
                      $hasEmployee = !empty($details) && collect($details)->contains(function($item){
                          return !empty($item->emp_id);
                      });
                    @endphp

                    @if($hasEmployee)
                      {{-- Show all employee records --}}
                      @foreach($details as $index => $emp)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ !empty($emp->emp_id) ? $emp->emp_id : 'NIL' }}</td>
                          <td>{{ !empty($emp->name) ? $emp->name : 'NIL' }}</td>
                          <td>{{ !empty($emp->ticket_no) ? $emp->ticket_no : 'NIL' }}</td>
                          <td>{{ !empty($emp->occupation) ? $emp->occupation : 'NIL' }}</td>

                          <!-- Amount Payable -->
                          <td>{{ $emp->basic_wages ?? 0 }}</td>
                          <td>{{ $emp->over_time ?? 0 }}</td>
                          <td>{{ $emp->da_allowances ?? 0 }}</td>
                          <td>{{ $emp->bonus ?? 0 }}</td>
                          <td>{{ $emp->total_payable ?? 0 }}</td>

                          <!-- Deductions -->
                          <td>{{ $emp->fines ?? 0 }}</td>
                          <td>{{ $emp->other_deductions ?? 0 }}</td>
                          <td>{{ $emp->total_deductions ?? 0 }}</td>

                          <!-- Amount Actually Paid -->
                          <td>{{ $emp->paid_basic ?? 0 }}</td>
                          <td>{{ $emp->paid_ot ?? 0 }}</td>
                          <td>{{ $emp->paid_da ?? 0 }}</td>
                          <td>{{ $emp->paid_bonus ?? 0 }}</td>
                          <td>{{ $emp->total_paid ?? 0 }}</td>

                          <!-- Balance Due -->
                          <td>{{ $emp->bal_basic ?? 0 }}</td>
                          <td>{{ $emp->bal_ot ?? 0 }}</td>
                          <td>{{ $emp->bal_da ?? 0 }}</td>
                          <td>{{ $emp->bal_bonus ?? 0 }}</td>
                        </tr>
                      @endforeach   
                    @else
                      {{-- Show a single fallback row if no employee has emp_id --}}
                      <tr>
                      <td>1</td>

                       @for ($i = 2; $i <= 22; $i++)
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

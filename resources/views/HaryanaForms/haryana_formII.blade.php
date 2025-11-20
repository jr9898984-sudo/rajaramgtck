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
                    <tr>
                      <th colspan="12" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - II<br>
                        <span style="font-size:14px; font-weight:bold;">
                          REGISTER OF DEDUCTIONS FOR DAMAGE OR LOSS CAUSED TO THE EMPLOYER BY THE NEGLECT OR DEFAULT OF THE EMPLOYED PERSONS<br>
                          [ See Rule 21(4)(VIII) of Punjab Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                  <tr>
                    <th colspan="12" class="text-left" style="font-weight: normal;">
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
                    <th colspan="12" class="text-left" style="font-weight: normal;">
                        <strong>Month:</strong> {{ isset($details[0]['month']) && !empty($details[0]['month']) ? $details[0]['month'] : 'NIL' }}
                    </th>
                </tr>


                    <!-- Table Header -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Emp ID</th>
                      <th>Name of the employee</th>
                      <th>Father's / Husband's Name</th>
                      <th>Sex</th>
                      <th>Department</th>
                      <th>Damage or loss caused with date</th>
                      <th>Whether worker showed cause against deductions, if so, enter date & particulars of persons in whose presence the cause was shown</th>
                      <th>Date and amount of deductions imposed</th>
                      <th>Date and amount of fine imposed</th>
                      <th>Date on which fine realised</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>

                 <tbody>
                      @php
                          // Check if at least one employee_id exists
                          $hasEmployee = isset($details) && collect($details)->contains(function ($item) {
                              return !empty($item['emp_id']);
                          });
                      @endphp

                      @if($hasEmployee)
                          {{-- Show all available records --}}
                          @foreach($details as $index => $item)
                              <tr>
                                  <td>{{ $index + 1 }}</td>
                                  <td>{{ $item['emp_id'] ?? 'Nil' }}</td>
                                  <td>{{ $item['name'] ?? 'Nil' }}</td>
                                  <td>{{ $item['father_husband_name'] ?? 'Nil' }}</td>
                                  <td>{{ $item['sex'] ?? 'Nil' }}</td>
                                  <td>{{ $item['department'] ?? 'Nil' }}</td>
                                  <td>{{ $item['damage_loss_details'] ?? 'Nil' }}</td>
                                  <td>{{ $item['cause_shown'] ?? 'Nil' }}</td>
                                  <td>{{ $item['deduction_date_amount'] ?? 'Nil' }}</td>
                                  <td>{{ $item['fine_date_amount'] ?? 'Nil' }}</td>
                                  <td>{{ $item['fine_realised_date'] ?? 'Nil' }}</td>
                                  <td>{{ $item['remarks'] ?? 'Nil' }}</td>
                              </tr>
                          @endforeach
                      @else
                          {{-- No valid employee → show 1 NIL row --}}
                          <tr>
                              <td>1</td>
                              @for($j = 1; $j <= 11; $j++)
                                  <td>Nil</td>
                              @endfor
                          </tr>
                      @endif
                  </tbody>


                </table>
              </div> <!-- /.table-responsive -->

            </div> <!-- /.card-body -->
          </div> <!-- /.card -->
        </div> <!-- /.col -->
      </div> <!-- /.row -->
    </div> <!-- /.container -->
  </div> <!-- /.content-page -->
</div> <!-- /.wrapper -->

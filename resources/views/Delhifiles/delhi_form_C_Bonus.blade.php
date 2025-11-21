<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse; text-align:center; font-size:11px;">
                  <thead>
                    <!-- Main Title -->
                    <tr>
                      <th colspan="17" style="font-size:18px; font-weight:bold; padding:5px;">
                        FORM - C<br>
                        BONUS REGISTER<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 4(c) of Payment of Bonus Rules, 1975 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="8" class="text-left" style="padding:5px; font-weight: normal;">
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

                      <th colspan="9" class="text-left" style="padding:5px; font-weight: normal;">
                        <strong>No. of Working Days in Year:</strong>
                        {{ isset($workingDays) && !empty($workingDays) ? $workingDays : 'NIL' }}
                      </th>
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Emp ID</th>
                      <th rowspan="2">Name of the Employee</th>
                      <th rowspan="2">Father's / Husband's Name</th>
                      <th rowspan="2">Whether he has
                        completed 15
                        yrs. of age at
                        the beginning
                        of the 
                        accounting year
                        </th>
                        <th rowspan="2">Designation</th>
                        <th rowspan="2">No. of 
                        days
                        worked
                        in the
                        year
                        </th>
                        <th rowspan="2">Total salary
                        or wages
                        in the year
                        </th>
                        <th rowspan="2">Amt. of bonus
                        payable under
                        section 10 or
                        Section 11
                        as the
                        case may be
                        Ex-gratia
                        </th>
                        <th colspan="3">Deductions</th>
                        <th rowspan="2">Total sum 
                        deducted
                        (Col.9,10,
                        and 11.)
                        </th>
                        <th rowspan="2">Net amount 
                        payable
                        (Col. 8 
                        minus
                        Col. 12.)
                        </th>
                        <th rowspan="2">Amount Actually Paid</th>
                        <th rowspan="2">Date on Which Paid</th>
                        <th rowspan="2">Signature/thumb
                        Impression of 
                        the employee
                        </th>
                        </tr>

                        <!-- Deductions Subheader -->
                        <tr style="background-color:#f9f9f9;">
                        <th>Puja Bonus or 
                        other customary
                        bonus paid
                        during the
                        accounting year
                        </th>
                        <th>Interim 
                        bonus 
                        or bonus
                        paid in
                        advance
                        </th>
                        <th>Deduction on 
                        account of 
                        financial loss if
                        any caused by
                        misconduct of
                        the employee
                        </th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      @for ($i = 1; $i <= 17; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                  <tbody>
                    @php
                      // Check if at least one record has emp_id
                      $hasEmployee = false;
                      if(!empty($details)) {
                        for($i = 0; $i < count($details); $i++) {
                          if(isset($details[$i]['emp_id']) && !empty($details[$i]['emp_id'])) {
                            $hasEmployee = true;
                            break;
                          }
                        }
                      }
                    @endphp

                    @if($hasEmployee)
                      @for($i = 0; $i < count($details); $i++)
                        <tr>
                          <td>{{ $i + 1 }}</td>
                          <td>{{ isset($details[$i]['emp_id']) ? $details[$i]['emp_id'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['fullname']) ? $details[$i]['fullname'] : 'NIL' }}</td>
                          <td>
                            {{ isset($details[$i]['father_name']) ? $details[$i]['father_name'] : 'NIL' }} /
                            {{ isset($details[$i]['spouse_name']) ? $details[$i]['spouse_name'] : 'NIL' }}
                          </td>
                          <td>{{ isset($details[$i]['age']) && $details[$i]['age'] >= 15 ? 'Yes' : 'No' }}</td>
                          <td>{{ isset($details[$i]['designation']) ? $details[$i]['designation'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['days_worked']) ? $details[$i]['days_worked'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['total_salary']) ? $details[$i]['total_salary'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['bonus_payable']) ? $details[$i]['bonus_payable'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['puja_bonus']) ? $details[$i]['puja_bonus'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['interim_bonus']) ? $details[$i]['interim_bonus'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['misconduct_deduction']) ? $details[$i]['misconduct_deduction'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['total_deductions']) ? $details[$i]['total_deductions'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['net_payable']) ? $details[$i]['net_payable'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['amount_paid']) ? $details[$i]['amount_paid'] : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['date_paid']) ? \Carbon\Carbon::parse($details[$i]['date_paid'])->format('d-m-Y') : 'NIL' }}</td>
                          <td>{{ isset($details[$i]['employee_signature']) ? $details[$i]['employee_signature'] : 'NIL' }}</td>
                        </tr>
                      @endfor
                    @else
                      {{-- Render one empty NIL row with 17 columns --}}
                      <tr>
                        @for($j = 1; $j <= 17; $j++)
                          <td>NIL</td>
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
    </div> <!-- /.container-fluid -->
  </div> <!-- /.content-page -->
</div> <!-- /.wrapper -->

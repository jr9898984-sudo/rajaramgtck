<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">

              <style>
                body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; }
                table, th, td { border: 1px solid black; border-collapse: collapse; }
                th, td { padding: 4px; text-align: center; font-size: 11px; vertical-align: middle; word-wrap: break-word; }
                .text-left { text-align: left !important; }
                .table-responsive { width: 100%; overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table style="width:100%; border-collapse:collapse; table-layout:fixed;">
                  <thead>

                    <!-- Main Title -->
                    <tr>
                      <th colspan="25" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - G<br>
                        REGISTER OF WAGES / DEDUCTIONS / OVERTIME / ADVANCES<br>
                        <span style="font-size:12px;">[ See Rule 14 of Delhi Shops and Establishments Rules, 1954 ]</span>
                      </th>
                    </tr>

                    <!-- Row 1 -->
                   <tr>
                    <td colspan="13" class="text-left">
                      <strong>Name of the Establishment / Shop:</strong>
                      <span style="font-weight: normal;">
                        @if(isset($details[0]['branch_name']))
                          {{ $details[0]['branch_name'] }}
                        @else
                          NIL
                        @endif
                        
                      </span>
                    </td>

                    <td colspan="12" class="text-left">
                      <strong>Company Name:</strong>
                      <span style="font-weight: normal;">
                        @if(isset($details[0]['company_name']))
                          {{ $details[0]['company_name'] }}
                        @else
                          NIL
                        @endif
                      </span>
                    </td>
                  </tr>

                  <!-- Row 2 -->
                  <tr>
                    <td colspan="13" class="text-left">
                      <strong>Address of Establishment / Shop:</strong>
                      <span style="font-weight: normal;">
                        @if(isset($details[0]['branch_address']))
                          {{ $details[0]['branch_address'] }}
                        @else
                          NIL
                        @endif
                        -
                      </span>
                    </td>

                    <td colspan="12" class="text-left">
                      <strong>Company Address:</strong>
                      <span style="font-weight: normal;">
                        @if(isset($details[0]['company_address']))
                          {{ $details[0]['company_address'] }}
                        @else
                          NIL
                        @endif
                      </span>
                    </td>
                  </tr>

                  <!-- Row 3 -->
                  <tr>
                    <td colspan="13" class="text-left">
                      <strong>Nature of Establishment / Manufacturing Process / Business etc:</strong>
                      <span style="font-weight: normal;">
                        @if(isset($details[0]['nature_of_work']))
                          {{ $details[0]['nature_of_work'] }}
                        @else
                          NIL
                        @endif
                      </span>
                    </td>

                    <td colspan="12" class="text-left">
                      <strong>For the Month:</strong>
                      <span style="font-weight: normal;">
                        @if(isset($month))
                          {{ $month }}
                        @else
                          NIL
                        @endif
                      </span>
                    </td>
                  </tr>


                    <!-- Column Headers -->
                    <tr style="background-color:#f1f1f1;">
                      <th>Sl. No.</th>
                      <th>Name of the employee (ID/Token No. if any)</th>
                      <th>Age/ Date of Birth</th>
                      <th>Address</th>
                      <th>Education / Skill</th>
                      <th>Sex (M/F)</th>
                      <th>Father’s/ husband’s Name</th>
                      <th>Designation/ category / nature of work performed</th>
                      <th>Total No. of days worked</th>
                      <th>Category of Leave</th>
                      <th>Leaves availed (No. of days)</th>
                      <th>Leaves rejected</th>
                      <th>Total Balance Leaves</th>
                      <th>Other allowances</th>
                      <th>Over time worked (Hours)</th>
                      <th>Amount of OT wages</th>
                      <th>Any other amount</th>
                      <th>Total / gross wages</th>
                      <th>Advance / Loan details</th>
                      <th>Fines</th>
                      <th>Other deductions</th>
                      <th>Net amount payable</th>
                      <th>Signature</th>
                      <th>Termination details</th>
                      <th>Remarks</th>
                    </tr>

                  </thead>

                  <!-- Row of numbers -->
                  <tr>
                    @for ($i = 1; $i <= 25; $i++)
                      <th>{{ $i }}</th>
                    @endfor
                  </tr>

                  <tbody>

                    @php
                      $hasEmployee = !empty($details) && collect($details)->contains(function($item){
                          return isset($item->emp_id) && !empty($item->emp_id);
                      });
                    @endphp

                    @if($hasEmployee)

                      @foreach($details as $index => $emp)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $emp['employee_name'] ?? 'NIL' }} ({{ $emp['employee_code'] ?? 'NIL' }})</td>
                        <td>{{ $emp['age'] ?? 'NIL' }}</td>
                        <td>{{ $emp['address'] ?? 'NIL' }}</td>
                        <td>{{ $emp['education'] ?? 'NIL' }}</td>
                        <td>{{ $emp['gender'] ?? 'NIL' }}</td>
                        <td>{{ $emp['father_name'] ?? 'NIL' }}</td>
                        <td>{{ $emp['designation'] ?? 'NIL' }}</td>
                        <td>{{ $emp['days_worked'] ?? 'NIL' }}</td>
                        <td>{{ $emp['leave_category'] ?? 'NIL' }}</td>
                        <td>{{ $emp['leave_availed'] ?? 'NIL' }}</td>
                        <td>{{ $emp['leave_rejected'] ?? 'NIL' }}</td>
                        <td>{{ $emp['leave_balance'] ?? 'NIL' }}</td>
                        <td>{{ $emp['other_allowance'] ?? 'NIL' }}</td>
                        <td>{{ $emp['ot_hours'] ?? 'NIL' }}</td>
                        <td>{{ $emp['ot_amount'] ?? 'NIL' }}</td>
                        <td>{{ $emp['other_amount'] ?? 'NIL' }}</td>
                        <td>{{ $emp['gross_wages'] ?? 'NIL' }}</td>
                        <td>{{ $emp['advance'] ?? 'NIL' }}</td>
                        <td>{{ $emp['fine'] ?? 'NIL' }}</td>
                        <td>{{ $emp['deductions'] ?? 'NIL' }}</td>
                        <td>{{ $emp['net_pay'] ?? 'NIL' }}</td>
                        <td>{{ $emp['signature'] ?? 'NIL' }}</td>
                        <td>{{ $emp['termination'] ?? 'NIL' }}</td>
                        <td>{{ $emp['remarks'] ?? 'NIL' }}</td>
                      </tr>
                      @endforeach

                    @else
                      <!-- No data -->
                      <tr>
                        <td>1</td>
                        @for ($i = 1; $i <= 24; $i++)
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

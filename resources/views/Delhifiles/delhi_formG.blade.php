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
                          {{ $details[0]['employee_name'] ?? 'NIL' }}
                        </span>
                      </td>

                      <td colspan="12" class="text-left">
                        <strong>Company Name:</strong>
                        <span style="font-weight: normal;">
                          {{ $details[0]['employee_code'] ?? 'NIL' }}
                        </span>
                      </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr>
                      <td colspan="13" class="text-left">
                        <strong>Address of Establishment / Shop:</strong>
                        <span style="font-weight: normal;">
                          {{ $details[0]['address'] ?? 'NIL' }}
                        </span>
                      </td>

                      <td colspan="12" class="text-left">
                        <strong>Company Address:</strong>
                        <span style="font-weight: normal;">
                          {{ $details[0]['company_address'] ?? 'NIL' }}
                        </span>
                      </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr>
                      <td colspan="13" class="text-left">
                        <strong>Nature of Establishment / Business:</strong>
                        <span style="font-weight: normal;">
                          {{ $details[0]['work_nature'] ?? 'NIL' }}
                        </span>
                      </td>

                      <td colspan="12" class="text-left">
                        <strong>For the Month:</strong>
                        <span style="font-weight: normal;">
                          {{ $month ?? 'NIL' }} - {{ $year ?? 'NIL' }}
                        </span>
                      </td>
                    </tr>

                    <!-- Column Headers 25 -->
                    <tr style="background-color:#f1f1f1;">
                      <th>Sl. No.</th>
                      <th>Employee Name / Emp ID</th>
                      <th>Age / DoB</th>
                      <th>Address</th>
                      <th>Education / Skill</th>
                      <th>Sex</th>
                      <th>Father/Husband</th>
                      <th>Designation / Work</th>
                      <th>Days Worked</th>
                      <th>Leave Category</th>
                      <th>Leave Availed</th>
                      <th>Leave Rejected</th>
                      <th>Leave Balance</th>
                      <th>Other Allowances</th>
                      <th>OT Hours</th>
                      <th>OT Wages</th>
                      <th>Other Amount</th>
                      <th>Gross Wages</th>
                      <th>Advances</th>
                      <th>Fines</th>
                      <th>Deductions</th>
                      <th>Net Payable</th>
                      <th>Signature</th>
                      <th>Termination</th>
                      <th>Remarks</th>
                    </tr>

                  </thead>

                     <tr>
                      @for ($i = 1; $i <= 25; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  <tbody>


                    @php
                      // Check if ANY employee has emp_id
                      $hasEmployee = !empty($details) && collect($details)->contains(function($item){
                          return !empty($item->emp_id);
                      });
                  @endphp

                  @if($hasEmployee)
                      {{-- Show all employee records --}}
                      @foreach($details as $index => $emp)


                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['employee_name'] ?? 'NIL' }} ({{ $item['employee_code'] ?? 'NIL' }})</td>
                        <td>{{ $item['age'] ?? 'NIL' }}</td>
                        <td>{{ $item['address'] ?? 'NIL' }}</td>
                        <td>{{ $item['education'] ?? 'NIL' }}</td>
                        <td>{{ $item['gender'] ?? 'NIL' }}</td>
                        <td>{{ $item['father_name'] ?? 'NIL' }}</td>
                        <td>{{ $item['designation'] ?? 'NIL' }}</td>
                        <td>{{ $item['days_worked'] ?? 'NIL' }}</td>
                        <td>{{ $item['leave_category'] ?? 'NIL' }}</td>
                        <td>{{ $item['leave_availed'] ?? 'NIL' }}</td>
                        <td>{{ $item['leave_rejected'] ?? 'NIL' }}</td>
                        <td>{{ $item['leave_balance'] ?? 'NIL' }}</td>
                        <td>{{ $item['other_allowance'] ?? 'NIL' }}</td>
                        <td>{{ $item['ot_hours'] ?? 'NIL' }}</td>
                        <td>{{ $item['ot_amount'] ?? 'NIL' }}</td>
                        <td>{{ $item['other_amount'] ?? 'NIL' }}</td>
                        <td>{{ $item['gross_wages'] ?? 'NIL' }}</td>
                        <td>{{ $item['advance'] ?? 'NIL' }}</td>
                        <td>{{ $item['fine'] ?? 'NIL' }}</td>
                        <td>{{ $item['deductions'] ?? 'NIL' }}</td>
                        <td>{{ $item['net_pay'] ?? 'NIL' }}</td>
                        <td>{{ $item['signature'] ?? 'NIL' }}</td>
                        <td>{{ $item['termination'] ?? 'NIL' }}</td>
                        <td>{{ $item['remarks'] ?? 'NIL' }}</td>
                      </tr>
                      @endforeach

                    @else
                      <!-- NO DATA : SHOW 1 ROW WITH 25 NIL COLUMNS -->
                      <tr>
                        <td>1</td>
                        @for($i = 1; $i <= 24; $i++)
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

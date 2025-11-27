<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">

              <style>
                body { font-family: DejaVu Sans, sans-serif; }

                table {
                  width: 100%;
                  border: 1px solid black;
                  border-collapse: collapse;
                  table-layout: fixed;
                }

                th, td {
                  border: 1px solid black;
                  padding: 4px;
                  font-size: 10px;
                  text-align: center;
                  vertical-align: middle;
                  word-break: break-word;
                }

                .text-left { text-align: left !important; }

                tr { page-break-inside: avoid; }
                thead { display: table-header-group; }
              </style>

                <div class="table-responsive">
                  <table>

                    <thead>

                      <!-- MAIN TITLE -->
                      <tr>
                        <th colspan="16" style="font-size:16px; font-weight:bold; text-align:center;">
                          FORM - H<br>
                          REGISTER OF EMPLOYMENT AND REMUNERATION OF EMPLOYEES<br>
                          PART - II<br>
                          <span style="font-size:13px;">
                            [ See Rule 14 of Delhi Shops and Establishments Rules, 1954 ]
                          </span>
                        </th>
                      </tr>

                      <!-- ESTABLISHMENT INFO -->
                      <tr>
                        <th colspan="8" class="text-left" style="font-weight: normal;">
                          <strong>Name & Address:</strong>

                          @if(isset($details[0]))
                            {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                            {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                            {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                            {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                          @else
                            NIL
                          @endif
                        </th>

                        <th colspan="8" class="text-left" style="font-weight: normal;">
                          <strong>Working Hours:</strong>
                          {{ isset($details[0]['working_from_time']) ? $details[0]['working_from_time'] : 'NIL' }}
                          <strong>to</strong>
                          {{ isset($details[0]['working_to_time']) ? $details[0]['working_to_time'] : 'NIL' }}
                        </th>
                      </tr>

                      <tr>
                        <th colspan="16" class="text-left" style="font-weight: normal;">
                          <strong>Registration No:</strong>
                          {{ isset($details[0]['reg']) ? $details[0]['reg'] : 'NIL' }}
                        </th>
                      </tr>

                      <!-- HEADER ROW 1 -->
                      <tr style="background:#f1f1f1; font-weight:bold;">
                        <th rowspan="2">S.No</th>
                        <th rowspan="2">Emp Id</th>
                        <th rowspan="2">Name</th>
                        <th rowspan="2">Designation</th>

                        <th colspan="5">Remuneration Due</th>
                        <th colspan="4">Deductions</th>

                        <th rowspan="2">Net Amount</th>
                        <th rowspan="2">Signature</th>
                        <th rowspan="2">Payment Date</th>
                      </tr>

                      <!-- HEADER ROW 2 -->
                      <tr style="background:#f9f9f9; font-weight:bold;">
                        <th>Basic Wages</th>
                        <th>DA</th>
                        <th>Other Allow.</th>
                        <th>Consolidated</th>
                        <th>OT</th>

                        <th>Advance</th>
                        <th>Fine/Damage</th>
                        <th>Other</th>
                        <th>Total</th>
                      </tr>

                    </thead>

                    <tbody>

                      @php
                        $hasEmployee = !empty($details) &&
                          collect($details)->contains(function($e){
                            return isset($e['emp_id']) && $e['emp_id'] != '';
                          });
                      @endphp

                      @if($hasEmployee)
                        @foreach($details as $index => $emp)
                          <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ isset($emp['emp_id']) ? $emp['emp_id'] : 'NIL' }}</td>
                            <td>{{ isset($emp['name']) ? $emp['name'] : 'NIL' }}</td>
                            <td>{{ isset($emp['designation']) ? $emp['designation'] : 'NIL' }}</td>

                            <!-- REMUNERATION -->
                            <td>{{ isset($emp['basic_wages']) ? $emp['basic_wages'] : 0 }}</td>
                            <td>{{ isset($emp['da_allowances']) ? $emp['da_allowances'] : 0 }}</td>
                            <td>{{ isset($emp['other_allowances']) ? $emp['other_allowances'] : 0 }}</td>
                            <td>{{ isset($emp['consolidated_salary']) ? $emp['consolidated_salary'] : 0 }}</td>
                            <td>{{ isset($emp['over_time']) ? $emp['over_time'] : 0 }}</td>

                            <!-- DEDUCTIONS -->
                            <td>{{ isset($emp['advance_taken']) ? $emp['advance_taken'] : 0 }}</td>
                            <td>{{ isset($emp['fines']) ? $emp['fines'] : 0 }}</td>
                            <td>{{ isset($emp['damage_deduction']) ? $emp['damage_deduction'] : 0 }}</td>
                            <td>{{ isset($emp['other_deductions']) ? $emp['other_deductions'] : 0 }}</td>

                            <td>{{ isset($emp['total_deductions']) ? $emp['total_deductions'] : 0 }}</td>

                            <td>{{ isset($emp['signature']) ? $emp['signature'] : '' }}</td>
                            <td>{{ isset($emp['payment_date']) ? $emp['payment_date'] : '' }}</td>
                          </tr>
                        @endforeach

                      @else
                        <tr>
                          @for ($i = 1; $i <= 16; $i++)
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

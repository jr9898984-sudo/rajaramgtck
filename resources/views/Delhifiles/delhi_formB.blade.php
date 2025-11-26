<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">

              <style>
                body {
                  font-family: 'DejaVu Sans', sans-serif;
                  font-size: 11px;
                }
                table, th, td {
                  border: 1px solid black;
                  border-collapse: collapse;
                }
                th, td {
                  padding: 4px;
                  text-align: center;
                  font-size: 11px;
                  vertical-align: middle;
                  word-wrap: break-word;
                }
                .text-left { text-align: left !important; }
                .text-center { text-align: center; }
                .table-responsive {
                  width: 100%;
                  overflow-x: auto;
                }
                th[colspan] {
                  font-weight: bold;
                }
              </style>

              <div class="table-responsive">
                <table style="width:100%; border-collapse:collapse; table-layout:fixed;">

                  <thead>

                    <!-- MAIN TITLE -->
                    <tr>
                      <th colspan="25" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        FORMAT FOR WAGE REGISTER<br>
                        <span style="font-size:12px; font-weight:bold;">
                          Equal Remuneration Rules, 1976 and Ease of Compliance to Maintain Registers under various Labor Laws Rules, 2017
                        </span>
                      </th>
                    </tr>

                    <!-- WAGE RATE SECTION -->
                    <tr>
                      <th colspan="5">Rate of Minimum Wages and Since the Date</th>
                      <th colspan="5">Highly Skilled</th>
                      <th colspan="5">Skilled</th>
                      <th colspan="5">Semi-Skilled</th>
                      <th colspan="5">Un-Skilled</th>
                    </tr>

                    <tr>
                      <td colspan="5">Minimum Basic</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                    </tr>

                    <tr>
                      <td colspan="5">DA</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                    </tr>

                    <tr>
                      <td colspan="5">Over Time</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                      <td colspan="5">&nbsp;</td>
                    </tr>
                      <!-- ESTABLISHMENT DETAILS -->
                      <tr>
                          <th colspan="25" class="text-left" style="font-weight: normal;">
                              <strong>Name and Address of the Establishment: </strong>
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

                      <tr>
                          <th colspan="25" class="text-left" style="font-weight: normal;">
                              <strong>Name of Owner: </strong>
                              {{ isset($details[0]['emp_name']) ? $details[0]['emp_name'] : 'NIL' }}
                          </th>
                      </tr>

                      <tr>
                          <th colspan="25" class="text-left" style="font-weight: normal;">
                              <strong>LIN: </strong>
                              {{ isset($details[0]['lin_number']) ? $details[0]['lin_number'] : 'NIL' }}
                          </th>
                      </tr>

                      <tr>
                          <th colspan="25" class="text-left" style="font-weight: normal;">
                              <strong>Name and Location of Work: </strong>
                                  {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                                  {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }}                           </th>
                      </tr>

                      <tr>
                          <th colspan="25" class="text-left" style="font-weight: normal;">
                              <strong>Month: </strong>
                              {{ isset($month) ? $month : 'NIL' }}
                          </th>
                      </tr>

                    <!-- COLUMN HEADERS (EXACT 25 COLUMNS) -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Employee Id</th>
                      <th>Name</th>
                      <th>Father/Husband Name</th>
                      <th>Wages fixed incl. VDA</th>
                      <th>No. of Days worked</th>
                      <th>OT hours worked</th>
                      <th>Basic</th>
                      <th>Special Basic</th>
                      <th>DA / VDA</th>
                      <th>OT Payments</th>
                      <th>HRA</th>
                      <th>Others</th>
                      <th>Gross Total</th>
                      <th>ESI</th>
                      <th>PF</th>
                      <th>Income Tax</th>
                      <th>Society</th>
                      <th>Insurance</th>
                      <th>Recoveries</th>
                      <th>Others</th>
                      <th>Total Deductions</th>
                      <th>Net Payable</th>
                      <th>Employer PF Fund</th>
                      <th>Receipt / Bank Txn ID</th>
                    </tr>

                  </thead>

                  <tbody>

                    @if(isset($details) && !empty($details))
                      @foreach($details as $index => $item)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td>{{ $item['employee_id'] ?? 'Nil' }}</td>
                          <td>{{ $item['fullname'] ?? 'Nil' }}</td>
                          <td>{{ $item['father_name'] ?? ($item['spouse_name'] ?? 'Nil') }}</td>
                          <td>{{ $item['wages_fixed'] ?? 'Nil' }}</td>
                          <td>{{ $item['days_worked'] ?? 'Nil' }}</td>
                          <td>{{ $item['overtime_hours'] ?? 'Nil' }}</td>
                          <td>{{ $item['basic'] ?? 'Nil' }}</td>
                          <td>{{ $item['special_basic'] ?? 'Nil' }}</td>
                          <td>{{ $item['da_vda'] ?? 'Nil' }}</td>
                          <td>{{ $item['payment_overtime'] ?? 'Nil' }}</td>
                          <td>{{ $item['hra'] ?? 'Nil' }}</td>
                          <td>{{ $item['others'] ?? 'Nil' }}</td>
                          <td>{{ $item['gross_total'] ?? 'Nil' }}</td>
                          <td>{{ $item['esi'] ?? 'Nil' }}</td>
                          <td>{{ $item['pf'] ?? 'Nil' }}</td>
                          <td>{{ $item['income_tax'] ?? 'Nil' }}</td>
                          <td>{{ $item['society'] ?? 'Nil' }}</td>
                          <td>{{ $item['insurance'] ?? 'Nil' }}</td>
                          <td>{{ $item['recoveries'] ?? 'Nil' }}</td>
                          <td>{{ $item['others_deductions'] ?? 'Nil' }}</td>
                          <td>{{ $item['total_deductions'] ?? 'Nil' }}</td>
                          <td>{{ $item['net_payable'] ?? 'Nil' }}</td>
                          <td>{{ $item['employer_pf'] ?? 'Nil' }}</td>
                          <td>{{ $item['receipt_bank_txn'] ?? 'Nil' }}</td>
                        </tr>
                      @endforeach
                    @else
                      <tr>
                        <td>1</td>
                        @for($i = 1; $i <= 24; $i++)
                          <td>Nil</td>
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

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
                    <!-- Header -->
                    <tr>
                      <th colspan="30" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        WAGE REGISTER<br>
                        <span style="font-size:12px;">[ Ease of Compliance to Maintain Registers under various Labor Laws Rules, 2017 ]</span>
                      </th>
                    </tr>

                    <!-- Static Sections -->
                  <tr>
                  <th colspan="30" class="text-left" style="font-weight: normal;">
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
                  <th colspan="30" class="text-left" style="font-weight: normal;">
                      <strong>Name of Owner:</strong>
                      @if(isset($details[0]) && !empty($details[0]))
                          {{ isset($details[0]['owner_name']) && !empty($details[0]['owner_name']) ? $details[0]['owner_name'] : 'NIL' }}
                      @else
                          NIL
                      @endif
                  </th>
              </tr>

              <tr>
                  <th colspan="30" class="text-left" style="font-weight: normal;">
                      <strong>LIN:</strong>
                      @if(isset($details[0]) && !empty($details[0]))
                          {{ isset($details[0]['lin']) && !empty($details[0]['lin']) ? $details[0]['lin'] : 'NIL' }}
                      @else
                          NIL
                      @endif
                  </th>
              </tr>


        <tr>
              <th colspan="30" class="text-left" style="font-weight: normal;">
                  <strong>Name and Location of Work:</strong>
                  @if(isset($details[0]) && !empty($details[0]))
                      {{ isset($details[0]['branch_name']) && !empty($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                      {{ isset($details[0]['branch_address']) && !empty($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }}
                  @else
                      NIL
                  @endif
              </th>
          </tr>

            <tr>
                  <th colspan="30" class="text-left" style="font-weight: normal;">
                      <strong>Month:</strong> {{ isset($month) && !empty($month) ? $month : 'NIL' }}
                  </th>
              </tr>



                    <!-- Column Headers -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Employee Id</th>
                      <th>Name</th>
                      <th>Father/Husband Name</th>
                      <th>Wages fixed including VDA</th>
                      <th>No. of Days worked</th>
                      <th>Overtime hours worked</th>
                      <th>Basic</th>
                      <th>Special Basic</th>
                      <th>DA / VDA</th>
                      <th>Payments Overtime</th>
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
                      <th>Employer share PF Welfare Fund</th>
                      <th>Receipt by Employee / Bank Transaction id</th>
                      <th colspan="2">Date of Payment</th>
                      <th colspan="3">Employee Signature / Thumb Impression</th>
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
                          <td colspan="2">{{ $item['date_of_payment'] ?? 'Nil' }}</td>
                          <td colspan="3">{{ $item['employee_signature'] ?? 'Nil' }}</td>
                        </tr>
                      @endforeach
                    @else
                    @for($i = 1; $i <= 1; $i++)
                      <tr>
                          <td>{{ $i }}</td> <!-- Serial Number -->
                          @for($j = 1; $j <= 24; $j++) <!-- First 24 individual columns -->
                              <td>NIL</td>
                          @endfor
                          <td colspan="2">NIL</td> <!-- Date of Payment (2 columns) -->
                          <td colspan="3">NIL</td> <!-- Employee Signature / Thumb Impression (3 columns) -->
                      </tr>
                  @endfor

                    @endif
                  </tbody>
                </table>
              </div> <!-- table-responsive -->

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div> <!-- col -->
      </div> <!-- row -->
    </div> <!-- container -->
  </div> <!-- content-page -->
</div> <!-- wrapper -->

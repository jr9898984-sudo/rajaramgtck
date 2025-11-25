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
                    <!-- Header Title -->
                    <tr>
                      <th colspan="30" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        FORMAT FOR WAGE REGISTER<br>																

                        <span style="font-size:12px; font-weight:bold;">
                        Equal Remuneration Rules, 1976 and Ease of Compliance to Maintain Registers under various Labor Laws Rules, 2017                        </span>
                      </th>
                    </tr>

                    <!-- Wage Rate Section -->
                    <tr>
                      <th colspan="6" style="text-align:center; border:1px solid black;">Rate of Minimum Wages and Since the Date</th>
                      <th colspan="6" style="text-align:center; border:1px solid black;">Highly Skilled</th>
                      <th colspan="6" style="text-align:center; border:1px solid black;">Skilled</th>
                      <th colspan="6" style="text-align:center; border:1px solid black;">Semi-Skilled</th>
                      <th colspan="6" style="text-align:center; border:1px solid black;">Un-Skilled</th>
                    </tr>

                    <tr>
                      <td colspan="6" style="text-align:center; border:1px solid black;">Minimum Basic</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                    </tr>

                    <tr>
                      <td colspan="6" style="text-align:center; border:1px solid black;">DA</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                    </tr>

                    <tr>
                      <td colspan="6" style="text-align:center; border:1px solid black;">Over Time</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                      <td colspan="6" style="text-align:center; border:1px solid black;">&nbsp;</td>
                    </tr>

                    <!-- Establishment Details -->
                    <tr><th colspan="30" class="text-left">Name and Address of the Establishment:</th></tr>
                    <tr><th colspan="30" class="text-left">Name of Owner:</th></tr>
                    <tr><th colspan="30" class="text-left">LIN:</th></tr>
                    <tr><th colspan="30" class="text-left">Name and Location of Work:</th></tr>
                    <tr><th colspan="30" class="text-left">Month:</th></tr>

                    <table class="table table-bordered">
                        <thead>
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
                                        <td>{{ isset($item['employee_id']) && !empty($item['employee_id']) ? $item['employee_id'] : 'Nil' }}</td>
                                        <td>{{ isset($item['fullname']) && !empty($item['fullname']) ? $item['fullname'] : 'Nil' }}</td>
                                        <td>{{ isset($item['father_name']) && !empty($item['father_name']) ? $item['father_name'] : (isset($item['spouse_name']) && !empty($item['spouse_name']) ? $item['spouse_name'] : 'Nil') }}</td>
                                        <td>{{ isset($item['wages_fixed']) && !empty($item['wages_fixed']) ? $item['wages_fixed'] : 'Nil' }}</td>
                                        <td>{{ isset($item['days_worked']) && !empty($item['days_worked']) ? $item['days_worked'] : 'Nil' }}</td>
                                        <td>{{ isset($item['overtime_hours']) && !empty($item['overtime_hours']) ? $item['overtime_hours'] : 'Nil' }}</td>
                                        <td>{{ isset($item['basic']) && !empty($item['basic']) ? $item['basic'] : 'Nil' }}</td>
                                        <td>{{ isset($item['special_basic']) && !empty($item['special_basic']) ? $item['special_basic'] : 'Nil' }}</td>
                                        <td>{{ isset($item['da_vda']) && !empty($item['da_vda']) ? $item['da_vda'] : 'Nil' }}</td>
                                        <td>{{ isset($item['payment_overtime']) && !empty($item['payment_overtime']) ? $item['payment_overtime'] : 'Nil' }}</td>
                                        <td>{{ isset($item['hra']) && !empty($item['hra']) ? $item['hra'] : 'Nil' }}</td>
                                        <td>{{ isset($item['others']) && !empty($item['others']) ? $item['others'] : 'Nil' }}</td>
                                        <td>{{ isset($item['gross_total']) && !empty($item['gross_total']) ? $item['gross_total'] : 'Nil' }}</td>
                                        <td>{{ isset($item['esi']) && !empty($item['esi']) ? $item['esi'] : 'Nil' }}</td>
                                        <td>{{ isset($item['pf']) && !empty($item['pf']) ? $item['pf'] : 'Nil' }}</td>
                                        <td>{{ isset($item['income_tax']) && !empty($item['income_tax']) ? $item['income_tax'] : 'Nil' }}</td>
                                        <td>{{ isset($item['society']) && !empty($item['society']) ? $item['society'] : 'Nil' }}</td>
                                        <td>{{ isset($item['insurance']) && !empty($item['insurance']) ? $item['insurance'] : 'Nil' }}</td>
                                        <td>{{ isset($item['recoveries']) && !empty($item['recoveries']) ? $item['recoveries'] : 'Nil' }}</td>
                                        <td>{{ isset($item['others_deductions']) && !empty($item['others_deductions']) ? $item['others_deductions'] : 'Nil' }}</td>
                                        <td>{{ isset($item['total_deductions']) && !empty($item['total_deductions']) ? $item['total_deductions'] : 'Nil' }}</td>
                                        <td>{{ isset($item['net_payable']) && !empty($item['net_payable']) ? $item['net_payable'] : 'Nil' }}</td>
                                        <td>{{ isset($item['employer_pf']) && !empty($item['employer_pf']) ? $item['employer_pf'] : 'Nil' }}</td>
                                        <td>{{ isset($item['receipt_bank_txn']) && !empty($item['receipt_bank_txn']) ? $item['receipt_bank_txn'] : 'Nil' }}</td>
                                        <td colspan="2">{{ isset($item['date_of_payment']) && !empty($item['date_of_payment']) ? $item['date_of_payment'] : 'Nil' }}</td>
                                        <td colspan="3">{{ isset($item['employee_signature']) && !empty($item['employee_signature']) ? $item['employee_signature'] : 'Nil' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- If no records exist, show one row with all Nil -->
                                <tr>
                                    <td>1</td>
                                    @for($i = 1; $i <= 24; $i++)
                                        <td>Nil</td>
                                    @endfor
                                    <td colspan="2">Nil</td>
                                    <td colspan="3">Nil</td>
                                </tr>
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

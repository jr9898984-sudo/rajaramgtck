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

                    <!-- Header Title -->
                    <tr>
                      <th colspan="21" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - D <br>
                        [See Sub-Rule (1) of Rule 4] <br>
                        REGISTER OF WAGES
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="10" class="text-left">Name and Address of the Establishment</th>
                      <th colspan="11" class="text-left">Branch Data: Name of the Establishment and Address</th>
                    </tr>

                    <tr>
                      <th colspan="10" class="text-left">For the Month of</th>
                      <th colspan="11" class="text-left">Wage Month</th>
                    </tr>

                    <!-- Grouped Header Row -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S. No</th>
                      <th rowspan="2">Name of the Employee</th>
                      <th rowspan="2">Ticket No / Badge No</th>
                      <th rowspan="2">Occupation</th>

                      <!-- Amount Payable -->
                      <th colspan="5">Amount Payable During the Month</th>

                      <!-- Deductions -->
                      <th colspan="3">Total Amount Deducted During </th>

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
                      <th>Total Amount Deducted</th>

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
                      @for ($i = 1; $i <= 21; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                  <!-- Table Body -->
                  <tbody>
                    @for ($i = 1; $i <= 10; $i++)
                      <tr>
                        <td>{{ $i }}</td>
                        <td>EMP{{ 1000 + $i }}</td>
                        <td>{{ 200 + $i }}</td>
                        <td>Operator</td>

                        <!-- Amount Payable -->
                        <td>15000</td>
                        <td>1000</td>
                        <td>3000</td>
                        <td>500</td>
                        <td>19500</td>

                        <!-- Deductions -->
                        <td>0</td>
                        <td>200</td>
                        <td>200</td>

                        <!-- Amount Actually Paid -->
                        <td>15000</td>
                        <td>1000</td>
                        <td>3000</td>
                        <td>500</td>
                        <td>19500</td>

                         <td>15000</td>
                        <td>1000</td>
                        <td>3000</td>
                        <td>500</td>

                      </tr>
                    @endfor
                  </tbody>

                  <!-- Footer -->
                  <tfoot>
                    <tr>
                      <td colspan="21" style="text-align:right; font-size:12px; padding-top:20px;">
                        FOR Branch data : Name of the Establishment<br><br>
                        <b>Authorized Signatory</b>
                      </td>
                    </tr>
                  </tfoot>

                </table>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

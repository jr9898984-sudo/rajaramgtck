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
                        WAGE REGISTER<br>
                        <span style="font-size:12px; font-weight:bold;">
                        [ See Rule 6 of Equal Remuneration Rules, 1976 and Ease of Compliance to Maintain Registers under various Labor Laws Rules, 2017 ]
                        </span>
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
                    @for ($i = 1; $i <= 6; $i++)
                    <tr>
                      <td>{{ $i }}</td>
                      <td>EMP00{{ $i }}</td>
                      <td>Ravi Kumar</td>
                      <td>K. Suresh</td>
                      <td>16,000</td>
                      <td>26</td>
                      <td>10</td>
                      <td>8,000</td>
                      <td>2,000</td>
                      <td>1,600</td>
                      <td>800</td>
                      <td>1,000</td>
                      <td>300</td>
                      <td>13,600</td>
                      <td>196</td>
                      <td>1,200</td>
                      <td>300</td>
                      <td>100</td>
                      <td>200</td>
                      <td>160</td>
                      <td>60</td>
                      <td>2,196</td>
                      <td>11,406</td>
                      <td>1,800</td>
                      <td>TXN{{ $i }}</td>
                      <td colspan="2" >01-04-2024</td>
                      <td colspan="3">Signed</td>
                    </tr>
                    @endfor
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

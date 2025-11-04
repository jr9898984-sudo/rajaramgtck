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
                    <tr>
                      <th colspan="27" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM B<br>
                        FORMAT FOR WAGE REGISTER
                      </th>
                    </tr>

                    <tr>
                      <th colspan="5">Rate of Minimum Wages and Since the date</th>
                      <th colspan="5">Highly Skilled</th>
                      <th colspan="5">Skilled</th>
                      <th colspan="5">Semi-Skilled</th>
                      <th colspan="7">Un-Skilled</th>
                    </tr>

                    <tr>
                      <td colspan="5">Minimum Basic</td>
                      <td colspan="5"></td>
                      <td colspan="5"></td>
                      <td colspan="5"></td>
                      <td colspan="7"></td>
                    </tr>

                    <tr>
                      <td colspan="5">DA</td>
                      <td colspan="5"></td>
                      <td colspan="5"></td>
                      <td colspan="5"></td>
                      <td colspan="7"></td>
                    </tr>

                    <tr>
                      <td colspan="5">Over Time</td>
                      <td colspan="5"></td>
                      <td colspan="5"></td>
                      <td colspan="5"></td>
                      <td colspan="7"></td>
                    </tr>

                    <tr>
                      <th colspan="13" class="text-left">
                        Name and Address of the Employment
                      </th>
                      <th colspan="14" class="text-left">
                        Branch data : Name of the Establishment and Establishment Address
                      </th>
                    </tr>

                    <tr>
                      <th colspan="13" class="text-left">Name of Owner</th>
                      <th colspan="14" class="text-left">Branch data : Employer Name</th>
                    </tr>

                    <tr>
                      <th colspan="13" class="text-left">LIN</th>
                      <th colspan="14" class="text-left"></th>
                    </tr>

                    <tr>
                      <th colspan="13" class="text-left">Name and Location of Work</th>
                      <th colspan="14" class="text-left">Branch data : Branch Name</th>
                    </tr>

                    <tr>
                      <th colspan="13" class="text-left">Month</th>
                      <th colspan="14" class="text-left">Wage Month</th>
                    </tr>

                    <tr>
                      <th colspan="13" class="text-left">Wage Period From</th>
                      <th colspan="14" class="text-left">Wage Month</th>
                    </tr>

                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Employee Id</th>
                      <th>Name</th>
                      <th>Father/Husband Name</th>
                      <th>Wages fixed including VDA</th>
                      <th>No.of Days worked</th>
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
                      <th>Total</th>
                      <th>Net Payable</th>
                      <th>Employer share PF Welfare Fund</th>
                      <th>Receipt by Employee / Bank Transaction id</th>
                      <th>Date of Payment</th>
                      <th>Employee Signature / Thumb Impression</th>
                    </tr>
                  </thead>

                  <tbody>
                    @for ($i = 1; $i <= 5; $i++)
                    <tr>
                      <td>{{ $i }}</td>
                      <td>EMP00{{ $i }}</td>
                      <td>Ravi Kumar</td>
                      <td>K. Suresh</td>
                      <td>15,000</td>
                      <td>26</td>
                      <td>10</td>
                      <td>8,000</td>
                      <td>2,000</td>
                      <td>1,500</td>
                      <td>800</td>
                      <td>1,000</td>
                      <td>300</td>
                      <td>13,600</td>
                      <td>195</td>
                      <td>1,200</td>
                      <td>300</td>
                      <td>100</td>
                      <td>200</td>
                      <td>150</td>
                      <td>50</td>
                      <td>2,195</td>
                      <td>11,405</td>
                      <td>1,800</td>
                      <td>TXN{{ $i }}</td>
                      <td>01-04-2024</td>
                      <td>Signed</td>
                    </tr>
                    @endfor

                    <!-- Authorized Signatory row inside table -->
                    <tr>
                      <td colspan="27" style="text-align: right; font-size: 12px; padding: 10px;">
                        FOR Branch Data : Name of the Establishment<br><br>
                        <b>Authorized Signatory</b>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div> <!-- table responsive -->

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div> <!-- col -->
      </div> <!-- row -->
    </div> <!-- container -->
  </div> <!-- content-page -->
</div> <!-- wrapper -->

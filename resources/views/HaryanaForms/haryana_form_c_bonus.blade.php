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
                    <th colspan="18" style="text-align:center; font-size:18px; font-weight:bold;">
                      FORM - C<br>
                      BONUS REGISTER<br>
                      <span style="font-size:14px; font-weight:bold;">
                        [ See Rule 4(c) of Payment of Bonus Rules, 1975 ]
                    </span>
                    </th>
                  </tr>


                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="9" class="text-left">Name of the Establishment:</th>
                      <th colspan="9" class="text-left">No. of Working Days in Year:</th>
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Emp ID</th>
                      <th rowspan="2">Name of the Employee</th>
                      <th rowspan="2">Father's / Husband's Name</th>
                      <th rowspan="2">Whether completed 15 years of age at beginning of accounting year</th>
                      <th rowspan="2">Designation</th>
                      <th rowspan="2">No. of days worked in the year</th>
                      <th rowspan="2">Total Salary or Wages in respect of the accounting year</th>
                      <th rowspan="2">Amt. of bonus payable under section 10 or Section 11 as the case may be (Ex-gratia)</th>
                      <th colspan="4">Deductions</th>
                      <th rowspan="2">Total Sum Deducted (Col.9,10, and 11.)</th>
                      <th rowspan="2">Net Amount Payable (Col.8 minus col.12.)</th>
                      <th rowspan="2">Amount Actually Paid</th>
                      <th rowspan="2">Date on Which Paid</th>
                      <th rowspan="2">Signature / Thumb Impression of Employee</th>
                    </tr>

                    <!-- Table Header Row 2 (Deductions Subheaders) -->
                    <tr style="background-color:#f9f9f9;">
                      <th>Puja Bonus or  other customarybonus paid during the accounting year</th>
                      <th>Interim bonus / Bonus paid in advance</th>
                       <th>Amount of income-tax deducted</th>

                      <th>Deduction on  account of  financial loss if any caused by misconduct of the employee </th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      @for ($i = 1; $i <= 11; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                      <th>11(A)</th>
                      <th>12</th>
                      <th>13</th>
                      <th>14</th>
                      <th>15</th>
                      <th>16</th>
                      <th>17</th>
                    </tr>

                  </thead>

                  <!-- Table Body -->
                  <tbody>
                    @for ($i = 1; $i <= 10; $i++)
                      <tr>
                        <td>{{ $i }}</td>
                      <td></td>
                                            <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>

                      </tr>
                    @endfor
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

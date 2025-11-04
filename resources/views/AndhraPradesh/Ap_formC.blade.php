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
                      <th colspan="16" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM C<br>
                        BONUS REGISTER<br>
                        (See Rule 4(c))
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="4" class="text-left">Name of the Establishment:</th>
                      <th colspan="4" class="text-left">Branch Data: Name & Address of Establishment</th>
                      <th colspan="4" class="text-left">No. of Working Days in Year:</th>
                      <th colspan="4" class="text-left"></th>
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Emp ID</th>
                      <th rowspan="2">Name of the Employee</th>
                      <th rowspan="2">Father's / Husband's Name</th>
                      <th rowspan="2">Whether completed 15 years of age at beginning of accounting year</th>
                      <th rowspan="2">No. of days worked in the year</th>
                      <th rowspan="2">Total Salary or Wages in the year</th>
                      <th rowspan="2">Amt. of bonus payable under section 10 or Section 11 as the case may be (Ex-gratia)</th>
                      <th colspan="3">DEDUCTIONS</th>
                      <th rowspan="2">Total Sum Deducted (Col 9–11)</th>
                      <th rowspan="2">Net Amount Payable (Col 8 – 12)</th>
                      <th rowspan="2">Amount Actually Paid</th>
                      <th rowspan="2">Date of Payment</th>
                      <th rowspan="2">Signature / Thumb Impression of Employee</th>
                    </tr>

                    <!-- Table Header Row 2 (Deductions Subheaders) -->
                    <tr style="background-color:#f9f9f9;">
                      <th>Puja Bonus or  other customarybonus paid during the accounting year</th>
                      <th>Interim bonus / Bonus paid in advance</th>
                      <th>Deduction on  account of  financial loss if any caused by misconduct of the employee </th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      @for ($i = 1; $i <= 16; $i++)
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
                        <td>Ravi Kumar</td>
                        <td>K. Suresh</td>
                        <td>Yes</td>
                        <td>285</td>
                        <td>180000</td>
                        <td>9000</td>
                        <td>1000</td>
                        <td>500</td>
                        <td>200</td>
                        <td>1700</td>
                        <td>7300</td>
                        <td>7300</td>
                        <td>31-03-2024</td>
                        <td>Signed</td>
                      </tr>
                    @endfor
                  </tbody>

                  <!-- Footer -->
                  <tfoot>
                    <tr>
                      <td colspan="16" style="text-align:right; font-size:12px; padding-top:20px;">
                        FOR Name of the Establishment<br><br>
                        <b>Authorized Signatory</b>
                      </td>
                    </tr>
                  </tfoot>

                </table>
              </div> <!-- table responsive -->

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div> <!-- col -->
      </div> <!-- row -->
    </div> <!-- container -->
  </div> <!-- content-page -->
</div> <!-- wrapper -->

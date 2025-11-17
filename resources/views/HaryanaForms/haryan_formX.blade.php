<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-11">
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
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>

                    <!-- Main Heading -->
                    <tr>
                      <th colspan="23" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - X<br>
                        REGISTER OF EMPLOYEES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 21(4), 26(5) of Punjab Minimum Wages Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Details -->
                    <tr>
                      <th colspan="12" style="text-align:left;">Name and Address of the Establishment:</th>
                      <th colspan="11" style="text-align:left;"></th>
                    </tr>

                    <tr>
                      <th colspan="12" style="text-align:left;">Month:</th>
                      <th colspan="11" style="text-align:left;"></th>
                    </tr>

                    <!-- Header Main Row -->
                    <tr style="background-color:#f1f1f1; text-align:center;">

                      <th rowspan="2">Sl No</th>
                      <th rowspan="2">Employee ID</th>
                      <th rowspan="2">Name</th>
                      <th rowspan="2">Father's Name</th>
                      <th rowspan="2">Rank</th>
                      <th rowspan="2">Sex</th>
                      <th rowspan="2">Department</th>
                      <th rowspan="2">Actual Days Worked</th>
                      <th rowspan="2">Basic Pay per Month / Wages</th>
                      <th rowspan="2">Amount Piece Work</th>
                      <th rowspan="2">Due Holidays with Pay</th>
                      <th rowspan="2">Casual/Sick/National Festival Holiday</th>
                      <th rowspan="2">Total Amount Dues (10 to 13)</th>
                      <th rowspan="2">Advance</th>
                      <th rowspan="2">Fine</th>
                      <th rowspan="2">Damage</th>

                      <th colspan="3">Deductions</th>

                      <th rowspan="2">Total Deductions (15 to 20)</th>
                      <th rowspan="2">Net Amount Payable (14 to 21)</th>
                      <th rowspan="2">Signature</th>
                      <th rowspan="2">Remarks</th>

                    </tr>

                    <!-- Deductions Sub-Headers -->
                    <tr style="background-color:#f1f1f1; text-align:center;">
                      <th>Provident Fund</th>
                      <th>Family Pension Fund</th>
                      <th>Employee State Insurance</th>
                    </tr>

                  </thead>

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

                        <!-- 3 Deductions -->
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
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

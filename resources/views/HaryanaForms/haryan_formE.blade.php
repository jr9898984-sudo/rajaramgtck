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
                .text-left { text-align: left; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>

                    <tr>
                      <th colspan="16" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - E<br>
                        <span style="font-size:14px; font-weight:bold;">REGISTER OF DEDUCTIONS</span><br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 5 of Haryana Shops and Commercial Establishments Rules, 1958 ]
                        </span>
                      </th>
                    </tr>

                    <tr>
                      <th colspan="12" class="text-left">Name and Address of the Establishment:</th>
                      <th colspan="4" class="text-left">Month:</th>

                    </tr>

                    <tr>
                     <th colspan="16" class="text-left">Acts and Omissions approved by the authorities:</th>

                    </tr>

                    <!-- Header Titles -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No.</th>
                      <th>Emp. ID</th>
                      <th>Name of the employee</th>
                      <th>Parentage</th>
                      <th>Wage period</th>
                      <th>Wages payable</th>
                      <th>Amount deducted</th>
                      <th>Fault for which deduction made</th>
                      <th>Date of deduction</th>
                      <th>Whether employee showed cause against deduction</th>
                      <th>Amount of deduction & purpose utilized</th>
                      <th>Date of utilization</th>
                      <th>Balance with employer</th>
                      <th>Signature of employee</th>
                       <th>Signature of employer</th>

                      <th>Remarks</th>
                    </tr>

                    <!-- Column Number Row -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 15; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                  <!-- Body -->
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

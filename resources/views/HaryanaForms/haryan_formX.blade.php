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
                      <th colspan="10" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - X<br>
                        REGISTER OF WAGES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 26(1) of Punjab Minimum Wages Rules, 1950 ]
                        </span>
                      </th>
                    </tr>
                   

                    <!-- Establishment Details -->
                    <tr>
                      <th colspan="10" style="text-align:left;">Name and Address of the Establishment:</th>
                    </tr>

                    <tr>
                      <th colspan="10" style="text-align:left;">Month:</th>
                    </tr>



                    <!-- Main Column Headers (9 Columns) -->
                    <tr style="background-color:#f1f1f1; text-align:center;">
                      <th>S.No.</th>
                       <th>Emp ID</th>
                      <th>Name of employee</th>
                      <th>Wage
                      period</th>
                   <th>Minimum
                      rates of
                      wages
                      payable</th>
                  <th>Dates
                      on
                      which
                      overtime
                      worked</th>
                  <th>Gross
                      wages
                      payable</th>
                  <th>Deductions,
                      if any</th>
                  <th>Actual
                      wages
                      paid</th>
                  <th>Signature
                      or thumb
                      impression
                      of the
                      employee</th>
                </tr>
                  </thead>

                  <tbody>
                    
                 <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 9; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                    @for ($i = 1; $i <= 10; $i++)
                    <tr>
                      <td>{{ $i }}</td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td> <!-- Deductions single column -->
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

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
                      <th colspan="5" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        Register of Festival Holidays, Casual and Sick Leave in respect of Shri...........
                        for the year..........<br>
                        <span style="font-size:12px; font-weight:bold;">
                          [ See Rule 7(2) of the Punjab Industrial Establishments (National and
                          Festival Holidays and Casual and Sick Leave) Rules, 1966 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Details -->
                    <tr>
                      <th colspan="3" style="text-align:left;">Date of Joining Service:</th>
                      <th colspan="2" style="text-align:left;">Emp ID:</th>

                    </tr>

                    <tr>
                      <th colspan="5" style="text-align:left;">Whether covered by the Employees State Insurance Scheme:</th>
                    </tr>

                    <!-- Main Column Headers (5 Columns) -->
                    <tr style="background-color:#f1f1f1; text-align:center;">
                      <th>S.No.</th>
                      <th>Number of Festival Holidays/casual/ Sick leave due at the beginning of the year</th>
                      <th>Period of which festival holidays/ casual/sick leave applied for</th>
                      <th>Whether granted or refused</th>
                      <th>Remarks</th>
                    </tr>

                  </thead>

                  <tbody>

                  <tr>
                    
                      @for ($i = 1; $i <= 5; $i++)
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

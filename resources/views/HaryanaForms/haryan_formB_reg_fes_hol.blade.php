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

                    <!-- Main title -->
                    <tr>
                      <th colspan="10" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        REGISTER OF FESTIVAL HOLIDAYS<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 7(2) of Haryana Industrial Establishments 
                          (National and Festival Holidays and Casual and Sick Leave) Rules, 1966 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment -->
                    <tr>
                      <th colspan="5" style="text-align:left;">Name and Address of Establishment :</th>
                      <th colspan="5" style="text-align:left;"></th>
                    </tr>

                    <tr>
                      <th colspan="5" style="text-align:left;">Month :</th>
                      <th colspan="5" style="text-align:left;"></th>
                    </tr>

                    <!-- Header row -->
                    <tr style="background-color:#f1f1f1;">

                      <th>S.No</th>
                      <th>Employee ID</th>
                      <th>Name of the Employee</th>
                      <th>Date of Joining</th>
                      <th>Whether Covered by Employee State Insuarnce Scheme</th>
                      <th>Name of Festival holidays/casual/sick leave due at the beginning of the year</th>
                      <th>Period of which Festival holidays/casual/sick leave applied for</th>
                      <th>Whether granted or refused</th>
                      <th>Remarks</th>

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

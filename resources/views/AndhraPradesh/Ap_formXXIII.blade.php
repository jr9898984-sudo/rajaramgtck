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
                .text-center { text-align: center; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>

                   <tr>
                    <th colspan="12" style="text-align:center; font-size:18px; font-weight:bold;">
                      FORM - XXIII<br>
                      REGISTER OF WAGES<br>
                      <span style="font-size:14px; font-weight:bold;">
                        [See  Rule 29(2) - Andhra Pradesh Shops and Establishments Rules, 1990]
                      </span>
                    </th>
                  </tr>
                   
                    <tr>
                      <th colspan="7" class="text-left">Name and Address of the Establishment</th>
                      <th colspan="5" class="text-left"></th>
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left">Wage period	</th>
                      <th colspan="5" class="text-left"></th>
                    </tr>

                      <tr>
                      <th colspan="7" class="text-left">Address	</th>
                      <th colspan="5" class="text-left"></th>
                    </tr>

                      <tr>
                      <th colspan="7" class="text-left">Registration No:</th>
                      <th colspan="5" class="text-left"></th>
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                        <th >S.No</th>
                        <th >E.Code </th>
                        <th >Name of the Employee</th>
                        <th >Date of Appointment</th>
                        <th >Rate of wages</th>
                        <th   >Normal wages earned</th>
                        <th >Wages earned for overtime work</th>
                        <th >Gross wages payable</th>
                        <th >Deductions if any and reasons thereof</th>
                        <th >Actual wages paid</th>
                        <th >Date of payment</th>
                        <th >Signature or thumb impressions of the employee</th>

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

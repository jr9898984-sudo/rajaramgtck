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

                    <!-- Header Title -->
                    <tr>
                      <th colspan="12" style="text-align:center; font-size:18px; font-weight:bold;">
                         Form XXIII <br>
                        [See Rule 29 (2)]<br>
                        Register of Wages																
                      </th>
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left">Name and Address of the Establishment</th>
                      <th colspan="5" class="text-left">Branch Data: Name & Address of Establishment</th>
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left">Wage period	</th>
                      <th colspan="5" class="text-left">Wage Month</th>
                    </tr>

                      <tr>
                      <th colspan="7" class="text-left">Address	</th>
                      <th colspan="5" class="text-left">Branch data : Establishment Address</th>
                    </tr>

                      <tr>
                      <th colspan="7" class="text-left">Registration No:</th>
                      <th colspan="5" class="text-left">Branch data : Registeration Certificate No</th>
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                        <th rowspan="2">S.No</th>
                        <th rowspan="2">E.Code </th>
                        <th rowspan="2">Name of the Employee</th>
                        <th rowspan="2">Date of Appointment</th>
                        <th rowspan="2">Rate of wages</th>
                        <th  rowspan="2" >Normal wages earned</th>
                        <th rowspan="2">Wages earned for overtime work</th>
                        <th rowspan="2">Gross wages payable</th>
                        <th rowspan="2">Deductions if any and reasons thereof</th>
                        <th rowspan="2">Actual wages paid</th>
                        <th rowspan="2">Date of payment</th>
                        <th rowspan="2">Signature or thumb impressions of the employee</th>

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

                  <!-- Footer -->
                  <tfoot>
                    <tr>
                      <td colspan="12" style="text-align:right; font-size:11px; padding-top:10px;">
                        FOR Branch Data : Name of the Establishment
                        <br><br>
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

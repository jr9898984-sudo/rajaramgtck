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
                .text-center { text-align: left; }
                .text-center { text-align: center; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>

         


                   <tr>
                    <th colspan="15" style="text-align:center; font-size:18px; font-weight:bold;">
                      FORM - XXV<br>
                      REGISTER OF LEAVE<br>
                      <span style="font-size:14px; font-weight:bold;">
                       [See Rule 29(6) of Andhra Pradesh Shops and Establishments Rules, 1990]
                      </span> 
                    </th>
                  </tr>


                  <tr>
                    <th colspan="4" style="text-align:left;">Name of the Establishment/Shop :</th>
                    <th colspan="4" style="text-align:left;">&nbsp;</th>
                    <th colspan="4" style="text-align:left;">Name of the Employee :</th>
                    <th colspan="3" style="text-align:left;">&nbsp;</th>
                  </tr>

                  <tr>
                    <th colspan="4" style="text-align:left;">Address :</th>
                    <th colspan="4" style="text-align:left;">&nbsp;</th>
                    <th colspan="4" style="text-align:left;">Father’s / Husband’s Name :</th>
                    <th colspan="3" style="text-align:left;">&nbsp;</th>
                  </tr>

                  <tr>
                    <th colspan="4" style="text-align:left;">Registration No :</th>
                    <th colspan="4" style="text-align:left;">&nbsp;</th>
                    <th colspan="4" style="text-align:left;">Date of Appointment :</th>
                    <th colspan="3" style="text-align:left;">&nbsp;</th>
                  </tr>


                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                        <th rowspan="2">Date of application</th>
                        <th rowspan="2">Applied From </th>
                        <th rowspan="2">Applied to </th>
                        <th rowspan="2">No. of days</th>
                        <th rowspan="2">No. of days to which the employee is entitled</th>
                        <th  colspan="3" >Leave granted </th>
                        <th rowspan="2">Balance</th>
                        <th colspan="3">If refused, in part or full</th>
                        <th rowspan="2">Reasons</th>
                        <th rowspan="2">Signature of the employee</th>
                        <th rowspan="2">Signature of Employer</th>
                    </tr>
                    <tr>
                    <th>From</th>
                    <th>To</th>
                    <th>No. of days</th>

                     <th>From</th>
                    <th>To</th>
                    <th>No. of days</th>



                    </tr>

                     <tr>
                    @for ($i = 1; $i <= 15; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                  <!-- Table Body -->
                  <tbody>
                    @for ($i = 1; $i <= 10; $i++)
                      <tr>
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

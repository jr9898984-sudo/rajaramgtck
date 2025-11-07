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
                    <th colspan="18" style="text-align:center; font-size:18px; font-weight:bold;">
                      FORM - IV<br>
                      MINIMUM WAGES ACT<br>
                      <span style="font-size:14px; font-weight:bold;">
                        [See Rule 29 (2) – Andhra Pradesh Minimum Wages Rules, 1960]
                      </span>
                    </th>
                  </tr>
                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="9" class="text-left">Name and Address of the Establishment:</th>
                      <th colspan="9" class="text-left"></th>
                    </tr>

                    <tr>
                      <th colspan="9" class="text-left">Month:</th>
                      <th colspan="9" class="text-left"></th>
                    </tr>

                    <!-- Table Header -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Emp ID</th>
                      <th>Name</th>
                      <th>Father's / Husband's Name</th>
                      <th>Sex</th>
                      <th>Designation</th>
                      <th>Department</th>
                      <th>Dates on which overtime worked</th>
                      <th>Extent of overtime on each occasion</th>
                      <th>Total overtime worked or production (in case of piece workers)</th>
                      <th>Normal hours</th>
                      <th>Normal rate</th>
                      <th>Overtime rate</th>
                      <th>Normal earnings</th>
                      <th>Overtime earnings</th>
                      <th>Total earnings</th>
                      <th colspan = "2">Dates on which overtime payments made</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 15; $i++)
                        <th >{{ $i }}</th>
                      @endfor
                      <th colspan = "2">16</th>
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
                        <td colspan = "2" ></td>
                      </tr>
                    @endfor
                  </tbody>

                  <!-- Footer -->
                  <tfoot>
                    <tr>
                      <td colspan="18" style="text-align:right; font-size:11px; padding-top:10px;">
                        FOR Branch data: Name of the Establishment
                        <br><br>
                        <b>Authorized Signatory</b>
                      </td>
                    </tr>
                  </tfoot>

                </table>
              </div> <!-- /.table-responsive -->

            </div> <!-- /.card-body -->
          </div> <!-- /.card -->
        </div> <!-- /.col -->
      </div> <!-- /.row -->
    </div> <!-- /.container -->
  </div> <!-- /.content-page -->
</div> <!-- /.wrapper -->

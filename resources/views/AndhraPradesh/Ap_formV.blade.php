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

                  <tr>
                    <th colspan="40" style="text-align:center; font-size:18px; font-weight:bold;">
                      FORM - V<br>
                      MUSTER ROLL<br>
                      <span style="font-size:14px; font-weight:bold;">
                        [See Rule 30(1) – Andhra Pradesh Minimum Wages Rules, 1960]
                      </span>
                    </th>
                  </tr>


                    <!-- Establishment Info -->
                    <tr style="text-align:left;">
                      <th   style="text-align:left;" colspan="7">Name and Address of the Establishment:</th>
                      <th colspan="33"></th>
                    </tr>

                    <!-- Table Header -->
                    <tr>
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Emp Code</th>
                      <th rowspan="2">Name</th>
                      <th rowspan="2">Father's / Husband's Name</th>
                      <th rowspan="2">Sex</th>
                      <th rowspan="2">Location</th>
                      <th rowspan="2">Nature of Work / Designation</th>
                      <th colspan="31">For the period ending </th>
                      <th rowspan="2" colspan = "2">Remarks - Resigned</th>
                    </tr>

                    <!-- Day Numbers -->
                    <tr>
                      @for ($i = 1; $i <= 31; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                  <tbody>
                    <!-- Example Row 1 -->
                    <tr>
                      <td>1</td>
                      <td>E001</td>
                      <td class="text-left">Ravi Kumar</td>
                      <td class="text-left">S. Ramesh</td>
                      <td>Male</td>
                      <td>Bangalore</td>
                      <td>Software Engineer</td>
                      @for ($i = 1; $i <= 31; $i++)
                        <td>{{ $i % 7 == 0 ? 'A' : 'P' }}</td>
                      @endfor
                      <td colspan = "2" >Resigned</td>
                    </tr>

                    <!-- Example Row 2 -->
                    <tr>
                      <td>2</td>
                      <td>E002</td>
                      <td class="text-left">Priya Sharma</td>
                      <td class="text-left">K. Sharma</td>
                      <td>Female</td>
                      <td>Mysore</td>
                      <td>Designer</td>
                      @for ($i = 1; $i <= 31; $i++)
                        <td>{{ $i % 6 == 0 ? 'A' : 'P' }}</td>
                      @endfor
                      <td colspan = "2">-</td>
                    </tr>

                    <!-- Empty Rows for future entries -->
                    @for ($i = 3; $i <= 10; $i++)
                      <tr>
                        <td>{{ $i }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        @for ($d = 1; $d <= 31; $d++)
                          <td></td>
                        @endfor
                        <td colspan = "2"></td>
                      </tr>
                    @endfor
                  </tbody>

                
                </table>
              </div> <!-- /.table-responsive -->

            </div> <!-- /.card-body -->
          </div> <!-- /.card -->
        </div> <!-- /.col -->
      </div> <!-- /.row -->
    </div> <!-- /.container -->
  </div> <!-- /.content-page -->
</div> <!-- /.wrapper -->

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
                      <th colspan="14" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - III<br>
                        REGISTER OF NATIONAL AND FESTIVAL HOLIDAYS<br>
                          <span style="font-size:14px; font-weight:bold;">
                          [See Rule 6(1) - Andhra Pradesh Factories and Establishments (National, Festival and Other Holidays) Rules, 1974]<br>
                        </span>
                      </th>
                    </tr>
                    <tr>
                      <th colspan="6" class="text-left">Name of the Establishment / Shop :</th>
                      <th colspan="8" class="text-left"></th>
                    </tr>

                    <!-- Table Header Rows -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Name of Employee</th>
                      <th rowspan="2">DOJ</th>
                      <th rowspan="2">Ticket No. / Father's Name</th>

                      @for ($i = 1; $i <= 9; $i++)
                        <th rowspan="1">{{ $i }}</th>
                      @endfor

                      <th rowspan="2">Remarks</th>
                    </tr>

                    <tr>
                      @for ($i = 1; $i <= 9; $i++)
                        <th> Holiday Date & Remarks</th>
                      @endfor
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

                        @for ($j = 1; $j <= 9; $j++)
                          <td></td>
                        @endfor

                        <td></td>
                      </tr>
                    @endfor
                  </tbody>

                  <!-- Footer -->
                  <tfoot>
                    <tr>
                      <td colspan="14" style="text-align:left; font-size:11px;">
                        <b>Note:</b> To be marked as follows — 
                        <br>
                        <b>NH/FH:</b> Holiday allowed,&nbsp;
                        <b>W/D:</b> Work on double wages,&nbsp;
                        <b>W/H:</b> Work with substituted holiday,&nbsp;
                        <b>N/E:</b> Not eligible for wages.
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

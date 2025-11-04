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
                      <th colspan="14" style="text-align:center; font-size:18px; font-weight:bold;">
                        Form No. III<br>
                        [See sub-rule (1) of rule 6]<br>
                        Register of National and Festival Holidays
                      </th>
                    </tr>

                    <tr>
                      <th colspan="14" class="text-left">
                        The Andhra Pradesh Factories & Establishments (National and Festival Holidays) Act, 1974
                      </th>
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left">Name of the Establishment / Shop :</th>
                      <th colspan="7" class="text-left">Branch Data: Name & Address of Establishment</th>
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left"></th>
                      <th colspan="7" class="text-left">
                        Days, dates and months of the year on which National and Festival Holidays are allowed under Section 3 of the Andhra Pradesh Factories & Establishments (National and Festival Holidays) Act, 1974
                      </th>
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
                        <th>Holiday Master: Holiday Date & Remarks</th>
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
                    <tr>
                      <td colspan="14" style="text-align:right; font-size:11px; padding-top:10px;">
                        FOR Branch Data : Name of the Establishment<br><br>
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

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
                        Form II<br>
                        [Rule 22(4) iii]<br>
                        Register of deduction for damage or loss caused to the employer by the neglect or default of the employed persons								


                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="7" class="text-left">Name of the Establishment:</th>
                      <th colspan="6" class="text-left">Branch Data: Name & Address of Establishment</th>
                     
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left">Month	</th>
                      <th colspan="6" class="text-left">Wage Month</th>
                     
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="1">S.No</th>
                      <th rowspan="1">Emp ID</th>
                      <th rowspan="1">Name</th>
                      <th rowspan="1">Father's / Husband' Name</th>
                      <th rowspan="1">Sex</th>
                      <th rowspan="1">Damage or loss caused</th>
                      <th rowspan="1">Whether worker against showed cause deduction or not, and if so date on which cause was shown</th>
                      <th rowspan="1">Amount of deduction imposed</th>
                      <th rowspan="1">Date on which deduction imposed</th>
                      <th rowspan="1">Number of instalment, if any/th>
                      <th rowspan="1">Date on which total amount realised</th>
                      <th rowspan="1">Remarks</th>
                    </tr>
                  

                    <!-- Column Numbering -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 11; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                  <!-- Table Body -->
                  <tbody>
                    @for ($i = 1; $i <= 10; $i++)
                      <tr>
                        <td>{{ $i }}</td>
                       <td></td><td></td><td></td> <td><td></td></td> <td></td> <td></td><td></td><td></td><td></td><td></td>
                        
                      </tr>
                    @endfor
                  </tbody>

                  <!-- Footer -->
                  <tfoot>
                    <tr>
                      <td colspan="12" style="text-align:right; font-size:11px; padding-top:10px;">										

                        FOR Branch data : Name of the Establishment<br><br>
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

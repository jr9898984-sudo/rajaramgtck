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
                        Form XII <br>
                        [See Rule 18(4)]<br>
                        Register of Advances made to Employed Persons									
                      </th>
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left">Name and Address of the Establishment</th>
                      <th colspan="5" class="text-left">Branch Data: Name & Address of Establishment</th>
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left">Month</th>
                      <th colspan="5" class="text-left">Wage Month</th>
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Emp Code</th>
                      <th rowspan="2">Name of the Person Employed</th>
                      <th rowspan="2">Father's / Husband's Name</th>
                      <th rowspan="2">Amount of Advance Given</th>
                      <th colspan="5">Advance Paid</th>
                      <th rowspan="2">Remarks</th>
                    </tr>

                    <!-- Subheader for Advance Paid -->
                    <tr style="background-color:#f9f9f9;">
                      <th>Date on which advance was given</th>
                      <th>Purpose(s) for which advance was given</th>
                      <th>No. of instalments by which advance has to be recovered</th>
                      <th>Postponement granted</th>
                      <th>Date on which total amount is recovered</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                    @for ($i = 1; $i <= 11; $i++)
                        <th>{{ $i }}</th>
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

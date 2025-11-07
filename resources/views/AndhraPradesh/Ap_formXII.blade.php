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
                      <th colspan="11" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - XII<br>
                        REGISTER OF ADVANCE MADE TO EMPLOYED PERSONS<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [See Rule 18(4) - Andhra Pradesh Shops and Establishments Rules, 1990]
                        </span>
                      </th>
                    </tr>



                    <tr>
                      <th colspan="6" class="text-left">Name and Address of the Establishment</th>
                      <th colspan="5" class="text-left"></th>
                    </tr>

                    <tr>
                      <th colspan="6" class="text-left">Month</th>
                      <th colspan="5" class="text-left"></th>
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th >S.No</th>
                      <th >Emp Code</th>
                      <th >Name of the Person Employed</th>
                      <th >Father's / Husband's Name</th>
                      <th >Amount of Advance Given</th>
                       <th>Date on which advance was given</th>
                      <th>Purpose(s) for which advance was given</th>
                      <th>No. of instalments by which advance has to be recovered</th>
                      <th>Postponement granted</th>
                      <th>Date on which total amount is recovered</th>
                      <th >Remarks</th>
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

                 

                </table>
              </div> <!-- table responsive -->

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div> <!-- col -->
      </div> <!-- row -->
    </div> <!-- container -->
  </div> <!-- content-page -->
</div> <!-- wrapper -->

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
                    <th colspan="13" style="text-align:center; font-size:18px; font-weight:bold;">
                      FORM - II<br>
                       <span style="font-size:14px; font-weight:bold;">
                      REGISTER OF DEDUCTIONS FOR DAMAGE OR LOSS CAUSED TO THE EMPLOYER BY THE NEGLECT OR DEFAULT OF THE EMPLOYED PERSONS<br>
                      </span>
                      <span style="font-size:14px; font-weight:bold;">
                       [See Rule 22 (4)(iii)- Andhra Pradesh Minimum Wages Rules, 1960]
                      </span>
                    </th>
                  </tr>


                  
                  


                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="7" class="text-left">Name and Address of the Establishment:	</th>
                      <th colspan="6" class="text-left"></th>
                    </tr>

                    <tr>
                      <th colspan="7" class="text-left">Month:</th>
                      <th colspan="6" class="text-left"></th>
                    </tr>

                    <!-- Table Header -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Emp ID</th>
                      <th>Name</th>
                      <th>Father's / Husband's Name</th>
                      <th>Sex</th>
                      <th>Department</th>
                      <th>Damage or loss caused with date</th>
                      <th>Whether worker against showed cause deduction or not, and if so date on which cause was shown</th>
                      <th>Amount of deduction imposed</th>
                      <th>Date on which deduction imposed</th>
                      <th>Number of instalments, if any</th>
                      <th>Date on which total amount realised</th>
                      <th>Remarks</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 12; $i++)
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
                        <td></td>
                        <td></td>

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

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
                    <th colspan="12" style="text-align:center; font-size:18px; font-weight:bold;">
                      FORM - I<br>
                      REGISTER OF FINES<br>
                      <span style="font-size:14px; font-weight:bold;">
                        [See Rule 22 (4)(iii) Andhra Pradesh Minimum Wages Rules, 1960]
                      </span>
                    </th>
                  </tr>

                   
                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="6" class="text-left">Name of the Establishment:</th>
                      <th colspan="6" class="text-left"></th>
                     
                    </tr>

                    <tr>
                      <th colspan="6" class="text-left">Month	</th>
                      <th colspan="6" class="text-left"></th>
                     
                    </tr>

                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="1">S.No</th>
                      <th rowspan="1">Emp ID</th>
                      <th rowspan="1">Name of the Employee</th>
                      <th rowspan="1">Father's / Husband' Name</th>
                      <th rowspan="1">Sex</th>
                      <th rowspan="1">Nature and date of the offence for which fine imposed</th>
                      <th rowspan="1">Whether show cause notice was served</th>
                      <th rowspan="1">Whether worker showed cause against fine or not, If so, enter date</th>
                      <th rowspan="1">Rate of wages </th>
                      <th rowspan="1">Date and amount of fine imposed</th>
                      <th rowspan="1">Date on which fine realised</th>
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

                
                </table>
              </div> <!-- table responsive -->

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div> <!-- col -->
      </div> <!-- row -->
    </div> <!-- container -->
  </div> <!-- content-page -->
</div> <!-- wrapper -->

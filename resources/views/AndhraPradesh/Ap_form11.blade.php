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
                     <th colspan="19" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - 11<br>
                        ACCIDENT REGISTER<br>
                        <span style="font-size:14px; font-weight:bold;">
                        [See Regulation (66) Employees State Insurance (General) Regulations, 1950]
                        </span>
                      </th>

                    </tr>

                    <tr>
                      <th colspan="14" class="text-left">
                        Name and Address of the Establishment:
                      </th>
                      <th colspan="5" class="text-left">
                      </th>
                    </tr>

                    <tr>
                      <th colspan="14" class="text-left">
                        Month :
                      </th>
                      <th colspan="5" class="text-left">
                        ESI code :
                      </th>
                    </tr>

                    <!-- Main header row -->
                    <tr>
                      <th rowspan="2">Serial No.</th>
                      <th rowspan="2">Emp Code</th>
                      <th rowspan="2">Name and Address of the Injured Person</th>
                      <th rowspan="2">Date of Notice</th>
                      <th rowspan="2">Time of Notice</th>
                      <th rowspan="2">Sex</th>
                      <th rowspan="2">Age</th>
                      <th rowspan="2">Insurance No.</th>
                      <th rowspan="2">Shift / Department and Occupation of Employee</th>
                      <th colspan="5">INJURY</th>
                      <th rowspan="2">What exactly was the injured person doing at the time of the accident</th>
                      <th rowspan="2">Name, Occupation, Address and Signature or the thumb impression of the person(s) giving notice</th>
                      <th rowspan="2">Signature and designation of the person who makes the entry in Accident Register</th>
                      <th rowspan="2">Name, Address and occupation of two witnesses</th>
                      <th rowspan="2">Remarks (if any)</th>
                    </tr>

                    <!-- Injury subcolumns -->
                    <tr>
                      <th>Cause</th>
                      <th>Nature</th>
                      <th>Date</th>
                      <th>Time</th>
                      <th>Place</th>
                    </tr>

                    <!-- Column numbers -->
                    <tr>
                      @for ($i = 1; $i <= 19; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                  <tbody>
                    @for ($i = 1; $i <= 10; $i++)
                    <tr>
                      <td>{{ $i }}</td>
                      <td>EMP00{{ $i }}</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                      <td>—</td>
                    </tr>
                    @endfor
                  </tbody>
                  

                </table>

               
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

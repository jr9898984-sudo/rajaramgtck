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
                .table-responsive { overflow-x: auto; }
                .text-left { text-align: left; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">

                  <thead>
                    <!-- Main Heading -->
                    <tr>
                      <th colspan="5" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        Register of Festival Holidays, Casual and Sick Leave in respect of 
                        {{ $details[0]->fullname ?? 'Shri...........' }}<br>
                        for the year {{ $details[0]->year ?? date('Y') }}<br>
                        <span style="font-size:12px; font-weight:bold;">
                          [ See Rule 7(2) of the Punjab Industrial Establishments 
                          (National and Festival Holidays and Casual and Sick Leave) Rules, 1966 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Details -->
                   <tr>
                    <th colspan="3" class="text-left" style="font-weight: normal;">
                        <strong>Date of Joining Service:</strong>
                        {{ !empty($details[0]->date_of_joining) ? \Carbon\Carbon::parse($details[0]->date_of_joining)->format('d-m-Y') : 'NIL' }}
                    </th>
                    <th colspan="2" class="text-left" style="font-weight: normal;">
                        <strong>Emp ID:</strong>
                        {{ $details[0]->emp_id ?? 'NIL' }}
                    </th>
                </tr>

                <tr>
                    <th colspan="5" class="text-left" style="font-weight: normal;">
                        <strong>Whether covered by the Employees State Insurance Scheme:</strong>
                        {{ $details[0]->esi_covered ?? 'NIL' }}
                    </th>
                </tr>


                    <!-- Table Headers -->
                    <tr style="background-color:#f1f1f1; text-align:center;">
                      <th>S.No.</th>
                      <th>Number of Festival Holidays/Casual/Sick leave due at the beginning of the year</th>
                      <th>Period of which Festival Holidays/Casual/Sick leave applied for</th>
                      <th>Whether granted or refused</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>

                  <tbody>
                    @if(!empty($details))
                      @foreach($details as $index => $emp)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td>{{ $emp->leave_due ?? 'NIL' }}</td>
                          <td>{{ $emp->leave_period ?? 'NIL' }}</td>
                          <td>{{ $emp->leave_granted ?? 'NIL' }}</td>
                          <td>{{ $emp->remarks ?? 'NIL' }}</td>
                        </tr>
                      @endforeach
                    @else
                      <!-- Default empty row -->
                      <tr>
                        <td>1</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>
                      </tr>
                    @endif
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

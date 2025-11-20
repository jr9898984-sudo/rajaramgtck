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
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>
                    <!-- Main title -->
                    <tr>
                      <th colspan="9" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        REGISTER OF FESTIVAL HOLIDAYS<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 7(2) of Haryana Industrial Establishments 
                          (National and Festival Holidays and Casual and Sick Leave) Rules, 1966 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment -->
               <tr>
                  <th colspan="5" class="text-left">
                      <strong>Name and Address of the Establishment:</strong>
                      
                      @if(isset($details[0]) && !empty($details[0]))
                          {{ isset($details[0]['branch_name']) && !empty($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                          {{ isset($details[0]['branch_address']) && !empty($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                          {{ isset($details[0]['location_code']) && !empty($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                          {{ isset($details[0]['state_name']) && !empty($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                      @else
                          NIL
                      @endif
                  </th>
                  <th colspan="4" class="text-left"></th>
              </tr>


                    <!-- Month -->
                  <tr>
                      <th colspan="5" class="text-left">
                          Month: {{ isset($monthName) && !empty($monthName) ? $monthName : 'NIL' }}
                      </th>
                      <th colspan="4" class="text-left"></th>
                  </tr>

                    <!-- Header row -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Employee ID</th>
                      <th>Name of the Employee</th>
                      <th>Date of Joining</th>
                      <th>Whether Covered by Employee State Insurance Scheme</th>
                      <th>Festival/Casual/Sick leave at beginning of the year</th>
                      <th>Period of leave applied for</th>
                      <th>Whether granted or refused</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>

                  <tbody>
                    @if(!empty($details))
                      @foreach($details as $index => $emp)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td>{{ $emp->employee_id ?? 'NIL' }}</td>
                          <td>{{ $emp->fullname ?? 'NIL' }}</td>
                          <td>{{ !empty($emp->date_of_joining) ? \Carbon\Carbon::parse($emp->date_of_joining)->format('d-m-Y') : 'NIL' }}</td>
                          <td>{{ $emp->esi_covered ?? 'NIL' }}</td>
                          <td>{{ $emp->leave_balance ?? 'NIL' }}</td>
                          <td>{{ $emp->leave_period ?? 'NIL' }}</td>
                          <td>{{ $emp->leave_status ?? 'NIL' }}</td>
                          <td>{{ $emp->remarks ?? 'NIL' }}</td>
                        </tr>
                      @endforeach
                    @else
                      @for ($i = 1; $i <= 1; $i++)
                        <tr>
                          @for ($j = 1; $j <= 9; $j++)
                            <td>NIL</td>
                          @endfor
                        </tr>
                      @endfor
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

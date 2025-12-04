
@if(isset($finalData) && !empty($finalData))
@foreach ($finalData as $company)
    @foreach ($company['branches'] as $branch)
        @foreach ($branch['employees'] as $empId => $emp)

@php
    // Eligible leaves
    $begingoftheeyarLeave = isset($emp['eligible']) ? $emp['eligible'] : [];
    $countSL = isset($begingoftheeyarLeave['SL']) ? $begingoftheeyarLeave['SL'] : 0;
    $countCL = isset($begingoftheeyarLeave['CL']) ? $begingoftheeyarLeave['CL'] : 0;
    $countFH = isset($begingoftheeyarLeave['FH']) ? $begingoftheeyarLeave['FH'] : 0;

    // Used leaves / employee info
    $firstLeave = isset($emp['used']) ? $emp['used'] : [];
    $fullname = isset($firstLeave['fullname']) ? $firstLeave['fullname'] : 'Shri...........';
    $dateOfJoining = isset($firstLeave['date_of_joining']) ? $firstLeave['date_of_joining'] : 'NIL';
    $wages = isset($firstLeave['eages_fixed_including_vda']) ? $firstLeave['eages_fixed_including_vda'] : 'NIL';

    $SLdates = isset($firstLeave['SLdates']) ? $firstLeave['SLdates'] : 'NIL';
    $CLdates = isset($firstLeave['CLdates']) ? $firstLeave['CLdates'] : 'NIL';
    $FHdates = isset($firstLeave['FHdates']) ? $firstLeave['FHdates'] : 'NIL';

    $remark = isset($firstLeave['last_remark']) ? $firstLeave['last_remark'] : 'NIL';
@endphp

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
                    <tr>
                      <th colspan="5" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B<br>
                        Register of Festival Holidays, Casual and Sick Leave in respect of 
                        {{ isset($fullname) ? $fullname : 'Shri...........' }}<br>
                        for the year {{ isset($branch['year']) ? $branch['year'] : date('Y') }}<br>
                        <span style="font-size:12px; font-weight:bold;">
                          [ See Rule 7(2) of the Punjab Industrial Establishments 
                          (National and Festival Holidays and Casual and Sick Leave) Rules, 1966 ]
                        </span>
                      </th>
                    </tr>

                    <tr>
                      <th colspan="3" class="text-left" style="font-weight: normal;">
                        <strong>Date of Joining Service:</strong>
                        {{ isset($dateOfJoining) ? $dateOfJoining : 'NIL' }}
                      </th>
                      <th colspan="2" class="text-left" style="font-weight: normal;">
                        <strong>Emp ID:</strong> {{ isset($empId) ? $empId : 'NIL' }}
                      </th>
                    </tr>

                    <tr>
                      <th colspan="5" class="text-left" style="font-weight: normal;">
                        <strong>Whether covered by the Employees State Insurance Scheme:</strong>
                        {{ isset($wages) ? $wages : 'NIL' }}
                      </th>
                    </tr>

                    <tr style="background-color:#f1f1f1; text-align:center;">
                      <th>S.No.</th>
                      <th>Number of Festival Holidays/Casual/Sick leave due at the beginning of the year</th>
                      <th>Period of which Festival Holidays/Casual/Sick leave applied for</th>
                      <th>Whether granted or refused</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>

                  <tbody>
                      <tr>
                        <td>1</td>
                        <td><strong>FH:</strong> {{ isset($countFH) ? $countFH : 0 }} &nbsp;/&nbsp;  <strong>CL:</strong> {{ isset($countCL) ? $countCL : 0 }} &nbsp;/&nbsp;<strong>SL:</strong> {{ isset($countSL) ? $countSL : 0 }}</td>
                        <td> <strong>FH:</strong> {{ isset($FHdates) ? (is_array($FHdates) ? implode(', ', $FHdates) : $FHdates) : 'NIL' }} &nbsp;/&nbsp; <strong>CL:</strong> {{ isset($CLdates) ? (is_array($CLdates) ? implode(', ', $CLdates) : $CLdates) : 'NIL' }} &nbsp;/&nbsp; <strong>SL:</strong> {{ isset($SLdates) ? (is_array($SLdates) ? implode(', ', $SLdates) : $SLdates) : 'NIL' }}</td>
                        <td> {{ (isset($FHdates) && $FHdates) || (isset($CLdates) && $CLdates) || (isset($SLdates) && $SLdates) ? 'Granted' : 'NIL' }} </td>
                        <td>{{ isset($remark) ? $remark : 'NIL' }}</td>
                      </tr>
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

<div class="page-break"></div>

        @endforeach
    @endforeach
@endforeach

@else 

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
                .table-responsive {
                    overflow-x: auto;
                }
                .text-left { text-align: left; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">

                  <thead>
                    <tr>
                      <th colspan="5" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - B <br>
                        Register of Festival Holidays, Casual and Sick Leave in respect of 
                        Shri........... <br>
                        for the year {{ isset($details['year']) ? $details['year'] : date('Y') }} <br>
                        <span style="font-size:12px; font-weight:bold;">
                          [ See Rule 7(2) of the Punjab Industrial Establishments 
                          (National and Festival Holidays and Casual and Sick Leave) Rules, 1966 ]
                        </span>
                      </th>
                    </tr>

                    <tr>
                      <th colspan="3" class="text-left" style="font-weight: normal;">
                        <strong>Date of Joining Service:</strong>
                          NIL
                      </th>

                      <th colspan="2" class="text-left" style="font-weight: normal;">
                        <strong>Emp ID:</strong>
                          NIL
                      </th>
                    </tr>
                    <tr>
                      <th colspan="5" class="text-left" style="font-weight: normal;">
                        <strong>Whether covered by the Employees State Insurance Scheme:</strong>
                        NIL
                      </th>
                    </tr>

                    <tr style="background-color:#f1f1f1; text-align:center;">
                      <th>S.No.</th>
                      <th>Number of Festival Holidays/Casual/Sick leave due at the beginning of the year</th>
                      <th>Period of which leave applied for</th>
                      <th>Whether granted or refused</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>

                  <tbody>
                      <tr>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>
                      </tr>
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

@endif
<style>
.page-break { page-break-after: always; }
</style>

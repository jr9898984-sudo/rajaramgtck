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

                    <!-- Main Title -->
                    <tr>
                      <th colspan="19" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - 11<br>
                        ACCIDENT REGISTER<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Regulation 66 of Employees' State Insurance (General) Regulations, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment & Month -->
                 <tr>
                    <th colspan="19" class="text-left" style="font-weight: normal;">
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

                </tr>


                  <tr>
                    <th colspan="14" class="text-left" style="font-weight: normal;">
                        <strong>Month:</strong>
                        {{ isset($month) && !empty($month) ? $month : 'NIL' }}
                    </th>
                    <th colspan="5" class="text-left" style="font-weight: normal;">
                        <strong>ESI code:</strong>
                        {{ isset($details[0]['esi_code']) && !empty($details[0]['esi_code']) ? $details[0]['esi_code'] : 'NIL' }}
                    </th>
                </tr>

                    <!-- Main Header -->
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

                    <!-- Injury Subcolumns -->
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
                    @if(!empty($details))
                      @foreach($details as $index => $accident)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td>{{ $accident->emp_code ?? 'NIL' }}</td>
                          <td>{{ $accident->injured_person_name ?? 'NIL' }}</td>
                          <td>{{ !empty($accident->date_of_notice) ? \Carbon\Carbon::parse($accident->date_of_notice)->format('d-m-Y') : 'NIL' }}</td>
                          <td>{{ $accident->time_of_notice ?? 'NIL' }}</td>
                          <td>{{ $accident->sex ?? 'NIL' }}</td>
                          <td>{{ $accident->age ?? 'NIL' }}</td>
                          <td>{{ $accident->insurance_no ?? 'NIL' }}</td>
                          <td>{{ $accident->shift_department ?? 'NIL' }}</td>
                          <td>{{ $accident->injury_cause ?? 'NIL' }}</td>
                          <td>{{ $accident->injury_nature ?? 'NIL' }}</td>
                          <td>{{ !empty($accident->injury_date) ? \Carbon\Carbon::parse($accident->injury_date)->format('d-m-Y') : 'NIL' }}</td>
                          <td>{{ $accident->injury_time ?? 'NIL' }}</td>
                          <td>{{ $accident->injury_place ?? 'NIL' }}</td>
                          <td>{{ $accident->activity_at_accident ?? 'NIL' }}</td>
                          <td>{{ $accident->notifier_info ?? 'NIL' }}</td>
                          <td>{{ $accident->entry_by ?? 'NIL' }}</td>
                          <td>{{ $accident->witnesses ?? 'NIL' }}</td>
                          <td>{{ $accident->remarks ?? 'NIL' }}</td>
                        </tr>
                      @endforeach
                    @else
                      @for ($i = 1; $i <= 1; $i++)
                        <tr>
                          <td>{{ $i }}</td>
                          @for ($j = 1; $j <= 18; $j++)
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

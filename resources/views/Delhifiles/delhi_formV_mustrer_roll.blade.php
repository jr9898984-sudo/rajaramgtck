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

                    <!-- TITLE -->
                    <tr>
                      <th colspan="40" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - V<br>
                        MUSTER ROLL<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 26(5) of Delhi Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="40" class="text-left" style="font-weight: normal;">
                        <strong>Name and Address of the Establishment:</strong>
                         @if(isset($details[0]))
                            {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                            {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                            {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                            {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                        @else
                            NIL
                        @endif
                      </th>
                    </tr>

                    <tr>
                      <th colspan="40" class="text-left" style="font-weight: normal;">
                        <strong>Month:</strong>
                        {{ isset($month) ? $month : 'NIL' }}
                      </th>
                    </tr>

                    <!-- Table Header -->
                    <tr>
                      <th>S.No</th>
                      <th>Emp Code</th>
                      <th>Name</th>
                      <th>Father's / Husband's Name</th>
                      <th>Sex</th>
                      <th>Location</th>
                      <th>Nature of Work / Designation</th>

                      @for ($i = 1; $i <= 31; $i++)
                        <th>{{ $i }}</th>
                      @endfor

                      <th colspan="2">Remarks - Resigned</th>
                    </tr>

                  </thead>

                  <tbody>

                    @php
                      $hasEmployee = !empty($details) &&
                        collect($details)->contains(function($item){
                          return isset($item['emp_id']) && $item['emp_id'] != '';
                        });
                    @endphp

                    @if($hasEmployee)

                      @foreach($details as $index => $emp)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $emp['employee_code'] ?? 'NIL' }}</td>
                        <td>{{ $emp['employee_name'] ?? 'NIL' }}</td>
                        <td>{{ $emp['father_name'] ?? 'NIL' }}</td>
                        <td>{{ $emp['gender'] ?? 'NIL' }}</td>
                        <td>{{ $emp['location'] ?? 'NIL' }}</td>
                        <td>{{ $emp['designation'] ?? 'NIL' }}</td>

                        {{-- Attendance Day-wise --}}
                        @for ($d = 1; $d <= 31; $d++)
                          <td>{{ $emp['day_'.$d] ?? 'NIL' }}</td>
                        @endfor

                        <td colspan="2">{{ $emp['remarks'] ?? 'NIL' }}</td>
                      </tr>
                      @endforeach

                    @else
                      <!-- NO EMPLOYEES - SHOW ONE EMPTY ROW -->
                      <tr>
                        <td>1</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>


                        @for ($i = 1; $i <= 31; $i++)
                          <td>NIL</td>
                        @endfor
                        <td colspan="2">NIL</td>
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

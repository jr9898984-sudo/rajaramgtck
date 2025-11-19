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
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">

                  <thead>
                    <tr>
                      <th colspan="18" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - IV<br>
                        OVERTIME REGISTER FOR WORKERS<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 25(3) of Punjab Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="18" class="text-left">
                      <strong>Name and Address of the Establishment:</strong>

                        @if(!empty($details) && isset($details[0]))
                            {{ $details[0]['branch_name'] ?? 'NIL' }},
                            {{ $details[0]['branch_address'] ?? 'NIL' }} -
                            {{ $details[0]['location_code'] ?? 'NIL' }},
                            {{ $details[0]['state'] ?? 'NIL' }}
                        @else
                            NIL
                        @endif         
                     </th>
                    </tr>
                    <tr>
                      <th colspan="18" class="text-left">
                        Month: {{ $details[0]['month'] ?? 'Nil' }}
                      </th>
                    </tr>

                    <!-- Table Header -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Emp ID</th>
                      <th>Name of the employee</th>
                      <th>Father's / Husband Name</th>
                      <th>Sex</th>
                      <th>Designation</th>
                      <th>Department</th>
                      <th>Dates on which overtime worked</th>
                      <th>Extent of overtime on each occasion</th>
                      <th>Total overtime worked or production (piece workers)</th>
                      <th>Normal hours</th>
                      <th>Normal rate</th>
                      <th>Overtime rate</th>
                      <th>Normal earnings</th>
                      <th>Overtime earnings</th>
                      <th>Total earnings</th>
                      <th colspan="2">Dates on which overtime payments made</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 15; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                      <th colspan="2">16</th>
                    </tr>
                  </thead>

                  <tbody>
                    @php
                        // Check if at least ONE employee id exists
                        $hasEmployee = isset($details) && collect($details)->contains(function ($item) {
                            return !empty($item['emp_id']);
                        });
                    @endphp

                    @if($hasEmployee)
                        {{-- Show actual data --}}
                        @foreach($details as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item['emp_id'] ?? 'Nil' }}</td>
                                <td>{{ $item['name'] ?? 'Nil' }}</td>
                                <td>{{ $item['father_husband_name'] ?? 'Nil' }}</td>
                                <td>{{ $item['sex'] ?? 'Nil' }}</td>
                                <td>{{ $item['designation'] ?? 'Nil' }}</td>
                                <td>{{ $item['department'] ?? 'Nil' }}</td>
                                <td>{{ $item['overtime_dates'] ?? 'Nil' }}</td>
                                <td>{{ $item['overtime_extent'] ?? 'Nil' }}</td>
                                <td>{{ $item['total_overtime'] ?? 'Nil' }}</td>
                                <td>{{ $item['normal_hours'] ?? 'Nil' }}</td>
                                <td>{{ $item['normal_rate'] ?? 'Nil' }}</td>
                                <td>{{ $item['overtime_rate'] ?? 'Nil' }}</td>
                                <td>{{ $item['normal_earnings'] ?? 'Nil' }}</td>
                                <td>{{ $item['overtime_earnings'] ?? 'Nil' }}</td>
                                <td>{{ $item['total_earnings'] ?? 'Nil' }}</td>
                                <td colspan="2">{{ $item['payment_dates'] ?? 'Nil' }}</td>
                            </tr>
                        @endforeach
                    @else
                        {{-- Show one NIL row only --}}
                        <tr>
                            <td>1</td>

                            {{-- 17 NIL columns --}}
                            @for($j = 1; $j <= 16; $j++)
                                <td>Nil</td>
                            @endfor

                            {{-- Last column with colspan="2" --}}
                            <td colspan="2">Nil</td>
                        </tr>
                    @endif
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

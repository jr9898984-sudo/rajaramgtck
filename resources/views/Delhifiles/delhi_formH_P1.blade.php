<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">

              <style>
                body { font-family: DejaVu Sans, sans-serif; }

                table {
                  width: 100%;
                  border: 1px solid black;
                  border-collapse: collapse;
                  table-layout: fixed;
                }

                th, td {
                  border: 1px solid black;
                  padding: 4px;
                  text-align: center;
                  font-size: 10px;
                  word-break: break-word;
                  vertical-align: middle;
                }

                .text-left { text-align: left !important; }
                .text-center { text-align: center !important; }

                tr { page-break-inside: avoid; }
                thead { display: table-header-group; }
                tfoot { display: table-footer-group; }
              </style>

              <div class="table-responsive">
                <table>

                  <thead>

                    <!-- FORM TITLE -->
                    <tr>
                      <th colspan="36" class="text-center" style="font-size:16px; font-weight:bold;">
                        FORM - H<br>
                        REGISTER OF EMPLOYMENT AND REMUNERATION OF EMPLOYEES<br>
                        PART - I<br>
                        <span style="font-size:13px;">
                          [ See Rule 14 of Delhi Shops and Establishments Rules, 1954 ]
                        </span>
                      </th>
                    </tr>

                    <!-- ESTABLISHMENT INFO -->
                    <tr>
                      <th colspan="18" class="text-left" style="font-weight: normal;">
                        <strong>Name and Address of the Establishment: </strong>
                        @if(isset($details[0]))
                          {{ $details[0]['branch_name'] ?? 'NIL' }},
                          {{ $details[0]['branch_address'] ?? 'NIL' }} -
                          {{ $details[0]['location_code'] ?? 'NIL' }},
                          {{ $details[0]['state_name'] ?? 'NIL' }}
                        @else
                          NIL
                        @endif
                      </th>

                      <th colspan="18" class="text-left" style="font-weight: normal;">
                        <strong>Registration No: </strong>
                        {{ $details[0]['reg_no'] ?? 'NIL' }}
                      </th>
                    </tr>

                    <!-- WORKING HOURS -->
                    <tr>
                      <th colspan="18" class="text-left" style="font-weight: normal;">
                        <strong>Working Hours From: </strong>
                        {{ $details[0]['working_from_time'] ?? 'NIL' }}
                        <strong> TO: </strong>
                        {{ $details[0]['working_to_time'] ?? 'NIL' }}
                      </th>

                      <th colspan="18" class="text-left" style="font-weight: normal;">
                        <strong>Interval From: </strong>
                        {{ $details[0]['interval_from_time'] ?? 'NIL' }}
                        <strong> TO: </strong>
                        {{ $details[0]['interval_to_time'] ?? 'NIL' }}
                      </th>
                    </tr>

                    <!-- MONTH -->
                    <tr>
                      <th colspan="36" class="text-left" style="font-weight: normal;">
                        <strong>Month: </strong>
                        {{ isset($month) ? $month : 'NIL' }}
                      </th>
                    </tr>

                    <!-- HEADER (36 COLUMNS TOTAL) -->
                    <tr>
                      <th>S.No</th>
                      <th>Emp Code</th>
                      <th>Name</th>
                      <th>Nature of Work</th>

                      @for ($i = 1; $i <= 31; $i++)
                        <th>{{ $i }}</th>
                      @endfor

                      <th>Remarks</th>
                    </tr>

                  </thead>

                  <tbody>

                    @php
                      $hasEmployee = !empty($details) &&
                        collect($details)->contains(fn($item) =>
                          isset($item['emp_id']) && $item['emp_id'] != ''
                        );
                    @endphp

                    @if($hasEmployee)

                      @foreach($details as $index => $emp)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $emp['emp_code'] ?? 'NIL' }}</td>
                          <td>{{ $emp['employee_name'] ?? 'NIL' }}</td>
                          <td>{{ $emp['nature_of_work'] ?? 'NIL' }}</td>

                          @for ($d = 1; $d <= 31; $d++)
                            <td>{{ $emp["day_$d"] ?? 'NIL' }}</td>
                          @endfor

                          <td>{{ $emp['remarks'] ?? 'NIL' }}</td>
                        </tr>
                      @endforeach

                    @else
                      <tr>
                        <td>1</td>
                        <td>NIL</td>
                        <td>NIL</td>
                        <td>NIL</td>

                        @for ($i = 1; $i <= 31; $i++)
                          <td>NIL</td>
                        @endfor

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

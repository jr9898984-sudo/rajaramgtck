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
                .table-responsive { overflow-x: auto; }
                .text-left { text-align: left; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">

                  <thead>
                    <!-- Main Heading -->
                    <tr>
                      <th colspan="10" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - X<br>
                        REGISTER OF WAGES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 26(1) of Punjab Minimum Wages Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Details -->
                    <tr>
                    <th colspan="10" class="text-left" style="font-weight: normal;">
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
                  <th colspan="10" class="text-left" style="font-weight: normal;">
                      <strong>Month:</strong> {{ isset($month) && !empty($month) ? $month : 'NIL' }}
                  </th>
              </tr>


                    <!-- Column Headers -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No.</th>
                      <th>Emp ID</th>
                      <th>Name of employee</th>
                      <th>Wage period</th>
                      <th>Minimum rates of wages payable</th>
                      <th>Dates on which overtime worked</th>
                      <th>Gross wages payable</th>
                      <th>Deductions, if any</th>
                      <th>Actual wages paid</th>
                      <th>Signature / Thumb impression of the employee</th>
                    </tr>

                    <!-- Column Numbers -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 9; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                  <tbody>
                    @if(!empty($details))
                      @foreach($details as $index => $item)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td>{{ $item->emp_id ?? 'NIL' }}</td>
                          <td>{{ $item->fullname ?? 'NIL' }}</td>
                          <td>{{ $item->wage_period ?? 'NIL' }}</td>
                          <td>{{ $item->min_wage ?? 'NIL' }}</td>
                          <td>
                            @if(!empty($item->overtime_dates) && is_array($item->overtime_dates))
                              @foreach($item->overtime_dates as $date)
                                <div>{{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</div>
                              @endforeach
                            @else
                              NIL
                            @endif
                          </td>
                          <td>{{ $item->gross_wages ?? 'NIL' }}</td>
                          <td>{{ $item->deductions ?? 'NIL' }}</td>
                          <td>{{ $item->actual_wages ?? 'NIL' }}</td>
                          <td>{{ $item->employee_signature ?? 'NIL' }}</td>
                        </tr>
                      @endforeach
                    @else
                      @for ($i = 1; $i <= 1; $i++)
                        <tr>
                          @for ($j = 1; $j <= 10; $j++)
                            <td>NIL</td>
                          @endfor
                        </tr>
                      @endfor
                    @endif
                  </tbody>

                </table>
              </div> <!-- /.table-responsive -->

            </div> <!-- /.card-body -->
          </div> <!-- /.card -->
        </div> <!-- /.col -->
      </div> <!-- /.row -->
    </div> <!-- /.container-fluid -->
  </div> <!-- /.content-page -->
</div> <!-- /.wrapper -->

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
                      <th colspan="16" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - E<br>
                        <span style="font-size:14px; font-weight:bold;">REGISTER OF DEDUCTIONS</span><br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 5 of Haryana Shops and Commercial Establishments Rules, 1958 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment & Month -->
                    <tr>
                      <th colspan="12" class="text-left">

                       <strong> Name and Address of the Establishment: </strong>

                        @if(!empty($details) && isset($details[0]))
                            {{ $details[0]['branch_name'] ?? 'NIL' }},
                            {{ $details[0]['branch_address'] ?? 'NIL' }} -
                            {{ $details[0]['location_code'] ?? 'NIL' }},
                            {{ $details[0]['state'] ?? 'NIL' }}
                        @else
                            NIL
                        @endif

                        
                      </th>
                      <th colspan="4" class="text-left">Month: {{ $month ?? 'NIL' }}</th>
                    </tr>

                    <!-- Acts & Omissions -->
                    <tr>
                      <th colspan="16" class="text-left">Acts and Omissions approved by the authorities:</th>
                    </tr>

                    <!-- Header Row -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No.</th>
                      <th>Emp. ID</th>
                      <th>Name of the employee</th>
                      <th>Parentage</th>
                      <th>Wage period</th>
                      <th>Wages payable</th>
                      <th>Amount deducted</th>
                      <th>Fault for which deduction made</th>
                      <th>Date of deduction</th>
                      <th>Whether employee showed cause against deduction</th>
                      <th>Amount of deduction & purpose utilized</th>
                      <th>Date of utilization</th>
                      <th>Balance with employer</th>
                      <th>Signature of employee</th>
                      <th>Signature of employer</th>
                      <th>Remarks</th>
                    </tr>

                    <!-- Column Numbers -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for ($i = 2; $i <= 15; $i++)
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
                          <td>{{ $item->father_name ?? 'NIL' }} / {{ $item->spouse_name ?? 'NIL' }}</td>
                          <td>{{ $item->wage_period ?? 'NIL' }}</td>
                          <td>{{ $item->wages_payable ?? 'NIL' }}</td>
                          <td>{{ $item->amount_deducted ?? 'NIL' }}</td>
                          <td>{{ $item->fault ?? 'NIL' }}</td>
                          <td>
                            @if(!empty($item->deduction_date))
                              {{ \Carbon\Carbon::parse($item->deduction_date)->format('d-m-Y') }}
                            @else
                              NIL
                            @endif
                          </td>
                          <td>{{ $item->showed_cause ?? 'NIL' }}</td>
                          <td>{{ $item->deduction_utilized ?? 'NIL' }}</td>
                          <td>
                            @if(!empty($item->utilization_date))
                              {{ \Carbon\Carbon::parse($item->utilization_date)->format('d-m-Y') }}
                            @else
                              NIL
                            @endif
                          </td>
                          <td>{{ $item->balance_with_employer ?? 'NIL' }}</td>
                          <td>{{ $item->employee_signature ?? 'NIL' }}</td>
                          <td>{{ $item->employer_signature ?? 'NIL' }}</td>
                          <td>{{ $item->remarks ?? 'NIL' }}</td>
                        </tr>
                      @endforeach
                    @else
                      @for ($i = 1; $i <= 1; $i++)
                        <tr>
                          @for ($j = 1; $j <= 16; $j++)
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

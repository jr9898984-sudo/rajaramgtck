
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
                <table style="width:100%; border-collapse:collapse;">

                  <thead>
                    <!-- Title -->
                    <tr>
                      <th colspan="16" style="font-size:18px; font-weight:bold;">
                      @if($formName = data_get($stwa, 'form_name'))
                            {!! $formName !!}
                        @else
                            NIL
                        @endif

                      </th>
                    </tr>

                    <!-- Establishment -->
                    <tr>
                      <td colspan="12" class="text-left">
                        <strong>Name and Address of the Establishment:</strong>
                       @if(isset($details[0]) && !empty($details[0]))
                              {{ isset($details[0]['branch_name']) && !empty($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                              {{ isset($details[0]['branch_address']) && !empty($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                              {{ isset($details[0]['location_code']) && !empty($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                              {{ isset($details[0]['state_name']) && !empty($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                          @else
                              NIL
                          @endif
                      </td>

                      <td colspan="4" class="text-left">
                        <strong>Month:</strong>
                              {{ isset($displayMonthYear) && !empty($displayMonthYear) ? $displayMonthYear : 'NIL' }}
                      </td>
                    </tr>

                    <tr>
                      <td colspan="16" class="text-left">
                        <strong>Acts and Omissions approved by the authorities:</strong> NIL
                      </td>
                    </tr>

                    <!-- Headers -->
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

                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      @for($i = 2; $i <= 15; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                  <tbody>
                    @php
                        $hasEmployeeId = isset($deduction) && collect($deduction)->contains(fn($item) => isset($item['employee_id']) && trim($item['employee_id']) !== '');
                    @endphp

                    @if($hasEmployeeId)

                    @foreach($deduction as $item)
                    @if(isset($item['employee_id']) && trim($item['employee_id']) !== '')
                    <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ isset($item['employee_id']) && trim($item['employee_id']) !== '' ? $item['employee_id'] : 'NIL' }}</td>
                    <td>{{ isset($item['fullname']) && trim($item['fullname']) !== '' ? $item['fullname'] : 'NIL' }}</td>
                    <td>{{ isset($item['father_name']) && trim($item['father_name']) !== '' ? $item['father_name'] : (isset($item['spouse_name']) && trim($item['spouse_name']) !== '' ? $item['spouse_name'] : 'NIL') }}</td>
                    <td>{{ isset($item['wage_start_date'],$item['wage_end_date']) && $item['wage_start_date'] !== '' && $item['wage_end_date'] !== '' ? \Carbon\Carbon::parse($item['wage_start_date'])->format('d M Y').' to '.\Carbon\Carbon::parse($item['wage_end_date'])->format('d M Y') : 'NIL' }}</td>
                    <td>{{ isset($item['wages_payable']) && $item['wages_payable'] !== '' ? $item['wages_payable'] : 'NIL' }}</td>
                    <td>{{ isset($item['amount_deducted']) && $item['amount_deducted'] !== '' ? $item['amount_deducted'] : 'NIL' }}</td>
                    <td>{{ isset($item['fault_for_which_deduction_made']) && trim($item['fault_for_which_deduction_made']) !== '' ? $item['fault_for_which_deduction_made'] : 'NIL' }}</td>
                    <td>{{ isset($item['date_of_deduction']) && $item['date_of_deduction'] !== '' && $item['date_of_deduction'] !== '0000-00-00' ? \Carbon\Carbon::parse($item['date_of_deduction'])->format('d M Y') : 'NIL' }}</td>
                    <td>{{ isset($item['emp_cause']) && trim($item['emp_cause']) !== '' ? $item['emp_cause'] : 'NIL' }}</td>
                    <td>{{ isset($item['amount_deduction_utilized_purpose']) && trim($item['amount_deduction_utilized_purpose']) !== '' ? $item['amount_deduction_utilized_purpose'] : 'NIL' }}</td>
                    <td>{{ isset($item['date_of_utilization']) && $item['date_of_utilization'] !== '' && $item['date_of_utilization'] !== '0000-00-00' ? \Carbon\Carbon::parse($item['date_of_utilization'])->format('d M Y') : 'NIL' }}</td>
                    <td>{{ isset($item['balance_employer']) && $item['balance_employer'] !== '' ? $item['balance_employer'] : 'NIL' }}</td>
                    <td> </td>
                    <td> </td>
                    <td>{{ isset($item['remarks']) && trim($item['remarks']) !== '' ? $item['remarks'] : 'NIL' }}</td>
                    </tr>
                    @endif
                    @endforeach

                    @else
                    <tr>
                    @for($i = 1; $i <= 16; $i++)
                    <td>NIL</td>
                    @endfor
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

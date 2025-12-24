<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse; text-align:center; font-size:11px;">
                  <thead>
                    <!-- Main Title -->
                    <tr>
                      <th colspan="18" style="font-size:18px; font-weight:bold; padding:5px;">
                         @if($formName = data_get($stwa, 'form_name'))
                                {!! $formName !!}
                            @else
                                NIL
                            @endif


                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <<tr>
                      <th colspan="9" class="text-left" style="padding:5px; font-weight: normal;">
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

                    <th colspan="9" class="text-left" style="padding:5px; font-weight: normal;">
                        <strong>No. of Working Days in Year:</strong> {{ isset($bonus) ? 251 : 'NIL' }}
                    </th>

                  </tr>


                    <!-- Table Header Row 1 -->
                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">S.No</th>
                      <th rowspan="2">Emp ID</th>
                      <th rowspan="2">Name of the Employee</th>
                      <th rowspan="2">Father's / Husband's Name</th>
                      <th rowspan="2">Whether completed 15 years of age at beginning of accounting year</th>
                      <th rowspan="2">Designation</th>
                      <th rowspan="2">No. of days worked in the year</th>
                      <th rowspan="2">Total Salary or Wages in respect of the accounting year</th>
                      <th rowspan="2">Amt. of bonus payable under section 10 or 11 (Ex-gratia)</th>
                      <th colspan="4">Deductions</th>
                      <th rowspan="2">Total Sum Deducted (Col.10-13)</th>
                      <th rowspan="2">Net Amount Payable (Col.8 minus Col.14)</th>
                      <th rowspan="2">Amount Actually Paid</th>
                      <th rowspan="2">Date on Which Paid</th>
                      <th rowspan="2">Signature / Thumb Impression of Employee</th>
                    </tr>

                    <!-- Deductions Subheader -->
                    <tr style="background-color:#f9f9f9;">
                      <th>Puja Bonus / Other Customary Bonus Paid</th>
                      <th>Interim Bonus / Paid in Advance</th>
                      <th>Income Tax Deducted</th>
                      <th>Deduction on Account of Misconduct</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      @for ($i = 1; $i <= 18; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>

                   <tbody>
                      @php
                          // 🔹 Check if at least one employee exists in $bonus
                          $hasEmployeeId = isset($bonus) && collect($bonus)->contains(function($item) {
                              return isset($item['employee_id']) && trim($item['employee_id']) !== '';
                          });
                      @endphp

                      @if($hasEmployeeId)

                          @foreach($bonus as $item)
                              @if(isset($item['employee_id']) && trim($item['employee_id']) !== '')
                                  <tr>
                                      <td>{{ $loop->iteration }}</td>

                                      <td>{{ isset($item['employee_id']) ? $item['employee_id'] : 'NIL' }}</td>
                                      <td>{{ isset($item['fullname']) ? $item['fullname'] : 'NIL' }}</td>
                                      <td>
                                          {{ isset($item['father_name']) ? $item['father_name'] : 'NIL' }}
                                          /
                                          {{ isset($item['spouse_name']) ? $item['spouse_name'] : 'NIL' }}
                                      </td>
                                      <td>{{ (isset($item['age']) && $item['age'] >= 15) ? 'Yes' : 'No' }}</td>
                                      <td>{{ isset($item['designation_name']) ? $item['designation_name'] : 'NIL' }}</td>
                                      <td>{{ isset($item['total_payable_days']) ? $item['total_payable_days'] : 'NIL' }}</td>
                                      <td>{{ isset($item['total_earned_wages']) ? number_format($item['total_earned_wages'], 2) : 'NIL' }}</td>
                                      <td>{{ isset($item['bonus_exgratia_amount']) ? $item['bonus_exgratia_amount'] : 'NIL' }}</td>
                                      <td>{{ isset($item['other_bonus_paid']) ? $item['other_bonus_paid'] : 'NIL' }}</td>
                                      <td>{{ isset($item['bonus_advance_amount']) ? $item['bonus_advance_amount'] : 'NIL' }}</td>
                                      <td>{{ isset($item['income_tax_deducted']) ? $item['income_tax_deducted'] : 'NIL' }}</td>
                                      <td>{{ isset($item['amount_deducted']) ? $item['amount_deducted'] : 'NIL' }}</td>

                                      <td>{{ isset($item['total_sum_deducted_paid']) ? $item['total_sum_deducted_paid'] : 'NIL' }}</td>
                                      <td>{{ isset($item['netpayble']) ? $item['netpayble'] : 'NIL' }}</td>
                                       <td>{{ isset($item['netpayble']) ? $item['netpayble'] : 'NIL' }}</td>

                                      <td>
                                          {{ isset($item['bonus_paid_date']) ? $item['bonus_paid_date'] : 'NIL' }}
                                      </td>
                                      <td> </td>

                                  </tr>
                              @endif
                          @endforeach

                      @else
                          {{-- 🔥 STRICT RULE: No employee_id → ONE NIL ROW ONLY --}}
                          <tr>
                              @for($i = 1; $i <= 18; $i++)
                                  <td>NIL</td>
                              @endfor
                          </tr>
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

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
                        FORM - C<br>
                        BONUS REGISTER<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 4(c) of Payment of Bonus Rules, 1975 ]
                        </span>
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
                        <strong>No. of Working Days in Year:</strong> {{ isset($workingDays) && !empty($workingDays) ? $workingDays : 'NIL' }}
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
                      // Check if there is at least one record with emp_id
                      $hasEmployee = collect($details)->contains(fn($item) => !empty($item->emp_id));
                  @endphp

                  @if(!empty($details) && $hasEmployee)
                      @foreach($details as $item)
                          <tr>
                              <td>{{ $loop->iteration }}</td>
                              <td>{{ $item->emp_id ?? 'NIL' }}</td>
                              <td>{{ $item->fullname ?? 'NIL' }}</td>
                              <td>{{ $item->father_name ?? 'NIL' }} / {{ $item->spouse_name ?? 'NIL' }}</td>
                              <td>{{ isset($item->age) && $item->age >= 15 ? 'Yes' : 'No' }}</td>
                              <td>{{ $item->designation ?? 'NIL' }}</td>
                              <td>{{ $item->days_worked ?? 'NIL' }}</td>
                              <td>{{ $item->total_salary ?? 'NIL' }}</td>
                              <td>{{ $item->bonus_payable ?? 'NIL' }}</td>
                              <td>{{ $item->puja_bonus ?? 'NIL' }}</td>
                              <td>{{ $item->interim_bonus ?? 'NIL' }}</td>
                              <td>{{ $item->income_tax ?? 'NIL' }}</td>
                              <td>{{ $item->misconduct_deduction ?? 'NIL' }}</td>
                              <td>{{ $item->total_deductions ?? 'NIL' }}</td>
                              <td>{{ $item->net_payable ?? 'NIL' }}</td>
                              <td>{{ $item->amount_paid ?? 'NIL' }}</td>
                              <td>{{ isset($item->date_paid) ? \Carbon\Carbon::parse($item->date_paid)->format('d-m-Y') : 'NIL' }}</td>
                              <td>{{ $item->employee_signature ?? 'NIL' }}</td>
                          </tr>
                      @endforeach
                  @else
                      {{-- Render one empty NIL row --}}
                      <tr>
                          @for($j = 1; $j <= 18; $j++)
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

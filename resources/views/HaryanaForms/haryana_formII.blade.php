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
                      <th colspan="12" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - II<br>
                        <span style="font-size:14px; font-weight:bold;">
                          REGISTER OF DEDUCTIONS FOR DAMAGE OR LOSS CAUSED TO THE EMPLOYER BY THE NEGLECT OR DEFAULT OF THE EMPLOYED PERSONS<br>
                          [ See Rule 21(4)(VIII) of Punjab Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                  <tr>
                    <th colspan="12" class="text-left" style="font-weight: normal;">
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
                    <th colspan="12" class="text-left" style="font-weight: normal;">
                  <strong>Month:</strong> {{ (isset($displayMonthYear) && $displayMonthYear ) ? "$displayMonthYear" : 'NIL' }}
                    </th>
                </tr>


                    <!-- Table Header -->
                    <tr style="background-color:#f1f1f1;">
                      <th>S.No</th>
                      <th>Emp ID</th>
                      <th>Name of the employee</th>
                      <th>Father's / Husband's Name</th>
                      <th>Sex</th>
                      <th>Department</th>
                      <th>Damage or loss caused with date</th>
                      <th>Whether worker showed cause against deductions, if so, enter date & particulars of persons in whose presence the cause was shown</th>
                      <th>Date and amount of deductions imposed</th>
                      <th>Number of instalment, if any</th>
                      <th>Date on which total amount realised</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>

                <tbody>
                      @php
                          $damageEmployees = collect($details ?? [])->filter(fn($item) => isset($item->DAMAGES_LOSS) && (float)$item->DAMAGES_LOSS > 0);
                      @endphp

                      @if($damageEmployees->count())
                          @foreach($damageEmployees as $index => $item)
                              <tr>
                                  <td>{{ $index + 1 }}</td>
                                  <td>{{ isset($item->employee_ids) ? $item->employee_ids : 'NIL' }}</td>
                                  <td>{{ isset($item->fullname) ? $item->fullname : 'NIL' }}</td>
                                  <td>{{ isset($item->father_name) ? $item->father_name : 'NIL' }}</td>

                                  <td>{{ isset($item->gender) ? ucfirst($item->gender) : 'NIL' }}</td>
                                  <td>{{ isset($item->department_name) ? $item->department_name : 'NIL' }}</td>
                                  <td>{{ isset($item->DAMAGE_OFFENCE_DESCRIPTION) ? $item->DAMAGE_OFFENCE_DESCRIPTION : 'NIL' }} / {{ isset($item->DAMAGE_OFFENCE_DATE) ? \Carbon\Carbon::parse($item->DAMAGE_OFFENCE_DATE)->format('d F Y') : 'NIL' }}</td>
                                  <td>{{ isset($item->DAMAGE_OFFENCE_DESCRIPTION) ? $item->DAMAGE_OFFENCE_DESCRIPTION : 'NIL' }}</td>
                                  <td> {{ isset($item->DAMAGE_IMPOSED_DATE) ? \Carbon\Carbon::parse($item->DAMAGE_IMPOSED_DATE)->format('d F Y') : 'NIL' }}/ {{ isset($item->DAMAGES_LOSS) ? number_format($item->DAMAGES_LOSS, 2) : '0.00' }}</td>
                                  <td>{{ isset($item->INSTALLMENTS) ? (collect(explode(' ', $item->INSTALLMENTS))->first(fn($part) => str_starts_with($part, 'DM:')) ?? 'NIL') : 'NIL' }}</td>
                                  <td>{{ isset($item->INSTALLMENTS) && ((int) str_replace('DM:', '', collect(explode(' ', $item->INSTALLMENTS))->first(fn($part) => str_starts_with($part, 'DM:')) ?? 0)) === 0 ? (isset($item->DAMAGE_REALISED_DATE) ? \Carbon\Carbon::parse($item->DAMAGE_REALISED_DATE)->format('d F Y') : 'NIL') : 'NIL' }}</td>
                                  <td>{{ isset($item->REMARKS) ? $item->REMARKS : 'Nil' }}</td>
                              </tr>
                          @endforeach
                          @else
                              <tr>
                                  @for ($i = 1; $i <= 12; $i++)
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
    </div> <!-- /.container -->
  </div> <!-- /.content-page -->
</div> <!-- /.wrapper -->

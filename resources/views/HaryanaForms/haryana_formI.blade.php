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
                        FORM - I<br>
                        REGISTER OF FINES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 21(4)(viii) of Punjab Minimum Wage Rules, 1950 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                   <tr>
                      <th colspan="12" class="text-left" style="font-weight: normal;">
                          <strong>Name of the Establishment:</strong>
                          @if(isset($details[0]) && !empty($details[0]))
                              {{ isset($details[0]['branch_name']) && !empty($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }}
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
                      <th>Name of the Employee</th>
                      <th>Father's / Husband' Name</th>
                      <th>Sex</th>
                      <th>Department</th>
                      <th>Nature and date of the offence for which fine imposed</th>
                      <th>Whether worker showed cause against fine or not, If so, enter date</th>
                      <th>Rate of wages</th>
                      <th>Date and amount of fine imposed</th>
                      <th>Date on which fine realised</th>
                      <th>Remarks</th>
                    </tr>

                    <!-- Column Numbering -->
                    <tr>
                      <th>1</th>
                      <th>1A</th>
                      <th>2</th>
                      <th>3</th>
                      <th>4</th>
                      <th>5</th>
                      <th>6</th>
                      <th>7</th>
                      <th>8</th>
                      <th>9</th>
                      <th>10</th>
                      <th>11</th>
                    </tr>

                  </thead>

                  <tbody>
                    @php
                     $fineEmployees = collect($details ?? [])->filter(fn($item) => isset($item->FINES) && (float)$item->FINES > 0); @endphp
                    @endphp

                    @if($fineEmployees->count())
                        @foreach($fineEmployees as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                 <td>{{ isset($item->employee_ids) ? $item->employee_ids : 'NIL' }}</td>
                                  <td>{{ isset($item->fullname) ? $item->fullname : 'NIL' }}</td>
                                  <td>{{ isset($item->father_name) ? $item->father_name : 'NIL' }}</td>
                                <td>{{ isset($item->gender) ? ucfirst($item->gender) : 'N/A' }}</td>
                                <td>{{ isset($item->department_name) ? $item->department_name : 'N/A' }}</td>
                                <td>{{ isset($item->FINES_OFFENCE_DESCRIPTION) ? $item->FINES_OFFENCE_DESCRIPTION : 'N/A' }}</td>

                                <td>
                                    {{ isset($item->FINES_OFFENCE_DATE) ? \Carbon\Carbon::parse($item->FINES_OFFENCE_DATE)->format('d F Y') : 'N/A' }}
                                </td>
                                <td>{{ isset($item->EARNED_WAGES_TOTAL) ? number_format($item->EARNED_WAGES_TOTAL, 2) : '0.00' }}</td>
                                <td>
                                    {{ isset($item->FINES_IMPOSED_DATE) ? \Carbon\Carbon::parse($item->FINES_IMPOSED_DATE)->format('d F Y') : 'N/A' }}
                                    / {{ isset($item->FINES) ? number_format($item->FINES, 2) : '0.00' }}
                                </td>
                                <td>
                                    {{ isset($item->FINES_REALISED_DATE) ? \Carbon\Carbon::parse($item->FINES_REALISED_DATE)->format('d F Y') : 'N/A' }}
                                </td>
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
              </div> <!-- table-responsive -->

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div> <!-- col -->
      </div> <!-- row -->
    </div> <!-- container -->
  </div> <!-- content-page -->
</div> <!-- wrapper -->

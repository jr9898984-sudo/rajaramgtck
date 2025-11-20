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
                          <strong>Month:</strong> {{ isset($details[0]['month']) && !empty($details[0]['month']) ? $details[0]['month'] : 'NIL' }}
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
                        // Check if at least one record has emp_id
                        $hasEmployee = isset($details) && collect($details)->contains(fn($item) => !empty($item['emp_id']));
                    @endphp

                    @if($hasEmployee)
                        @foreach($details as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item['emp_id'] ?? 'Nil' }}</td>
                                <td>{{ $item['name'] ?? 'Nil' }}</td>
                                <td>{{ $item['father_husband_name'] ?? 'Nil' }}</td>
                                <td>{{ $item['sex'] ?? 'Nil' }}</td>
                                <td>{{ $item['department'] ?? 'Nil' }}</td>
                                <td>{{ $item['offence_details'] ?? 'Nil' }}</td>
                                <td>{{ $item['show_cause_date'] ?? 'Nil' }}</td>
                                <td>{{ $item['rate_of_wages'] ?? 'Nil' }}</td>
                                <td>{{ $item['fine_imposed_date'] ?? 'Nil' }}</td>
                                <td>{{ $item['fine_realised_date'] ?? 'Nil' }}</td>
                                <td>{{ $item['remarks'] ?? 'Nil' }}</td>
                            </tr>
                        @endforeach
                    @else
                        {{-- No employee records, render one row of Nil --}}
                        <tr>
                            <td>1</td>
                            @for ($j = 1; $j <= 11; $j++)
                                <td>Nil</td>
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

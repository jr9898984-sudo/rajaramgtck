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
                }
                .text-left { text-align: left; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>

                    <!-- Title -->
                    <tr>
                      <th colspan="11" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - A<br>
                        REGISTER IN RESPECT OF CHILDREN EMPLOYED OR PERMITTED TO WORK<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 16(1) of Child and Adolescent Labour (Prohibition and Regulation) Rules, 1988 ]
                        </span>
                      </th>
                    </tr>

                    <!-- Establishment Info -->
                    <tr>
                      <th colspan="6" class="text-left" style="font-weight: normal;">
                        <strong>Name and address of employer: </strong>
                        {{ $details[0]['company_name'] ?? 'NIL' }},
                        {{ $details[0]['branch_address'] ?? 'NIL' }}
                      </th>

                      <th colspan="5" class="text-left" style="font-weight: normal;">
                        <strong>Year: </strong>
                        {{ $year ?? 'NIL' }}
                      </th>
                    </tr>

                    <tr>
                      <th colspan="6" class="text-left" style="font-weight: normal;">
                        <strong>Place of work: </strong>
                        {{ $details[0]['branch_address'] ?? 'NIL' }}
                      </th>

                      <th colspan="5" class="text-left" style="font-weight: normal;">
                        <strong>Nature of work being done by the establishment: </strong>
                        {{ $details[0]['nature_of_work'] ?? 'NIL' }}
                      </th>
                    </tr>

                    <!-- Header Row -->
                    <tr style="background-color:#f1f1f1; font-weight:bold;">
                      <th>S. No</th>
                      <th>Name of Child</th>
                      <th>Father’s Name</th>
                      <th>Date of Birth</th>
                      <th>Permanent Address</th>
                      <th>Date of Joining the establishment</th>
                      <th>Nature of work on which employed</th>
                      <th>Daily hours of work</th>
                      <th>Intervals of rest</th>
                      <th>Wages paid</th>
                      <th>Remarks</th>
                    </tr>

                    <!-- Column Numbers -->
                    <tr>
                      @for ($i = 1; $i <= 11; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                  <tbody>

                    @if(!empty($details) && collect($details)->contains(function($x) {
                        return !empty($x['child_name'] ?? null);
                    }))
                      @foreach($details as $index => $emp)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $emp['child_name'] ?? 'NIL' }}</td>
                          <td>{{ $emp['father_name'] ?? 'NIL' }}</td>
                          <td>{{ $emp['dob'] ?? 'NIL' }}</td>
                          <td>{{ $emp['permanent_address'] ?? 'NIL' }}</td>
                          <td>{{ $emp['date_of_joining'] ?? 'NIL' }}</td>
                          <td>{{ $emp['nature_of_work'] ?? 'NIL' }}</td>
                          <td>{{ $emp['daily_hours'] ?? 'NIL' }}</td>
                          <td>{{ $emp['intervals_of_rest'] ?? 'NIL' }}</td>
                          <td>{{ $emp['wages_paid'] ?? 'NIL' }}</td>
                          <td>{{ $emp['remarks'] ?? 'NIL' }}</td>
                        </tr>
                      @endforeach
                    @else
                      <tr>
                        @for ($i = 1; $i <= 11; $i++)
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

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

                        <!-- TITLE -->
                        <tr>
                            <th colspan="17" style="text-align:center; font-size:18px; font-weight:bold;">
                                FORM - X<br>
                                REGISTER OF WAGES<br>
                                <span style="font-size:14px; font-weight:bold;">
                                    [ See Rule 26(1) of Delhi Minimum Wage Rules, 1950 ]
                                </span>
                            </th>
                        </tr>
                        <!-- Establishment Details Row 1 -->
                        <tr>
                            <th colspan="9" class="text-left" style="font-weight: normal;">
                                <strong>Name and Address of the Establishment: </strong>
                                @if(isset($details[0]))
                                    {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                                    {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                                    {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                                    {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                                @else
                                    NIL
                                @endif
                            </th>

                            <th colspan="8" class="text-left" style="font-weight: normal;">
                                <strong>Working Hours From: </strong>
                                {{ isset($details[0]['working_from_time']) ? $details[0]['working_from_time'] : 'NIL' }}
                                <strong> TO: </strong>
                                {{ isset($details[0]['working_to_time']) ? $details[0]['working_to_time'] : 'NIL' }}
                            </th>
                        </tr>

                        <!-- Establishment Details Row 2 -->
                        <tr>
                            <th colspan="9" class="text-left" style="font-weight: normal;">
                                <strong>Name and Location of Work: </strong>
                                @if(isset($details[0]))
                                    {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                                    {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }}
                                @else
                                    NIL
                                @endif
                            </th>

                            <th colspan="8" class="text-left" style="font-weight: normal;">
                                <strong>Month: </strong>
                                {{ isset($month) ? $month : 'NIL' }}
                            </th>
                        </tr>


                <!-- MAIN HEADER -->
                <tr>
                    <th rowspan="2">Sl.No</th>
                    <th rowspan="2">E.Code</th>
                    <th rowspan="2">Name of Employee</th>
                    <th rowspan="2">Father's / Husband's Name</th>
                    <th rowspan="2">Designation</th>
                    <th rowspan="2"> Total Attendance / Unit of Work  Done</th>

                    <th colspan="4">Rate of Wages Actually Paid</th>
                    <th colspan="4">Deductions</th>

                    <th rowspan="2">Wages Paid</th>
                    <th rowspan="2">Date of Payment</th>
                    <th rowspan="2">Signature with Date</th>
                </tr>

                <!-- SUB HEADERS -->
                <tr>
                    <th>Basic</th>
                    <th>D.A.</th>
                    <th>OT</th>
                    <th>Gross</th>

                    <th>PF</th>
                    <th>ESI</th>
                    <th>Other</th>
                    <th>Total</th>
                </tr>

                <!-- COLUMN NUMBERS -->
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
                    <th>12</th>
                    <th>13</th>

                    <th>14</th>
                    <th>15</th>
                    <th>16</th>
                </tr>

                </thead>


                <tbody>

                @php
                $hasEmployee = !empty($details) && collect($details)->contains(fn($d) => !empty($d->emp_id));
                @endphp

                @if($hasEmployee)

                @foreach($details as $index => $emp)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $emp->emp_code ?? 'NIL' }}</td>
                    <td>{{ $emp->emp_name ?? 'NIL' }}</td>
                    <td>{{ $emp->father_name ?? 'NIL' }}</td>
                    <td>{{ $emp->designation ?? 'NIL' }}</td>
                    <td>{{ $emp->attendance ?? 'NIL' }}</td>

                    <td>{{ $emp->basic ?? 'NIL' }}</td>
                    <td>{{ $emp->da ?? 'NIL' }}</td>
                    <td>{{ $emp->ot ?? 'NIL' }}</td>
                    <td>{{ $emp->gross_wages ?? 'NIL' }}</td>

                    <td>{{ $emp->pf ?? 'NIL' }}</td>
                    <td>{{ $emp->hr ?? 'NIL' }}</td>
                    <td>{{ $emp->other_deductions ?? 'NIL' }}</td>
                    <td>{{ $emp->total_deductions ?? 'NIL' }}</td>

                    <td>{{ $emp->wages_paid ?? 'NIL' }}</td>
                    <td>{{ $emp->payment_date ?? 'NIL' }}</td>
                    <td>{{ $emp->signature ?? 'NIL' }}</td>
                </tr>
                @endforeach

                @else

                <!-- Proper NIL Row (17 columns) -->
                <tr>
                    <td>1</td>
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

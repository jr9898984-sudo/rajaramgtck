@foreach ($details['data'] as $empId => $detaill)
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
                                    padding: 5px;
                                    text-align: center;
                                }
                                .page-break {
                                    page-break-after: always;
                                }
                            </style>

                            <div class="table-responsive">
                                <table style="width: 100%; font-size: 12px;">
                                    <thead>
                                        <!-- Title -->
                                        <tr>
                                            <th colspan="26" style="font-size: 18px;">
                                                FORM G<br>(See Rule 14)<br>Register of Employment & Remuneration<br>
                                                <span style="font-size: 14px;">
                                                    (See Rule 14 of the Delhi Shops & Establishments Rules, 1954)
                                                </span>
                                            </th>
                                        </tr>

                                           <tr>
                                            <td colspan="8" style="text-align: left;">Name and Address of the Establishment</td>
                                            <td colspan="10" style="text-align: left; font-weight: bold;">
                                                {{ isset($details['branchData']['branch_name']) && $details['branchData']['branch_name'] !== '' ? $details['branchData']['branch_name'] : 'NIL' }}<br>
                                                {{ isset($details['branchData']['branch_address']) && $details['branchData']['branch_address'] !== '' ? $details['branchData']['branch_address'] : 'NIL' }} -
                                                {{ isset($details['branchData']['location_code']) && $details['branchData']['location_code'] !== '' ? $details['branchData']['location_code'] : 'NIL' }},
                                                {{ isset($details['branchData']['state_name']) && $details['branchData']['state_name'] !== '' ? $details['branchData']['state_name'] : 'NIL' }}
                                            </td>
                                            <td colspan="4" style="text-align: left;"> Nature of Work</td>
                                            <td colspan="4" style="text-align: left; font-weight: bold;">
                                                {{ $details['branchData']['nature_of_work'] ?? 'NIL' }}
                                            </td>
                                        </tr>

                                     
                                        <!-- Employee Info -->
                                        <tr>
                                            <th colspan="5" style="text-align: left;">Name of the Employee</th>
                                            <th colspan="3" style="text-align: left;">{{ $detaill['fullname'] ?? 'NIL' }}</th>
                                            <th colspan="1" style="text-align: left;">Father’s Name</th>
                                            <th colspan="4" style="text-align: left;">{{ $detaill['father_name'] ?? 'NIL' }}</th>
                                            <th colspan="3" style="text-align: left;">Date of Joining</th>
                                            <th colspan="2" style="text-align: left;">{{ $detaill['date_of_joining'] ?? 'NIL' }}</th>
                                            <th colspan="3" style="text-align: left;">Rate of Wages</th>
                                            <th colspan="2" style="text-align: left;">{{ $detaill['rate_of_wages'] ?? 'NIL' }}</th>
                                            <th colspan="1" style="text-align: left;">Month & Year</th>
                                            <th colspan="2" style="text-align: left;">{{ $detaill['year'] ?? 'NIL' }}</th>
                                        </tr>

                                        <!-- Column Headers -->
                                        <tr>
                                            <th rowspan="3">Date</th>
                                            <th colspan="3">Hours of Works</th>
                                            <th colspan="2">Interval for Rest & Meals</th>
                                            <th rowspan="3">Hour's Worked with the Employer</th>
                                            <th colspan="2">Overtime</th>
                                            <th rowspan="3">Casual or sickness Leave Availed during the Month/Wage Period</th>
                                            <th colspan="3">Privilege Leave</th>
                                            <th colspan="3">Remuneration Due</th>
                                            <th colspan="5">Deductions</th>
                                            <th rowspan="3">Net Amount Payable</th>
                                            <th rowspan="3">Date of Payment</th>
                                            <th rowspan="3">Signature of Employee</th>
                                            <th rowspan="3">Signature of Owner/Occupier</th>
                                            <th rowspan="3">Remarks</th>
                                        </tr>
                                        <tr>
                                            <th rowspan="2">From</th>
                                            <th rowspan="2">To</th>
                                            <th rowspan="2">From</th>
                                            <th rowspan="2">To</th>
                                            <th rowspan="2"> Hours Worked</th>
                                            <th rowspan="2">Wages Earned</th>
                                            <th rowspan="2">Leave Due</th>
                                            <th rowspan="2">Leave Availed</th>
                                            <th rowspan="2"  >Balance</th>
                                            <th rowspan="2">Basic Salary or Wages</th>
                                            <th rowspan="2">Overtime</th>
                                            <th rowspan="2">Other Allowances If any</th>
                                            <th rowspan="2">Total</th>
                                            <th rowspan="2">Fines & Deductions on account of Damage or loss</th>
                                            <th rowspan="2">Other Deduction</th>
                                            <th colspan="2">Advance Paid</th>
                                            <th rowspan="2">Total</th>
                                        </tr>
                                        <tr>
                                            <th>Date</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            @for ($i = 1; $i <= 26; $i++)
                                                <td>NIL</td>
                                            @endfor
                                        </tr>
                                    </tbody>
                                </table>
                            </div> <!-- table-responsive -->
                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div> <!-- col -->
            </div> <!-- row -->
        </div> <!-- container-fluid -->
    </div> <!-- content-page -->
</div> <!-- wrapper -->
<div class="page-break"></div>
@endforeach

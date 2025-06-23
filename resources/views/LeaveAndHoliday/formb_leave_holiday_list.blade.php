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
                            </style>

                            <div class="table-responsive">
                                <table style="width: 100%; font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th colspan="8" style="font-size: 18px;">
                                                FORM B<br>[See Rule 7(2)]<br>Register of Establishments<br>
                                                <span style="font-size: 14px;">
                                                    The Delhi Shops and Establishments Rules, 1954
                                                </span>
                                            </th>
                                        </tr>

                                        <!-- Branch Info -->
                                        <tr>
                                            <td colspan="2" style="text-align: left;">Name and Address of the Establishment</td>
                                            <td colspan="6" style="text-align: left; font-weight: bold;">
                                                {{ isset($details['branchData']['branch_name']) && $details['branchData']['branch_name'] !== '' ? $details['branchData']['branch_name'] : 'NIL' }}<br>
                                                {{ isset($details['branchData']['branch_address']) && $details['branchData']['branch_address'] !== '' ? $details['branchData']['branch_address'] : 'NIL' }} -
                                                {{ isset($details['branchData']['location_code']) && $details['branchData']['location_code'] !== '' ? $details['branchData']['location_code'] : 'NIL' }},
                                                {{ isset($details['branchData']['state_name']) && $details['branchData']['state_name'] !== '' ? $details['branchData']['state_name'] : 'NIL' }}
                                            </td>
                                        </tr>

                                        <!-- Description -->
                                        <tr>
                                            <td colspan="8" style="text-align: left;">
                                                Register of Festival Holidays, Casual and Sick Leave in respect of
                                                <strong>{{ isset($detaill['fullname']) && $detaill['fullname'] !== '' ? $detaill['fullname'] : 'NIL' }}</strong>
                                                for the year
                                                <strong>{{ isset($detaill['year']) && $detaill['year'] !== '' ? $detaill['year'] : 'NIL' }}</strong>,
                                                under the Punjab Industrial Establishment (National and Casual and Sick Leave) Rules, 1966.
                                            </td>
                                        </tr>

                                        <!-- Employee Details -->
                                        <tr>
                                            <th colspan="2" style="text-align: left;">Employee ID</th>
                                            <th colspan="3" style="text-align: left;">{{ isset($empId) && $empId !== '' ? $empId : 'NIL' }}</th>
                                            <th style="text-align: left;">Date of Joining</th>
                                            <th colspan="2" style="text-align: left;">
                                                {{ isset($detaill['date_of_joining']) && $detaill['date_of_joining'] !== '' ? $detaill['date_of_joining'] : 'NIL' }}
                                            </th>
                                        </tr>

                                        <tr>
                                            <th colspan="6" style="text-align: left;">Whether covered by the Employees State Insurance Scheme (Yes/No)</th>
                                            <th colspan="2" style="text-align: left;">
                                                {{ isset($detaill['esi_covered']) && $detaill['esi_covered'] !== '' ? $detaill['esi_covered'] : 'NIL' }}
                                            </th>
                                        </tr>

                                        <!-- Column Headers -->
                                        <tr>
                                            <th rowspan="2">SL. No</th>
                                            <th rowspan="2">Month</th>
                                            <th rowspan="2">Name of Festival Holidays / Casual / Sick Leave Due at the Beginning of the Year</th>
                                            <th colspan="3">Period for Which Leave is Applied</th>
                                            <th rowspan="2">Granted / Refused</th>
                                            <th rowspan="2">Remarks</th>
                                        </tr>
                                        <tr>
                                            <th>Festival</th>
                                            <th>Casual</th>
                                            <th>Sick</th>
                                        </tr>
                                        <tr>
                                            <th>1</th>
                                            <th>2</th>
                                            <th>3</th>
                                            <th>4</th>
                                            <th>5</th>
                                            <th>6</th>
                                            <th>7</th>
                                            <th>8</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @php $sl = 1; @endphp

                                        @if (isset($detaill['months']) && $detaill['months']->isNotEmpty())
                                            @foreach ($detaill['months'] as $month => $info)
                                                <tr>
                                                    <td>{{ $sl++ }}</td>
                                                    <td>{{ isset($month) && $month !== '' ? $month : 'NIL' }}</td>
                                                    <td>{{ isset($info['LEAVE_DUE_AT_BEGINNING_OF_YEAR']) && $info['LEAVE_DUE_AT_BEGINNING_OF_YEAR'] !== '' ? $info['LEAVE_DUE_AT_BEGINNING_OF_YEAR'] : 'NIL' }}</td>
                                                    <td>{{ isset($info['DATE_OF_APPLICATION_NFH']) && $info['DATE_OF_APPLICATION_NFH'] !== '' ? $info['DATE_OF_APPLICATION_NFH'] : 'NIL' }}</td>
                                                    <td>{{ isset($info['DATE_OF_APPLICATION_CL']) && $info['DATE_OF_APPLICATION_CL'] !== '' ? $info['DATE_OF_APPLICATION_CL'] : 'NIL' }}</td>
                                                    <td>{{ isset($info['DATE_OF_APPLICATION_SL']) && $info['DATE_OF_APPLICATION_SL'] !== '' ? $info['DATE_OF_APPLICATION_SL'] : 'NIL' }}</td>
                                                    <td>{{ isset($info['DATE_OF_APPLICATION_STATUS']) && $info['DATE_OF_APPLICATION_STATUS'] !== '' ? $info['DATE_OF_APPLICATION_STATUS'] : 'NIL' }}</td>
                                                    <td>{{ isset($info['REMARKS']) && $info['REMARKS'] !== '' ? $info['REMARKS'] : 'NIL' }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td>{{ $sl++ }}</td>
                                                <td colspan="7" style="text-align: center;">NIL</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div> <!-- col -->
            </div> <!-- row -->
        </div> <!-- container-fluid -->
    </div> <!-- content-page -->
</div> <!-- wrapper -->
<div class="page-break"></div>
@endforeach

<!-- Page Break Styling -->
<style>
    .page-break {
        page-break-after: always;
    }
</style>

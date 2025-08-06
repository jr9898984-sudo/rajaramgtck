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
                                        <!-- Title Section -->
                                        <tr>
                                            <th colspan="11" style="text-align: center; font-size: 18px;">
                                                Form D <br>See Rule 6<br>
                                                Equal Remuneration Act<br>
                                                <span style="font-size: 14px; font-weight: normal;">
                                                    Register to be maintained by the Employer under Rule 6 of the Equal Remuneration Rules, 1976
                                                </span>
                                            </th>
                                        </tr>

                                        <!-- Month -->
                                        <!-- Monthly Row -->
                                            <tr>
                                                <th colspan="3" style="text-align: left;">Monthly</th>
                                                <td colspan="8" style="text-align: left;">
                                                    @if (!empty($details['monthly_start_date']))
                                                        {{ \Carbon\Carbon::parse($details['monthly_start_date'])->format('F Y') }}
                                                    @else
                                                        NIL
                                                    @endif
                                                </td>
                                            </tr>

                                            <!-- Establishment Info Row -->
                                            <tr>
                                                <th colspan="3" style="text-align: left;">Name of the Establishment with full address</th>
                                                <td colspan="8" style="text-align: left;">
                                                    {{ $details['branch_name'] ?? 'NIL'}},
                                                    <br>
                                                    {{ $details['branch_address'] ?? 'NIL' }} -
                                                    {{ $details['location_code'] ?? 'NIL' }},
                                                    {{ $details['state_name'] ?? 'NIL' }}
                                                </td>
                                            </tr>

                                        <!-- Worker Totals -->
                                        <tr>
                                            <th colspan="3" style="text-align: left;">Total number of workers Employed</th>
                                            <td colspan="8" style="text-align: left;">{{ $total_count ?? 'NIL' }}</td>
                                        </tr>
                                        <tr>
                                            <th colspan="3" style="text-align: left;">Total number of Men workers Employed</th>
                                            <td colspan="8" style="text-align: left;">{{ $male_count ?? 'NIL' }}</td>
                                        </tr>
                                        <tr>
                                            <th colspan="3" style="text-align: left;">Total number of Women workers Employed</th>
                                            <td colspan="8" style="text-align: left;">{{ $female_count ?? 'NIL' }}</td>
                                        </tr>

                                        <!-- Column Headers -->
                                        <tr>
                                            <th rowspan="2">S.No.</th>
                                            <th rowspan="2">Category of Workers</th>
                                            <th rowspan="2">Work Description</th>
                                            <th rowspan="2">No. of Men Employed</th>
                                            <th rowspan="2">No. of Women Employed</th>
                                            <th rowspan="2">Rate of Remuneration Paid</th>
                                            <th rowspan="2">Basic Wages or Salary</th>
                                            <th colspan="4">Components of Remuneration</th>
                                        </tr>
                                        <tr>
                                            <th>Dearness Allowance</th>
                                            <th>House Rent Allowance</th>
                                            <th>Other Allowances</th>
                                            <th>Cash value of concessional supply of essential commodities</th>
                                        </tr>
                                    </thead>
                                <tbody>
                                @php $sn = 1; @endphp
                                @foreach($employment_summary as $employmentType => $designations)
                                    @foreach($designations as $designation => $data)
                                        <tr>
                                            <td>{{ $sn++ }}</td>
                                            <td>{{ $employmentType ?? 'NIL' }}</td>
                                            <td>{{ $designation ?? 'NIL' }}</td>
                                            <td>{{ $data['male'] ?? 0 }}</td>
                                            <td>{{ $data['female'] ?? 0 }}</td>
                                            <td>{{ number_format($data['EARNED_WAGES_TOTAL'] ?? 0, 2) }}</td>

                                            <td>{{ number_format($data['BASIC'] ?? 0, 2) }}</td>
                                            <td>{{ number_format($data['DA_VDA'] ?? 0, 2) }}</td>
                                            <td>{{ number_format($data['H_R_A'] ?? 0, 2) }}</td>
                                            <td>{{ number_format($data['OTHERS'] ?? 0, 2) }}</td>
                                           <td>-</td>

                                        </tr>
                                    @endforeach
                                @endforeach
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

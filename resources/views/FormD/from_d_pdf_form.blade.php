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
                                        <tr>
                                            <th colspan="3" style="text-align: left;">Monthly</th>
                                            <td colspan="8" style="text-align: left;">
                                                @if (!empty($details) && isset($details[0]['monthly_start_date']))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('M Y') }}
                                                @else
                                                    NIL
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Establishment Info -->
                                        <tr>
                                            <th colspan="3" style="text-align: left;">Name of the Establishment with full address</th>
                                            <td colspan="8" style="text-align: left;">
                                                {{ $details[0]['branch_name'] ?? 'NIL' }},
                                                <br>
                                                {{ $details[0]['branch_address'] ?? 'NIL' }} -
                                                {{ $details[0]['location_code'] ?? 'NIL' }},
                                                {{ $details[0]['state_name'] ?? 'NIL' }}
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
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                @if (!empty($employment_type) && count($employment_type) > 0)
                                                    {{ implode(', ', $employment_type->toArray()) }}
                                                @else
                                                    NIL
                                                @endif
                                            </td>
                                            <td>
                                                @if (!empty($uniqueDesignations) && count($uniqueDesignations) > 0)
                                                    {{ implode(', ', $uniqueDesignations->toArray()) }}
                                                @else
                                                    NIL
                                                @endif
                                            </td>
                                            <td>{{ $male_count ?? 0 }}</td>
                                            <td>{{ $female_count ?? 0 }}</td>
                                            <td>{{ $salary_totals['EARNED_WAGES_TOTAL'] ?? 'NIL' }}</td>
                                            <td>{{ $salary_totals['BASIC'] ?? 'NIL' }}</td>
                                            <td>{{ $salary_totals['DA_VDA'] ?? '0' }}</td>
                                            <td>{{ $salary_totals['H_R_A'] ?? '0' }}</td>
                                            <td>{{ $salary_totals['OTHERS'] ?? '0' }}</td>
                                            <td>{{ $salary_totals['EARNED_WAGES_TOTAL'] ?? '0' }}</td>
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

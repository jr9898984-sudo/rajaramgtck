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

                            <!-- Form C Table -->
                            <div class="table-responsive">
                                <table style="width: 100%; font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th colspan="7" class="text-center" style="font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    <strong>FORM B</strong><br>
                                                    <span>[See Rule 29]</span><br>
                                                    Register of Fines Realised and Unpaid Accumulations for the Year
                                                    <strong>{{ $year ? $year : 'NIL' }}</strong>,<br>
                                                    <span>The Karnataka Labour Welfare Fund Rules, 1968</span>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="3" style="text-align: left;">Name and Address of the establishment</th>
                                            <td colspan="4" style="text-align: left;">
                                                {{ $detailsData['company_name'] ?? 'NIL' }},<br>
                                                {{ $detailsData['branch_address'] ?? 'NIL' }}, {{ $detailsData['location_code'] ?? 'NIL' }}<br>
                                                {{ $detailsData['state_name'] ?? 'NIL' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>SL No.</th>
                                            <th colspan="2">Details of fine and unpaid accumulations</th>
                                            <th>Quarter ending 31st March</th>
                                            <th>Quarter ending 30th June</th>
                                            <th>Quarter ending 30th September</th>
                                            <th>Quarter ending 31st December</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $q = $detailsData['quarterly_totals']['q4'] ?? [];

                                            function getVal($q, $key) {
                                                return isset($q[$key]) && $q[$key] != 0 ? number_format($q[$key], 2) : 'NIL';
                                            }

                                            $totalKeys = [
                                                'Quarter_ending_march_LWF', 'Quarter_ending_june_LWF', 'Quarter_ending_september_LWF', 'Quarter_ending_december_LWF',
                                                'Quarter_ending_march_total_basic', 'Quarter_ending_june_total_basic', 'Quarter_ending_september_total_basic', 'Quarter_ending_december_total_basic',
                                                'Quarter_ending_march_OT', 'Quarter_ending_june_OT', 'Quarter_ending_september_OT', 'Quarter_ending_december_OT',
                                                'Quarter_ending_march_DA_VDA', 'Quarter_ending_june_DA_VDA', 'Quarter_ending_september_DA_VDA', 'Quarter_ending_december_DA_VDA'
                                            ];

                                            $totals = ['march' => 0, 'june' => 0, 'september' => 0, 'december' => 0];

                                            foreach ($totalKeys as $key) {
                                                if (isset($q[$key]) && is_numeric($q[$key])) {
                                                    if (str_contains($key, 'march')) $totals['march'] += $q[$key];
                                                    elseif (str_contains($key, 'june')) $totals['june'] += $q[$key];
                                                    elseif (str_contains($key, 'september')) $totals['september'] += $q[$key];
                                                    elseif (str_contains($key, 'december')) $totals['december'] += $q[$key];
                                                }
                                            }

                                            function formatTotal($val) {
                                                return $val > 0 ? number_format($val, 2) : 'NIL';
                                            }
                                        @endphp

                                        <!-- Header Row for Serial -->
                                        <tr>
                                            <td>1</td>
                                            <td colspan="2">2</td>
                                            <td>3</td>
                                            <td>4</td>
                                            <td>5</td>
                                            <td>6</td>
                                        </tr>

                                        <!-- Row 1: Realisations -->
                                        <tr>
                                            <td>1</td>
                                            <td colspan="2" style="text-align: left; font-weight: bold;">Total realisations under fines:</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_LWF') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_LWF') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_LWF') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_LWF') }}</td>
                                        </tr>

                                        <!-- Row 2: Unpaid Accumulations -->
                                        <tr>
                                            <td rowspan="4">2</td>
                                            <td colspan="6" style="text-align: left; font-weight: bold;">Total amount being unpaid accumulations of</td>
                                        </tr>
                                        <tr>
                                            <td>i</td>
                                            <td style="text-align: left; font-weight: bold;">Basic Wages</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_total_basic') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_total_basic') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_total_basic') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_total_basic') }}</td>
                                        </tr>
                                        <tr>
                                            <td>ii</td>
                                            <td style="text-align: left; font-weight: bold;">Overtime</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_OT') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_OT') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_OT') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_OT') }}</td>
                                        </tr>
                                        <tr>
                                            <td>iii</td>
                                            <td style="text-align: left; font-weight: bold;">Dearness Allowance & Other Allowances</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_DA_VDA') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_DA_VDA') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_DA_VDA') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_DA_VDA') }}</td>
                                        </tr>

                                        <!-- Total Row -->
                                        <tr>
                                            <td colspan="3" style="font-weight: bold; text-align: center;">Total Of (1) And (2)</td>
                                            <td><strong>{{ formatTotal($totals['march']) }}</strong></td>
                                            <td><strong>{{ formatTotal($totals['june']) }}</strong></td>
                                            <td><strong>{{ formatTotal($totals['september']) }}</strong></td>
                                            <td><strong>{{ formatTotal($totals['december']) }}</strong></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div> <!-- col-sm-12 -->
            </div> <!-- row -->
        </div> <!-- container-fluid -->
    </div> <!-- content-page -->
</div> <!-- wrapper -->

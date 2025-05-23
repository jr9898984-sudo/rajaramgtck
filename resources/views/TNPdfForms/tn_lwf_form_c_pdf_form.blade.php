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
                                            <th colspan="6" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                FORM " C "<br>
                                                (See rule 29)<br>
                                                Register of fines and unpaid accumulations for the year {{ date('Y') }}<br>
                                                <span style="font-size: 14px;">Tamilnadu Labour Welfare Fund Act, 1972 and Rules, 1973</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="3" style="text-align: left;">Name and Address of the establishment</th>
                                            <td colspan="3" style="text-align: left;">
                                                {{ $detailsData['company_name'] ?? 'NIL' }},<br>
                                                {{ $detailsData['branch_address'] ?? 'NIL' }}, {{ $detailsData['location_code'] ?? 'NIL' }}<br>
                                                {{ $detailsData['state_name'] ?? 'NIL' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>SL No.</th>
                                            <th>Details of fine and unpaid accumulations</th>
                                            <th>Quarter ending 31st March</th>
                                            <th>Quarter ending 30th June</th>
                                            <th>Quarter ending 30th September</th>
                                            <th>Quarter ending 31st December</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            // Quarterly data array (fallback empty array if not present)
                                            $q = $detailsData['quarterly_totals']['q4'] ?? [];

                                            // Helper to show number formatted or 'NIL'
                                            function getVal($q, $key) {
                                                return isset($q[$key]) && $q[$key] != 0 ? number_format($q[$key], 2) : 'NIL';
                                            }

                                            // Keys to sum per quarter for total row
                                            $totalKeys = [
                                                'Quarter_ending_march_LWF',
                                                'Quarter_ending_june_LWF',
                                                'Quarter_ending_september_LWF',
                                                'Quarter_ending_december_LWF',

                                                'Quarter_ending_march_total_basic',
                                                'Quarter_ending_june_total_basic',
                                                'Quarter_ending_september_total_basic',
                                                'Quarter_ending_december_total_basic',

                                                'Quarter_ending_march_OT',
                                                'Quarter_ending_june_OT',
                                                'Quarter_ending_september_OT',
                                                'Quarter_ending_december_OT',

                                                'Quarter_ending_march_DA_VDA',
                                                'Quarter_ending_june_DA_VDA',
                                                'Quarter_ending_september_DA_VDA',
                                                'Quarter_ending_december_DA_VDA',

                                                'Quarter_ending_march_bonus',
                                                'Quarter_ending_june_bonus',
                                                'Quarter_ending_september_bonus',
                                                'Quarter_ending_december_bonus',

                                                'Quarter_ending_march_gratuity',
                                                'Quarter_ending_june_gratuity',
                                                'Quarter_ending_september_gratuity',
                                                'Quarter_ending_december_gratuity',

                                                'Quarter_ending_march_unpaid_accumulations',
                                                'Quarter_ending_june_unpaid_accumulations',
                                                'Quarter_ending_september_unpaid_accumulations',
                                                'Quarter_ending_december_unpaid_accumulations',

                                                'Quarter_ending_march_standing_orders',
                                                'Quarter_ending_june_standing_orders',
                                                'Quarter_ending_september_standing_orders',
                                                'Quarter_ending_december_standing_orders',

                                                'Quarter_ending_march_payment_wages',
                                                'Quarter_ending_june_payment_wages',
                                                'Quarter_ending_september_payment_wages',
                                                'Quarter_ending_december_payment_wages',
                                            ];

                                            // Initialize totals
                                            $totals = [
                                                'march' => 0,
                                                'june' => 0,
                                                'september' => 0,
                                                'december' => 0,
                                            ];

                                            // Sum totals by quarter
                                            foreach ($totalKeys as $key) {
                                                if (isset($q[$key]) && is_numeric($q[$key])) {
                                                    if (str_contains($key, 'march')) {
                                                        $totals['march'] += $q[$key];
                                                    } elseif (str_contains($key, 'june')) {
                                                        $totals['june'] += $q[$key];
                                                    } elseif (str_contains($key, 'september')) {
                                                        $totals['september'] += $q[$key];
                                                    } elseif (str_contains($key, 'december')) {
                                                        $totals['december'] += $q[$key];
                                                    }
                                                }
                                            }

                                            // Format total or 'NIL'
                                            function formatTotal($val) {
                                                return $val > 0 ? number_format($val, 2) : 'NIL';
                                            }
                                        @endphp

                                        <!-- 1 -->
                                        <tr>
                                            <td>1</td>
                                            <td style="text-align: left; font-weight: bold;">Total realisations under fines:</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_LWF') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_LWF') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_LWF') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_LWF') }}</td>
                                        </tr>

                                        <!-- 2 -->
                                        <tr>
                                            <td>2</td>
                                            <td colspan="5" style="text-align: left; font-weight: bold;">Total amount being unpaid accumulations of</td>
                                        </tr>

                                        <!-- 2.i -->
                                        <tr>
                                            <td>i</td>
                                            <td style="text-align: left; font-weight: bold;">Basic Wages</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_total_basic') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_total_basic') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_total_basic') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_total_basic') }}</td>
                                        </tr>

                                        <!-- 2.ii -->
                                        <tr>
                                            <td>ii</td>
                                            <td style="text-align: left; font-weight: bold;">Overtime</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_OT') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_OT') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_OT') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_OT') }}</td>
                                        </tr>

                                        <!-- 2.iii -->
                                        <tr>
                                            <td>iii</td>
                                            <td style="text-align: left; font-weight: bold;">Dearness Allowance & Other Allowances</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_DA_VDA') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_DA_VDA') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_DA_VDA') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_DA_VDA') }}</td>
                                        </tr>

                                        <!-- 2.iv -->
                                        <tr>
                                            <td>iv</td>
                                            <td style="text-align: left; font-weight: bold;">Bonus</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_bonus') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_bonus') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_bonus') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_bonus') }}</td>
                                        </tr>

                                        <!-- 2.v -->
                                        <tr>
                                            <td>v</td>
                                            <td style="text-align: left; font-weight: bold;">Gratuity</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_gratuity') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_gratuity') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_gratuity') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_gratuity') }}</td>
                                        </tr>

                                        <!-- 2.vi -->
                                        <tr>
                                            <td>vi</td>
                                            <td style="text-align: left; font-weight: bold;">Unpaid Accumulations (including leave wages)</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_unpaid_accumulations') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_unpaid_accumulations') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_unpaid_accumulations') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_unpaid_accumulations') }}</td>
                                        </tr>

                                        <!-- 2.vii -->
                                        <tr>
                                            <td>3</td>
                                            <td style="text-align: left; font-weight: bold;">Deductions under Standing Orders</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_standing_orders') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_standing_orders') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_standing_orders') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_standing_orders') }}</td>
                                        </tr>

                                        <!-- 2.viii -->
                                        <tr>
                                            <td>4</td>
                                            <td style="text-align: left; font-weight: bold;">Payments for wages for work done but not paid on the due date</td>
                                            <td>{{ getVal($q, 'Quarter_ending_march_payment_wages') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_june_payment_wages') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_september_payment_wages') }}</td>
                                            <td>{{ getVal($q, 'Quarter_ending_december_payment_wages') }}</td>
                                        </tr>

                                        <!-- Total Row -->
                                        <tr>
                                            <td colspan="2" style="font-weight: bold; text-align: center;">Total</td>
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

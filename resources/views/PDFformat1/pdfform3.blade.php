@php
    use Carbon\Carbon;

    $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

    $reportYear = $year ?? $currentYear; // use passed year or current year

    $q1 = $detailsData['quarterly_totals']['q1'] ?? [];
    $q2 = $detailsData['quarterly_totals']['q2'] ?? [];
    $q3 = $detailsData['quarterly_totals']['q3'] ?? [];
    $q4 = $detailsData['quarterly_totals']['q4'] ?? [];

    $totalKeys = ['total_basic', 'total_OT', 'total_DA_VDA'];

    $totals = ['march' => 0, 'june' => 0, 'september' => 0, 'december' => 0];

    foreach ($totalKeys as $key) {
        $totals['march'] += $q1["Quarter_ending_march_{$key}"] ?? 0;
        $totals['june'] += $q2["Quarter_ending_june_{$key}"] ?? 0;
        $totals['september'] += $q3["Quarter_ending_september_{$key}"] ?? 0;
        $totals['december'] += $q4["Quarter_ending_december_{$key}"] ?? 0;
    }

    // Function to get formatted value or "NIL"/"-" depending on year & data presence
    function getVal($quarterData, $key, $currentYear, $reportYear) {
        $val = $quarterData[$key] ?? 0;

        $dataPresent = false;
        foreach ($quarterData as $v) {
            if ($v > 0) {
                $dataPresent = true;
                break;
            }
        }

        if ($val > 0) {
            return number_format($val, 2);
        }

        if ($currentYear == $reportYear) {
            return $dataPresent ? 'NIL' : '-';
        }

        return 'NIL';
    }

    // Function to format total row values
    function formatTotal($val, $currentYear, $reportYear) {
        if ($val > 0) {
            return number_format($val, 2);
        }
        return ($currentYear == $reportYear) ? '-' : 'NIL';
    }
@endphp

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
                                td.left-align, th.left-align {
                                    text-align: left;
                                }
                            </style>

                            <div class="table-responsive">
                                <table style="width: 100%; font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th colspan="7" class="text-center" style="font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    <strong>FORM B</strong><br>
                                                    <span>[See Rule 29]</span><br>
                                                    Register of Fines Realised and Unpaid Accumulations for the Year
                                                    <strong>{{ $year ?? 'NIL' }}</strong>,<br>
                                                    <span>The Karnataka Labour Welfare Fund Rules, 1968</span>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="left-align">Name and Address of the establishment</th>
                                            <td colspan="4" class="left-align">
                                                {{ $detailsData['company_name'] ?? 'NIL' }},<br>
                                                {{ $detailsData['branch_address'] ?? 'NIL' }}, {{ $detailsData['location_code'] ?? 'NIL' }}<br>
                                                {{ $detailsData['state_name'] ?? 'NIL' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>SL No.</th>
                                            <th class="left-align"  colspan="2" >Details of fine and unpaid accumulations</th>
                                            <th>Quarter ending 31st March</th>
                                            <th>Quarter ending 30th June</th>
                                            <th>Quarter ending 30th September</th>
                                            <th>Quarter ending 31st December</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td class="left-align" style="font-weight: bold;"  colspan="2" >Total realisations under fines:</td>
                                            <td>{{ getVal($q1, 'Quarter_ending_march_total_LWF', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q2, 'Quarter_ending_june_total_LWF', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q3, 'Quarter_ending_september_total_LWF', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q4, 'Quarter_ending_december_total_LWF', $currentYear, $reportYear) }}</td>
                                        </tr>

                                        <tr>
                                            <td>2</td>
                                            <td class="left-align" colspan="6" style="font-weight: bold;">Total amount being unpaid accumulations of</td>
                                        </tr>

                                        <tr>
                                            <td>i</td>
                                            <td class="left-align"  colspan="2" >Basic Wages</td>
                                            <td>{{ getVal($q1, 'Quarter_ending_march_total_basic', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q2, 'Quarter_ending_june_total_basic', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q3, 'Quarter_ending_september_total_basic', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q4, 'Quarter_ending_december_total_basic', $currentYear, $reportYear) }}</td>
                                        </tr>

                                        <tr>
                                            <td>ii</td>
                                            <td class="left-align"  colspan="2" >Overtime</td>
                                            <td>{{ getVal($q1, 'Quarter_ending_march_total_OT', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q2, 'Quarter_ending_june_total_OT', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q3, 'Quarter_ending_september_total_OT', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q4, 'Quarter_ending_december_total_OT', $currentYear, $reportYear) }}</td>
                                        </tr>

                                        <tr>
                                            <td>iii</td>
                                            <td class="left-align"  colspan="2" >Dearness Allowance & Other Allowances</td>
                                            <td>{{ getVal($q1, 'Quarter_ending_march_total_DA_VDA', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q2, 'Quarter_ending_june_total_DA_VDA', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q3, 'Quarter_ending_september_total_DA_VDA', $currentYear, $reportYear) }}</td>
                                            <td>{{ getVal($q4, 'Quarter_ending_december_total_DA_VDA', $currentYear, $reportYear) }}</td>
                                        </tr>

                                        <tr style="font-weight: bold;" >
                                            <td colspan="3" class="center-align">Total Of (1) And (2)</td>
                                            <td>{{ formatTotal($totals['march'], $currentYear, $reportYear) }}</td>
                                            <td>{{ formatTotal($totals['june'], $currentYear, $reportYear) }}</td>
                                            <td>{{ formatTotal($totals['september'], $currentYear, $reportYear) }}</td>
                                            <td>{{ formatTotal($totals['december'], $currentYear, $reportYear) }}</td>
                                        </tr>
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

@php
use Carbon\Carbon;

$currentYear = Carbon::now()->year;
$currentMonth = Carbon::now()->month;
$reportYear = $year ?? $currentYear;
$reportMonth = isset($month) && is_numeric($month) ? (int)$month : null;

$q1 = $detailsData['quarterly_totals']['q1'] ?? [];
$q2 = $detailsData['quarterly_totals']['q2'] ?? [];
$q3 = $detailsData['quarterly_totals']['q3'] ?? [];
$q4 = $detailsData['quarterly_totals']['q4'] ?? [];

$quarterMonthLimits = [
    'march' => 3,
    'june' => 6,
    'september' => 9,
    'december' => 12
];

$unpaidTypes = [
    'i'   => ['label' => 'Basic Wages', 'key' => 'total_basic'],
    'ii'  => ['label' => 'Overtime', 'key' => 'total_OT'],
    'iii' => ['label' => 'Dearness Allowance & Other Allowances', 'key' => 'total_DA_VDA'],
];

function formatQuarterValue($value, $isFutureQuarter) {
    if (is_null($value) || $value === '') {
        return $isFutureQuarter ? '-' : 'NIL';
    }
    if ($value > 0) {
        return number_format($value, 2);
    }
    if ($value === 0) {
        return $isFutureQuarter ? '-' : 'NIL';
    }
    return 'NIL';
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
                                    padding: 6px;
                                    text-align: center;
                                    vertical-align: middle;
                                }
                                td.left-align, th.left-align {
                                    text-align: left;
                                }
                                th {
                                    background-color: #f9f9f9;
                                }
                            </style>

                            <div class="table-responsive">
                                <table style="width: 100%; font-size: 12px;">
                                    <thead>
                                        <!-- FORM HEADER -->
                                        <tr>
                                            <th colspan="7" class="text-center" style="font-weight: bold; font-size: 18px; line-height: 1.6;">
                                                <div style="display: inline-block;">
                                        					

                                                    <strong>FORM E</strong><br>
                                                    <span>[See sub-rule (2) of Rule 4]</span><br>
                                                    Register of Fines and Unpaid Accumulations for the Year						
                                                    <strong>{{ $reportYear }}</strong><br>
                                                </div>
                                            </th>
                                        </tr>

                                        <!-- ESTABLISHMENT DETAILS -->
                                        <tr>
                                        <th colspan="3" class="left-align">Name and Address of the Establishment</th>
                                        <th colspan="4" class="left-align"  >Branch Data: Name of the Establishment and Address</th>
                                        </tr>

                                       


                                        <!-- COLUMN HEADERS -->
                                        <tr>
                                            <th>Sl. No.</th>
                                            <th colspan = "2" class="left-align">Details of fines and unpaid accumulations</th>
                                            <th>Quarter ending<br>31st March</th>
                                            <th>Quarter ending<br>30th June</th>
                                            <th>Quarter ending<br>30th September</th>
                                            <th>Quarter ending<br>31st December</th>
                                        </tr>
                                         <tr>
                                        @for ($i = 1; $i <= 7; $i++)
                                            <th>{{ $i }}</th>
                                        @endfor
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <!-- ROW 1 -->
                                        <tr>
                                            <td>1</td>
                                            <td></td>
                                            <td class="left-align"><strong>Total realisations under fines:</strong></td>
                                            @foreach (['march', 'june', 'september', 'december'] as $month)
                                                @php
                                                    $quarterMonthLimit = $quarterMonthLimits[$month];
                                                    $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
                                                    $q = ${'q' . $qIndex};
                                                    $value = $q["Quarter_ending_{$month}_total_LWF"] ?? null;
                                                    $isFutureQuarter = isset($reportMonth)
                                                        ? ($quarterMonthLimit > $reportMonth)
                                                        : ($currentYear == $reportYear && $quarterMonthLimit > $currentMonth);
                                                @endphp
                                                <td>{{ formatQuarterValue($value, $isFutureQuarter) }}</td>
                                            @endforeach
                                        </tr>

                                        {{-- ROW 2 HEADING --}}
                                        <tr>
                                            <td >2</td>
                                            <td colspan="6" class="left-align">
                                                <strong>Total amount being unpaid accumulations of:</strong>
                                            </td>
                                        </tr>

                                        {{-- ROW 2 DETAILS (I, II, III) --}}
                                        @php
                                            $romanNumbers = ['i' => 'I', 'ii' => 'II', 'iii' => 'III'];
                                        @endphp

                                        @foreach ($unpaidTypes as $sl => $type)
                                            <tr>
                                            <td></td>
                                            <td style="font-weight:bold;">({{ $romanNumbers[$sl] }})</td>
                                            <td style="font-weight:bold;">{{ $type['label'] }}</td>
                                                @foreach (['march', 'june', 'september', 'december'] as $month)
                                                    @php
                                                        $quarterMonthLimit = $quarterMonthLimits[$month];
                                                        $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
                                                        $q = ${'q' . $qIndex};
                                                        $value = $q["Quarter_ending_{$month}_{$type['key']}"] ?? null;

                                                        $isFutureQuarter = isset($reportMonth)
                                                            ? ($quarterMonthLimit > $reportMonth)
                                                            : ($currentYear == $reportYear && $quarterMonthLimit > $currentMonth);
                                                    @endphp
                                                    <td>{{ formatQuarterValue($value, $isFutureQuarter) }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach

                                        <!-- TOTAL OF (1) AND (2) -->
                                        <tr style="font-weight: bold;">
                                            <td colspan="3" class="left-align">Total of (1) and (2)</td>
                                            @foreach (['march', 'june', 'september', 'december'] as $month)
                                                @php
                                                    $quarterMonthLimit = $quarterMonthLimits[$month];
                                                    $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
                                                    $q = ${'q' . $qIndex};
                                                    $isFutureQuarter = isset($reportMonth)
                                                        ? ($quarterMonthLimit > $reportMonth)
                                                        : ($currentYear == $reportYear && $quarterMonthLimit > $currentMonth);

                                                    $total = ($q["Quarter_ending_{$month}_total_LWF"] ?? 0);
                                                    foreach ($unpaidTypes as $type) {
                                                        $key = "Quarter_ending_{$month}_{$type['key']}";
                                                        $total += $q[$key] ?? 0;
                                                    }
                                                @endphp
                                                <td>{{ formatQuarterValue($total, $isFutureQuarter) }}</td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                    <!-- Footer -->
                                        <tfoot>
                                            <tr>
                                            <td colspan="21" style="text-align:right; font-size:12px; padding-top:20px;">
                                                FOR Branch data : Name of the Establishment<br><br>
                                                <b>Authorized Signatory</b>
                                            </td>
                                            </tr>
                                        </tfoot>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

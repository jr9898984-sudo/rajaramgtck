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

$quarterMonthLimits = ['march' => 3, 'june' => 6, 'september' => 9, 'december' => 12];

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
                                table, th, td { border: 1px solid black; border-collapse: collapse; }
                                th, td { padding: 5px; text-align: center; }
                                td.left-align, th.left-align { text-align: left; }
                            </style>

                            <div class="table-responsive">
                                <table style="width: 100%; font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th colspan="6" class="text-center" style="font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    <strong>FORM B</strong><br>
                                                    <span>[See Rule 29]</span><br>
                                                    Register of Fines Realised and Unpaid Accumulations for the Year
                                                    <strong>{{ $reportYear }}</strong>,<br>
                                                    <span>The Karnataka Labour Welfare Fund Rules, 1968</span>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="left-align">Name and Address of the establishment</th>
                                            <td colspan="4" class="left-align">
                                                {{ $detailsData['branch_name'] ?? 'NIL' }},<br>
                                                {{ $detailsData['branch_address'] ?? 'NIL' }}, {{ $detailsData['location_code'] ?? 'NIL' }}<br>
                                                {{ $detailsData['state_name'] ?? 'NIL' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>SL No.</th>
                                            <th class="left-align">Details of fine and unpaid accumulations</th>
                                            <th>Quarter ending 31st March</th>
                                            <th>Quarter ending 30th June</th>
                                            <th>Quarter ending 30th September</th>
                                            <th>Quarter ending 31st December</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        {{-- Row 1: Total realisations under fines --}}
                                        <tr>
                                            <td>1</td>
                                            <td class="left-align"><strong>Total realisations under fines:</strong></td>
                                            @foreach (['march', 'june', 'september', 'december'] as $month)
                                                @php
                                                    $quarterMonthLimit = $quarterMonthLimits[$month];
                                                    $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
                                                    $q = ${'q' . $qIndex};
                                                    $value = $q["Quarter_ending_{$month}_total_LWF"] ?? null;

                                                    if (isset($reportMonth)) {
                                                        $isFutureQuarter = $quarterMonthLimit > $reportMonth;
                                                    } else {
                                                        $isFutureQuarter = $currentYear == $reportYear && $quarterMonthLimit > $currentMonth;
                                                    }
                                                @endphp
                                                <td>{{ formatQuarterValue($value, $isFutureQuarter) }}</td>
                                            @endforeach
                                        </tr>

                                        {{-- Row 2 Heading --}}
                                        <tr>
                                            <td>2</td>
                                            <td class="left-align" colspan="5"><strong>Total amount being unpaid accumulations of</strong></td>
                                        </tr>

                                        {{-- Row 2 Details --}}
                                        @foreach ($unpaidTypes as $sl => $type)
                                            <tr>
                                                <td>{{ $sl }}</td>
                                                <td class="left-align">{{ $type['label'] }}</td>
                                                @foreach (['march', 'june', 'september', 'december'] as $month)
                                                    @php
                                                        $quarterMonthLimit = $quarterMonthLimits[$month];
                                                        $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
                                                        $q = ${'q' . $qIndex};
                                                        $value = $q["Quarter_ending_{$month}_{$type['key']}"] ?? null;

                                                        if (isset($reportMonth)) {
                                                            $isFutureQuarter = $quarterMonthLimit > $reportMonth;
                                                        } else {
                                                            $isFutureQuarter = $currentYear == $reportYear && $quarterMonthLimit > $currentMonth;
                                                        }
                                                    @endphp
                                                    <td>{{ formatQuarterValue($value, $isFutureQuarter) }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach

                                        {{-- Final Row: Total of (1) + (2) --}}
                                        <tr style="font-weight: bold;">
                                            <td colspan="2">Total Of (1) And (2)</td>
                                            @foreach (['march', 'june', 'september', 'december'] as $month)
                                                @php
                                                    $quarterMonthLimit = $quarterMonthLimits[$month];
                                                    $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
                                                    $q = ${'q' . $qIndex};

                                                    if (isset($reportMonth)) {
                                                        $isFutureQuarter = $quarterMonthLimit > $reportMonth;
                                                    } else {
                                                        $isFutureQuarter = $currentYear == $reportYear && $quarterMonthLimit > $currentMonth;
                                                    }

                                                    $total = 0;
                                                    foreach ($unpaidTypes as $type) {
                                                        $key = "Quarter_ending_{$month}_{$type['key']}";
                                                        $total += $q[$key] ?? 0;
                                                    }
                                                    $total += $q["Quarter_ending_{$month}_total_LWF"] ?? 0;
                                                @endphp
                                                <td>{{ formatQuarterValue($total, $isFutureQuarter) }}</td>
                                            @endforeach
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

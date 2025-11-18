@php
use Carbon\Carbon;

$currentYear = Carbon::now()->year;
$currentMonth = Carbon::now()->month;

$reportYear = $year ?? $currentYear;
$reportMonth = isset($month) && is_numeric($month) ? (int) $month : null;

// Quarterly totals
$q1 = $detailsData['quarterly_totals']['q1'] ?? [];
$q2 = $detailsData['quarterly_totals']['q2'] ?? [];
$q3 = $detailsData['quarterly_totals']['q3'] ?? [];
$q4 = $detailsData['quarterly_totals']['q4'] ?? [];

// Month limits for quarters
$quarterMonthLimits = [
    'march'     => 3,
    'june'      => 6,
    'september' => 9,
    'december'  => 12,
];

// Unpaid accumulation types
$unpaidTypes = [
    'i'   => ['label' => 'Basic Wages', 'key' => 'total_basic'],
    'ii'  => ['label' => 'Overtime', 'key' => 'total_OT'],
    'iii' => ['label' => 'Dearness Allowance & Other Allowances', 'key' => 'total_DA_VDA'],
];

// Helper function
function formatQuarterValue($value, $isFutureQuarter)
{
    if (is_null($value) || $value === '') {
        return $isFutureQuarter ? '-' : 'NIL';
    }

    return $value > 0 ? number_format($value, 2) : ($isFutureQuarter ? '-' : 'NIL');
}
@endphp

<style>
  body {
    font-family: Arial, sans-serif;
    font-size: 11px;
    margin: 15px;
  }

  .table-responsive {
    width: 100%;
    overflow-x: auto;
  }

  table {
    width: 95%;
    margin: auto;
    border-collapse: collapse;
    table-layout: fixed;
  }

  th, td {
    border: 1px solid #000;
    padding: 3px 5px;
    vertical-align: middle;
    text-align: center;
    word-wrap: break-word;
  }

  .text-left {
    text-align: left;
  }

  .header-title {
    text-align: center;
    font-weight: bold;
    font-size: 16px;
    line-height: 1.4;
  }

  .sub-header {
    font-size: 12px;
    font-weight: bold;
  }

  .section-title {
    font-weight: bold;
    text-align: left;
  }

  .no-border {
    border: none !important;
  }
</style>

<div class="table-responsive">
  <table>
    <thead>

     <tr>
        <th colspan="7" style="text-align:center; font-size:16px; font-weight:bold;">
          FORM - B<br>
          REGISTER OF FINES  REALISED AND UNPAID ACCUMULATIONS FOR THE YEAR..........<br>
          <span style="font-size:12px; font-weight:bold;">
           [ See Rule 22(b)  of Haryana Labour Welfare Fund Rules, 1966 ]
          </span>
        </th>
      </tr>

      <tr>
        <th colspan="7" class="text-left">Name and Address of the Establishment:</th>
      </tr>

      <tr>   
        <th style="width:5%;">Sl. No.</th>
        <th colspan="2" style="width:30%;">Details of fines and unpaid accumulations</th>
        <th style="width:16%;">Quarter ending<br>31st March</th>
        <th style="width:16%;">Quarter ending<br>30th June</th>
        <th style="width:16%;">Quarter ending<br>30th September</th>
        <th style="width:16%;">Quarter ending<br>31st December</th>
      </tr>

     <tr>
      <th  style="width:5%;">1</th>
       <th colspan="2" style="width:30%;">2</th>
      <th  style="width:16%;">3</th>
      <th  style="width:16%;">4</th>
      <th  style="width:16%;">5</th>
      <th  style="width:16%;">6</th>

     </tr>
    </thead>

    <tbody>
      {{-- (1) Fines --}}
      <tr>
        <td>1</td>
        <td colspan="2" style="width:30%;" class="text-left ">Total realisations under fines</td>
        @foreach (['march', 'june', 'september', 'december'] as $month)
          @php
              $limit = $quarterMonthLimits[$month];
              $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
              $q = ${'q' . $qIndex};
              $value = $q["Quarter_ending_{$month}_total_LWF"] ?? null;
              $isFuture = isset($reportMonth)
                  ? ($limit > $reportMonth)
                  : ($currentYear == $reportYear && $limit > $currentMonth);
          @endphp
          <td>{{ formatQuarterValue($value, $isFuture) }}</td>
        @endforeach
      </tr>

      {{-- (2) Unpaid Accumulations --}}
      <tr>
        <td rowspan="4" style="text-align: center; vertical-align: top;">2</td>
        <td colspan="6" class="text-left section-title">
          Total amount being unpaid accumulations of:
        </td>
      </tr>

      @php $roman = ['i'=>'I','ii'=>'II','iii'=>'III']; @endphp
      @foreach ($unpaidTypes as $sl => $type)
        <tr>
          <td class="text-center">({{ $roman[$sl] }})</td>
          <td class="text-left">{{ $type['label'] }}</td>
          @foreach (['march', 'june', 'september', 'december'] as $month)
            @php
                $limit = $quarterMonthLimits[$month];
                $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
                $q = ${'q' . $qIndex};
                $value = $q["Quarter_ending_{$month}_{$type['key']}"] ?? null;
                $isFuture = isset($reportMonth)
                    ? ($limit > $reportMonth)
                    : ($currentYear == $reportYear && $limit > $currentMonth);
            @endphp
            <td>{{ formatQuarterValue($value, $isFuture) }}</td>
          @endforeach
        </tr>
      @endforeach

      {{-- Total (1)+(2) --}}
      <tr style="font-weight:bold;">
        <td colspan="3" class="text-center">Total of (1),(2)</td>
        @foreach (['march', 'june', 'september', 'december'] as $month)
          @php
              $limit = $quarterMonthLimits[$month];
              $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
              $q = ${'q' . $qIndex};
              $isFuture = isset($reportMonth)
                  ? ($limit > $reportMonth)
                  : ($currentYear == $reportYear && $limit > $currentMonth);

              $total = ($q["Quarter_ending_{$month}_total_LWF"] ?? 0);
              foreach ($unpaidTypes as $type) {
                  $key = "Quarter_ending_{$month}_{$type['key']}";
                  $total += $q[$key] ?? 0;
              }
          @endphp
          <td>{{ formatQuarterValue($total, $isFuture) }}</td>
        @endforeach
      </tr>
    </tbody>
  </table>
</div>

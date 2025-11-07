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

// Helper function for display
function formatQuarterValue($value, $isFutureQuarter)
{
    if (is_null($value) || $value === '') {
        return $isFutureQuarter ? '-' : 'NIL';
    }

    if ($value > 0) {
        return number_format($value, 2);
    }

    return $isFutureQuarter ? '-' : 'NIL';
}
@endphp

<style>
  body {
    font-family: Arial, sans-serif;
    font-size: 12px;
  }

  .table-responsive {
    overflow-x: auto;
    width: 100%;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  table, th, td {
    border: 1px solid black;
  }

  th, td {
    padding: 5px;
    vertical-align: middle;
    text-align: center;  /* ✅ Center align all cell content */
  }

  .text-left {
    text-align: left;
  }

  .header-title {
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    line-height: 1.5;
  }

  .note-section {
    font-weight: bold;
    text-align: left;
  }

  .signature {
    text-align: right;
    font-weight: bold;
    font-size: 14px;
  }

  .no-border {
    border: none;
  }
</style>


<div class="table-responsive">
  <table>
    <thead>
      <tr>
        <th colspan="7" style="text-align:center; font-size:18px; font-weight:bold;">
          FORM - E<br>
          REGISTER OF WAGES<br>
          <span style="font-size:13px; font-weight:bold;">
            [See Rule 4(1)(b) – Andhra Pradesh Labour Welfare Fund Rules, 1988]
          </span>
        </th>
      </tr>

      <tr>
        <th colspan="3" class="text-left">Name and Address of the Establishment</th>
        <th colspan="4" class="text-left"></th>
      </tr>

      <tr>
        <th>Sl. No.</th>
        <th colspan="2" class="text-left">Details of fines and unpaid accumulations</th>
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
      {{-- Row 1: Fines --}}
      <tr>
        <td>1</td>
        <td></td>
        <td class="text-left">Total realisations under fines</td>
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
          <td class="text-center">{{ formatQuarterValue($value, $isFutureQuarter) }}</td>
        @endforeach
      </tr>

      {{-- Row 2 Heading --}}
      <tr>
        <td>2</td>
        <td colspan="6" class="text-left">Total amount being unpaid accumulations of:</td>
      </tr>

      {{-- Row 2 Details --}}
      @php $romanNumbers = ['i' => 'I', 'ii' => 'II', 'iii' => 'III']; @endphp
      @foreach ($unpaidTypes as $sl => $type)
        <tr>
          <td></td>
          <td class="text-left">({{ $romanNumbers[$sl] }})</td>
          <td class="text-left">{{ $type['label'] }}</td>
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
            <td class="text-center">{{ formatQuarterValue($value, $isFutureQuarter) }}</td>
          @endforeach
        </tr>
      @endforeach

      {{-- Total of (1) and (2) --}}
      <tr>
        <td colspan="3" class="text-center" style="font-weight:bold;">Total of (1) and (2)</td>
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
          <td class="text-center">{{ formatQuarterValue($total, $isFutureQuarter) }}</td>
        @endforeach
      </tr>
    </tbody>
  </table>
</div>

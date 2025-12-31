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
.table-responsive { width: 100%; overflow-x: auto; }
table { width: 95%; margin: auto; border-collapse: collapse; table-layout: fixed; }
th, td { border: 1px solid #000; padding: 3px 5px; vertical-align: middle; text-align: center; word-wrap: break-word; }
.text-left { text-align: left; }
.header-title { text-align: center; font-weight: bold; font-size: 16px; line-height: 1.4; }
.sub-header { font-size: 12px; font-weight: bold; }
.section-title { font-weight: bold; text-align: left; }
.no-border { border: none !important; }
</style>

<div class="table-responsive">
  <table>
    <thead>
      <!-- Header with year -->
      <tr>
     <th colspan="7" class="header-title">
          FORM - B <br>REGISTER OF FINES REALISED AND UNPAID ACCUMULATIONS FOR THE YEAR {{ $year }} <br>

          @if(isset($stwa->form_name) && !empty($stwa->form_name) && is_string($stwa->form_name))
              {!! $stwa->form_name !!}
          @else
              NIL
          @endif
      </th>


      </tr>

      <!-- Establishment info -->
      <tr>
        <th colspan="7" class="text-left" style="font-weight: normal;">
        <strong>Name and Address of the Establishment:</strong>

        @if(isset($details[0]) && !empty($details[0]))

            {{ (isset($details[0]['branch_name']) && !empty($details[0]['branch_name'])) ? $details[0]['branch_name'] : 'NIL' }},
            {{ (isset($details[0]['branch_address']) && !empty($details[0]['branch_address'])) ? $details[0]['branch_address'] : 'NIL' }} -
            {{ (isset($details[0]['location_code']) && !empty($details[0]['location_code'])) ? $details[0]['location_code'] : 'NIL' }},
            {{ (isset($details[0]['state_name']) && !empty($details[0]['state_name'])) ? $details[0]['state_name'] : 'NIL' }}

        @elseif(isset($detailsData) && !empty($detailsData))

            {{ (isset($detailsData['branch_name']) && !empty($detailsData['branch_name'])) ? $detailsData['branch_name'] : 'NIL' }},
            {{ (isset($detailsData['branch_address']) && !empty($detailsData['branch_address'])) ? $detailsData['branch_address'] : 'NIL' }},
            {{ (isset($detailsData['location_code']) && !empty($detailsData['location_code'])) ? $detailsData['location_code'] : 'NIL' }}
            {{ (isset($detailsData['state_name']) && !empty($detailsData['state_name'])) ? $detailsData['state_name'] : 'NIL' }}

        @else
            NIL
        @endif
    </th>

  </tr>



      <!-- Table headings -->
      <tr>
        <th style="width:5%;">Sl. No.</th>
        <th colspan="2" style="width:30%;">Details of fines and unpaid accumulations</th>
        <th style="width:16%;">Quarter ending 31st March</th>
        <th style="width:16%;">Quarter ending 30th June</th>
        <th style="width:16%;">Quarter ending 30th September</th>
        <th style="width:16%;">Quarter ending 31st December</th>
      </tr>

      <tr>
        <th>1</th>
        <th colspan="2">2</th>
        <th>3</th>
        <th>4</th>
        <th>5</th>
        <th>6</th>
      </tr>
    </thead>

    <tbody>
      {{-- (1) Fines --}}
      <tr>
        <td>1</td>
        <td colspan="2" class="text-left">Total realisations under fines</td>
        @foreach (['march', 'june', 'september', 'december'] as $month)
          @php
            $limit = $quarterMonthLimits[$month];
            $qIndex = array_search($month, array_keys($quarterMonthLimits)) + 1;
            $q = ${'q'.$qIndex};
            $value = $q["Quarter_ending_{$month}_total_LWF"] ?? null;
            $isFuture = isset($reportMonth) ? ($limit > $reportMonth) : ($currentYear == $reportYear && $limit > $currentMonth);
          @endphp
          <td>{{ formatQuarterValue($value, $isFuture) }}</td>
        @endforeach
      </tr>

      {{-- (2) Unpaid Accumulations --}}
      <tr>
        <td rowspan="4" class="text-center" style="vertical-align: top;">2</td>
        <td colspan="6" class="text-left section-title">Total amount being unpaid accumulations of:</td>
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
              $q = ${'q'.$qIndex};
              $value = $q["Quarter_ending_{$month}_{$type['key']}"] ?? null;
              $isFuture = isset($reportMonth) ? ($limit > $reportMonth) : ($currentYear == $reportYear && $limit > $currentMonth);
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
            $q = ${'q'.$qIndex};
            $isFuture = isset($reportMonth) ? ($limit > $reportMonth) : ($currentYear == $reportYear && $limit > $currentMonth);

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

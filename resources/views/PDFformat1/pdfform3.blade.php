<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th colspan="7" class="text-center" style="font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                <div style="display: inline-block;">
                                                    <strong>FORM B</strong><br>
                                                    <span>[See Rule 29]</span><br>
                                                    Register of Fines Realised and Unpaid Accumulations for the Year
                                                    <strong>{{ $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->year : 'NIL' }}</strong>,<br>
                                                    <span>The Karnataka Labour Welfare Fund Rules, 1968</span>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td colspan="4">Name and address of the Establishment</td>
                                            <th colspan="3" style="text-align: left;">
                                                @php
                                                    $firstDetail = isset($payRegisterDetails[0]) ? $payRegisterDetails[0] : null;
                                                @endphp
                                                {{ isset($firstDetail->company_name) ? $firstDetail->company_name : 'NIL' }},<br>
                                                {{ isset($firstDetail->branch_address) ? $firstDetail->branch_address : 'NIL' }} -
                                                {{ isset($firstDetail->location_code) ? $firstDetail->location_code : 'NIL' }}<br>
                                                {{ isset($firstDetail->state_name) ? $firstDetail->state_name : 'NIL' }}
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="center-align">S.No</td>
                                            <td colspan="2" class="center-align">Details of fine and unpaid accumulations</td>
                                            <td class="center-align">Quarter ending 31st March</td>
                                            <td class="center-align">Quarter ending 30th June</td>
                                            <td class="center-align">Quarter ending 30th September</td>
                                            <td class="center-align">Quarter ending 31st December</td>
                                        </tr>
                                        <tr style="text-align: center;">
                                            @foreach ([1, ['colspan' => 2, 'value' => 2], 3, 4, 5, 6] as $cell)
                                                @if (is_array($cell))
                                                    <td colspan="{{ $cell['colspan'] }}">{{ $cell['value'] }}</td>
                                                @else
                                                    <td>{{ $cell }}</td>
                                                @endif
                                            @endforeach
                                        </tr>
                                        <!-- Fines and unpaid accumulations -->
                                        @php
                                        $currentMonth = $current_month ?? date('n');
                                        $currentYear = $current_year ?? date('Y');
                                        $currentQuarter = ceil($currentMonth / 3);
                                        @endphp

                                        <tr style="text-align: center;">
                                            <td>1</td>
                                            <td colspan="2" style="text-align: left;">Total realisations under fines</td>
                                            <td> @if($currentMonth >= 3 ){{ isset($totals['Quarter_ending_march_LWF']) && $totals['Quarter_ending_march_LWF'] != 0 ? number_format((float)$totals['Quarter_ending_march_LWF'], 2) : 'NIL' }} @else - @endif </td>
                                            <td>@if($currentMonth >= 6){{ isset($totals['Quarter_ending_june_LWF']) && $totals['Quarter_ending_june_LWF'] != 0 ? number_format((float)$totals['Quarter_ending_june_LWF'], 2) : 'NIL' }} @else - @endif </td>
                                            <td>@if($currentMonth >= 9){{ isset($totals['Quarter_ending_september_LWF']) && $totals['Quarter_ending_september_LWF'] != 0 ? number_format((float)$totals['Quarter_ending_september_LWF'], 2) : 'NIL' }} @else - @endif </td>
                                            <td>@if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_LWF']) && $totals['Quarter_ending_december_LWF'] != 0 ? number_format((float)$totals['Quarter_ending_december_LWF'], 2) : 'NIL' }} @else - @endif</td>
                                        </tr>

                                        <tr style="text-align: center;">
                                            <td rowspan="4">2</td>
                                            <td colspan="6" style="text-align: left;">Total amount becoming "Unpaid accumulations" of</td>
                                        </tr>

                                        <tr style="text-align: center;">
                                            <td>(i)</td>
                                            <td style="text-align: left;">Basic Wages</td>
                                            <td> @if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_total_basic']) && $totals['Quarter_ending_march_total_basic'] != 0 ? number_format($totals['Quarter_ending_march_total_basic'], 2) : 'NIL' }} @else -@endif</td>
                                            <td> @if($currentMonth >= 6) {{ isset($totals['Quarter_ending_june_total_basic']) && $totals['Quarter_ending_june_total_basic'] != 0 ? number_format($totals['Quarter_ending_june_total_basic'], 2) : 'NIL' }}@else - @endif </td>
                                            <td> @if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_total_basic']) && $totals['Quarter_ending_september_total_basic'] != 0 ? number_format($totals['Quarter_ending_september_total_basic'], 2) : 'NIL' }} @else - @endif</td>
                                            <td> @if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_total_basic']) && $totals['Quarter_ending_december_total_basic'] != 0 ? number_format($totals['Quarter_ending_december_total_basic'], 2) : 'NIL' }} @else - @endif
                                            </td>
                                        </tr>

                                        <tr style="text-align: center;">
                                            <td>(ii)</td>
                                            <td style="text-align: left;">Overtime</td>
                                            <td>@if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_OT']) && $totals['Quarter_ending_march_OT'] != 0 ? number_format($totals['Quarter_ending_march_OT'], 2) : 'NIL' }} @else - @endif
                                            </td>
                                            <td>@if($currentMonth >= 6){{ isset($totals['Quarter_ending_june_OT']) && $totals['Quarter_ending_june_OT'] != 0 ? number_format($totals['Quarter_ending_june_OT'], 2) : 'NIL' }} @else - @endif</td>
                                            <td>@if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_OT']) && $totals['Quarter_ending_september_OT'] != 0 ? number_format($totals['Quarter_ending_september_OT'], 2) : 'NIL' }} @else -@endif
                                            </td>
                                            <td>@if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_OT']) && $totals['Quarter_ending_december_OT'] != 0 ? number_format($totals['Quarter_ending_december_OT'], 2) : 'NIL' }}  @else- @endif
                                            </td>
                                        </tr>

                                        <tr style="text-align: center;">
                                            <td>(iii)</td>
                                            <td style="text-align: left;">Dearness allowance and other allowances</td>
                                            <td>@if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_DA_VDA']) && $totals['Quarter_ending_march_DA_VDA'] != 0 ? number_format($totals['Quarter_ending_march_DA_VDA'], 2) : 'NIL' }}@else -
                                                @endif
                                            </td>
                                            <td> @if($currentMonth >= 6){{ isset($totals['Quarter_ending_june_DA_VDA']) && $totals['Quarter_ending_june_DA_VDA'] != 0 ? number_format($totals['Quarter_ending_june_DA_VDA'], 2) : 'NIL' }}@else -
                                                @endif
                                            </td>
                                            <td>@if($currentMonth >= 9){{ isset($totals['Quarter_ending_september_DA_VDA']) && $totals['Quarter_ending_september_DA_VDA'] != 0 ? number_format($totals['Quarter_ending_september_DA_VDA'], 2) : 'NIL' }}@else -
                                                @endif
                                            </td>
                                            <td>@if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_DA_VDA']) && $totals['Quarter_ending_december_DA_VDA'] != 0 ? number_format($totals['Quarter_ending_december_DA_VDA'], 2) : 'NIL' }} @else -@endif
                                            </td>
                                        </tr>

                                        <tr style="text-align: center;">
                                            <td colspan="3">Total of (1) and (2)</td>
                                            <td>
                                                @if($currentMonth >= 3)
                                                    {{ (isset($totals['Quarter_ending_march_total_basic'], $totals['Quarter_ending_march_OT'], $totals['Quarter_ending_march_DA_VDA']) && 
                                                    ($totals['Quarter_ending_march_total_basic'] || $totals['Quarter_ending_march_OT'] || $totals['Quarter_ending_march_DA_VDA'])) 
                                                    ? number_format($totals['Quarter_ending_march_total_basic'] + $totals['Quarter_ending_march_OT'] + $totals['Quarter_ending_march_DA_VDA'], 2) 
                                                    : 'NIL' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($currentMonth >= 6)
                                                    {{ (isset($totals['Quarter_ending_june_total_basic'], $totals['Quarter_ending_june_OT'], $totals['Quarter_ending_june_DA_VDA']) && 
                                                    ($totals['Quarter_ending_june_total_basic'] || $totals['Quarter_ending_june_OT'] || $totals['Quarter_ending_june_DA_VDA'])) 
                                                    ? number_format($totals['Quarter_ending_june_total_basic'] + $totals['Quarter_ending_june_OT'] + $totals['Quarter_ending_june_DA_VDA'], 2) 
                                                    : 'NIL' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($currentMonth >= 9)
                                                    {{ (isset($totals['Quarter_ending_september_total_basic'], $totals['Quarter_ending_september_OT'], $totals['Quarter_ending_september_DA_VDA']) && 
                                                    ($totals['Quarter_ending_september_total_basic'] || $totals['Quarter_ending_september_OT'] || $totals['Quarter_ending_september_DA_VDA'])) 
                                                    ? number_format($totals['Quarter_ending_september_total_basic'] + $totals['Quarter_ending_september_OT'] + $totals['Quarter_ending_september_DA_VDA'], 2) 
                                                    : 'NIL' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($currentMonth >= 12)
                                                    {{ (isset($totals['Quarter_ending_december_total_basic'], $totals['Quarter_ending_december_OT'], $totals['Quarter_ending_december_DA_VDA']) && 
                                                    ($totals['Quarter_ending_december_total_basic'] || $totals['Quarter_ending_december_OT'] || $totals['Quarter_ending_december_DA_VDA'])) 
                                                    ? number_format($totals['Quarter_ending_december_total_basic'] + $totals['Quarter_ending_december_OT'] + $totals['Quarter_ending_december_DA_VDA'], 2) 
                                                    : 'NIL' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                            <!-- End Wage Register Table -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

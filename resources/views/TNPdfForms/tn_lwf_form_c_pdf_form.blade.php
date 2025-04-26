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
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%; font-size: 12px;">
                                <thead>
                                    <tr>
                                    <th colspan="6" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                    FORM " C "<br>&nbsp;(See rule 29)
                                    <br>
                                    Register of fines and unpaid accumulations for the year 2023
                                    <br>
                                    <span style="font-weight: normal; font-size: 14px; font-weight: bold;">

                                    Tamilnadu Labour Welfare Fund Act, 1972 and Rules, 1973
                                    </th>
                            </span>
                                    </tr>
                                  
                                    <tr>
                                            <th colspan="3" style="text-align: left;">Name and Address of the establishment</th>
                                            <td colspan="3" style="text-align: left;">
                                                {{ isset($payRegisterDetails) && $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->company_name : 'NIL' }},
                                                <br>
                                                {{ isset($payRegisterDetails) && $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->branch_address : 'NIL' }} -
                                                {{ isset($payRegisterDetails) && $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->location_code : 'NIL' }}
                                                <br>
                                                {{ isset($payRegisterDetails) && $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->state_name : 'NIL' }}
                                            </td>
                                        </tr>

                                
                                                <tr style="text-align: center;">
                                                <th colspan="1">SL No.</th>
                                                <th colspan="1">Details of fine and unpaid accumulations</th>
                                                <th>Quarter ending 31st March</th>
                                                <th>Quarter ending 30th June</th>
                                                <th>Quarter ending 30th September</th>
                                                <th>Quarter ending 31st December</th>
                                               
                                            </tr>
                                            <tr style="text-align: center;">
                                                @for ($i = 1; $i <= 6; $i++)
                                                    <td>{{ $i }}</td>
                                                @endfor
                                            </tr>
                                            @php
                                                $currentMonth = date('n'); // 1 to 12
                                                $currentYear = date('Y');  // 2025, etc.
                                            @endphp
                                            <tr style="text-align: center;">
                                                <th colspan="1">1</th>
                                                <th style="text-align: left;">Total realisations under fines:</th>
                                                <td> {{ isset($totals['Quarter_ending_march_LWF']) && $totals['Quarter_ending_march_LWF'] != 0 ? number_format((float)$totals['Quarter_ending_march_LWF'], 2) : 'NIL' }}
                                                </td>
                                                <td>@if($currentMonth >= 6){{ isset($totals['Quarter_ending_june_LWF']) && $totals['Quarter_ending_june_LWF'] != 0 ? number_format((float)$totals['Quarter_ending_june_LWF'], 2) : 'NIL' }} @else - @endif </td>
                                                <td>@if($currentMonth >= 9){{ isset($totals['Quarter_ending_september_LWF']) && $totals['Quarter_ending_september_LWF'] != 0 ? number_format((float)$totals['Quarter_ending_september_LWF'], 2) : 'NIL' }} @else - @endif </td>
                                                <td>@if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_LWF']) && $totals['Quarter_ending_december_LWF'] != 0 ? number_format((float)$totals['Quarter_ending_december_LWF'], 2) : 'NIL' }} @else - @endif</td>
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">2</th>
                                                <th  colspan="5" style="text-align: left;">Total amount being unpaid accumulations of </th>
                                              
                                               
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">i</th>
                                                <th style="text-align: left;">Basic Wages</th>
                                                    <td> @if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_total_basic']) && $totals['Quarter_ending_march_total_basic'] != 0 ? number_format($totals['Quarter_ending_march_total_basic'], 2) : 'NIL' }} @else -@endif</td>
                                                    <td> @if($currentMonth >= 6) {{ isset($totals['Quarter_ending_june_total_basic']) && $totals['Quarter_ending_june_total_basic'] != 0 ? number_format($totals['Quarter_ending_june_total_basic'], 2) : 'NIL' }}@else - @endif </td>
                                                    <td> @if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_total_basic']) && $totals['Quarter_ending_september_total_basic'] != 0 ? number_format($totals['Quarter_ending_september_total_basic'], 2) : 'NIL' }} @else - @endif</td>
                                                    <td> @if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_total_basic']) && $totals['Quarter_ending_december_total_basic'] != 0 ? number_format($totals['Quarter_ending_december_total_basic'], 2) : 'NIL' }} @else - @endif
                                                    </td>
                                               
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">ii</th>
                                                <th style="text-align: left;">Overtime</th>
                                                <td>@if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_OT']) && $totals['Quarter_ending_march_OT'] != 0 ? number_format($totals['Quarter_ending_march_OT'], 2) : 'NIL' }} @else - @endif
                                                    </td>
                                                    <td>@if($currentMonth >= 6){{ isset($totals['Quarter_ending_june_OT']) && $totals['Quarter_ending_june_OT'] != 0 ? number_format($totals['Quarter_ending_june_OT'], 2) : 'NIL' }} @else - @endif</td>
                                                    <td>@if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_OT']) && $totals['Quarter_ending_september_OT'] != 0 ? number_format($totals['Quarter_ending_september_OT'], 2) : 'NIL' }} @else -@endif
                                                    </td>
                                                    <td>@if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_OT']) && $totals['Quarter_ending_december_OT'] != 0 ? number_format($totals['Quarter_ending_december_OT'], 2) : 'NIL' }}  @else- @endif
                                                    </td>
                                            
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">iii</th>
                                                <th style="text-align: left;">Dearness Allowance &
                                                Other Allowances</th>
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
                                                <th colspan="1">iv</th>
                                                <th style="text-align: left;">Bonus </th>
                                                <td>@if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_bonus']) && $totals['Quarter_ending_march_bonus'] != 0 ? number_format($totals['Quarter_ending_march_bonus'], 2) : 'NIL' }}@else -
                                                @endif
                                            </td>
                                            <td> @if($currentMonth >= 6){{ isset($totals['Quarter_ending_june_bonus']) && $totals['Quarter_ending_june_bonus'] != 0 ? number_format($totals['Quarter_ending_june_bonus'], 2) : 'NIL' }}@else -
                                                @endif
                                            </td>
                                            <td>@if($currentMonth >= 9){{ isset($totals['Quarter_ending_september_bonus']) && $totals['Quarter_ending_september_bonus'] != 0 ? number_format($totals['Quarter_ending_september_bonus'], 2) : 'NIL' }}@else -
                                                @endif
                                            </td>
                                            <td>@if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_bonus']) && $totals['Quarter_ending_december_bonus'] != 0 ? number_format($totals['Quarter_ending_december_bonus'], 2) : 'NIL' }} @else -@endif
                                            </td>
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">v</th>
                                                <th style="text-align: left;">Gratuity</th>
                                               
                                                    <td> @if($currentMonth >= 3) {{ isset($totals['Quarter_ending_marchtotal_gratuity']) && $totals['Quarter_ending_marchtotal_gratuity'] != 0 ? number_format($totals['Quarter_ending_marchtotal_gratuity'], 2) : 'NIL' }} @else -@endif</td>
                                                    <td> @if($currentMonth >= 6) {{ isset($totals['Quarter_ending_june_gratuity']) && $totals['Quarter_ending_june_gratuity'] != 0 ? number_format($totals['Quarter_ending_june_gratuity'], 2) : 'NIL' }}@else - @endif </td>
                                                    <td> @if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_gratuity']) && $totals['Quarter_ending_september_gratuity'] != 0 ? number_format($totals['Quarter_ending_september_gratuity'], 2) : 'NIL' }} @else - @endif</td>
                                                    <td> @if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_gratuity']) && $totals['Quarter_ending_december_gratuity'] != 0 ? number_format($totals['Quarter_ending_december_gratuity'], 2) : 'NIL' }} @else - @endif
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">vi</th>
                                                <th style="text-align: left;">Any other item of unpaid
                                                accumulations.
                                                </th>
                                    
                                                    <td> @if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_unpaid_accumulations']) && $totals['Quarter_ending_march_unpaid_accumulations'] != 0 ? number_format($totals['Quarter_ending_march_unpaid_accumulations'], 2) : 'NIL' }} @else -@endif</td>
                                                    <td> @if($currentMonth >= 6) {{ isset($totals['Quarter_ending_june_unpaid_accumulations']) && $totals['Quarter_ending_june_unpaid_accumulations'] != 0 ? number_format($totals['Quarter_ending_june_unpaid_accumulations'], 2) : 'NIL' }}@else - @endif </td>
                                                    <td> @if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_unpaid_accumulations']) && $totals['Quarter_ending_september_unpaid_accumulations'] != 0 ? number_format($totals['Quarter_ending_september_unpaid_accumulations'], 2) : 'NIL' }} @else - @endif</td>
                                                    <td> @if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_unpaid_accumulations']) && $totals['Quarter_ending_december_unpaid_accumulations'] != 0 ? number_format($totals['Quarter_ending_december_unpaid_accumulations'], 2) : 'NIL' }} @else - @endif
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">3</th>
                                                <th style="text-align: left;">Deductions under Standing Orders</th>
                                                <td> @if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_standard_order']) && $totals['Quarter_ending_march_standard_order'] != 0 ? number_format($totals['Quarter_ending_march_standard_order'], 2) : 'NIL' }} @else -@endif</td>
                                                    <td> @if($currentMonth >= 6) {{ isset($totals['Quarter_ending_june_standard_order']) && $totals['Quarter_ending_june_standard_order'] != 0 ? number_format($totals['Quarter_ending_june_standard_order'], 2) : 'NIL' }}@else - @endif </td>
                                                    <td> @if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_standard_order']) && $totals['Quarter_ending_september_standard_order'] != 0 ? number_format($totals['Quarter_ending_september_standard_order'], 2) : 'NIL' }} @else - @endif</td>
                                                    <td> @if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_standard_order']) && $totals['Quarter_ending_december_standard_order'] != 0 ? number_format($totals['Quarter_ending_december_standard_order'], 2) : 'NIL' }} @else - @endif
                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">4</th>
                                                <th style="text-align: left;">Deductions under Payment of
                                                Wages Act</th>
                                                <td> @if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_deduction_wages']) && $totals['Quarter_ending_march_deduction_wages'] != 0 ? number_format($totals['Quarter_ending_mQuarter_ending_march_deduction_wagesarch_standard_order'], 2) : 'NIL' }} @else -@endif</td>
                                                    <td> @if($currentMonth >= 6) {{ isset($totals['Quarter_ending_june_deduction_wages']) && $totals['Quarter_ending_june_deduction_wages'] != 0 ? number_format($totals['Quarter_ending_june_deduction_wages'], 2) : 'NIL' }}@else - @endif </td>
                                                    <td> @if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_deduction_wages']) && $totals['Quarter_ending_september_deduction_wages'] != 0 ? number_format($totals['Quarter_ending_september_deduction_wages'], 2) : 'NIL' }} @else - @endif</td>
                                                    <td> @if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_deduction_wages']) && $totals['Quarter_ending_december_deduction_wages'] != 0 ? number_format($totals['Quarter_ending_december_deduction_wages'], 2) : 'NIL' }} @else - @endif
                                            </tr>

                                            <tr style="text-align: center;">
                                                <th colspan="2" >Total</th>
                                                        <td> @if($currentMonth >= 3) {{ isset($totals['Quarter_ending_march_total']) && $totals['Quarter_ending_march_total'] != 0 ? number_format($totals['Quarter_ending_march_total'], 2) : 'NIL' }} @else -@endif</td>
                                                    <td> @if($currentMonth >= 6) {{ isset($totals['Quarter_ending_june_total']) && $totals['Quarter_ending_june_total'] != 0 ? number_format($totals['Quarter_ending_june_total'], 2) : 'NIL' }}@else - @endif </td>
                                                    <td> @if($currentMonth >= 9) {{ isset($totals['Quarter_ending_september_total']) && $totals['Quarter_ending_september_total'] != 0 ? number_format($totals['Quarter_ending_september_total'], 2) : 'NIL' }} @else - @endif</td>
                                                    <td> @if($currentMonth >= 12) {{ isset($totals['Quarter_ending_december_total']) && $totals['Quarter_ending_december_total'] != 0 ? number_format($totals['Quarter_ending_december_total'], 2) : 'NIL' }} @else - @endif                                 
                                                        
                                            </tr>   
                                </thead>                  
                            </table>



                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div> <!-- Column -->
            </div> <!-- Row -->
        </div> <!-- Container -->
    </div> <!-- Content Page -->
</div> <!-- Wrapper -->


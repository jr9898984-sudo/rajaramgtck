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
                                            <th colspan="3">
                                                {{ $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->company_name : 'NIL' }},<br>
                                                {{ $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->branch_address : 'NIL' }} - 
                                                {{ $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->location_code : 'NIL' }}<br>
                                                {{ $payRegisterDetails->isNotEmpty() ? $payRegisterDetails->first()->state_name : 'NIL' }}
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
                                        <tr class="center-align">
                                            <td>1</td>
                                            <td colspan="2">2</td>
                                            <td>3</td>
                                            <td>4</td>
                                            <td>5</td>
                                            <td>6</td>
                                        </tr>

                                        <!-- Fines and unpaid accumulations -->
                                        <tr class="center-align">
                                            <td>1</td>
                                            <td colspan="2" class="text-left">Total realisations under fines</td>
                                            <td>{{ isset($totals['Quarter_ending_march_LWF']) ? number_format($totals['Quarter_ending_march_LWF'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_june_LWF']) ? number_format($totals['Quarter_ending_june_LWF'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_september_LWF']) ? number_format($totals['Quarter_ending_september_LWF'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_december_LWF']) ? number_format($totals['Quarter_ending_december_LWF'], 2) : 'NIL' }}</td>
                                        </tr>

                                        <tr class="center-align">
                                            <td rowspan="4">2</td>
                                            <td colspan="2" class="text-left">Total amount becoming "Unpaid accumulations" of</td>
                                            <td colspan="1">NIL</td>
                                            <td colspan="1">NIL</td>
                                            <td colspan="1">NIL</td>
                                            <td colspan="1">NIL</td>
                                        </tr>
                                        <tr class="center-align">
                                            <td>(i)</td>
                                            <td class="text-left">Basic Wages</td>
                                            <td>{{ isset($totals['Quarter_ending_march_total_basic']) ? number_format($totals['Quarter_ending_march_total_basic'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_june_total_basic']) ? number_format($totals['Quarter_ending_june_total_basic'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_september_total_basic']) ? number_format($totals['Quarter_ending_september_total_basic'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_december_total_basic']) ? number_format($totals['Quarter_ending_december_total_basic'], 2) : 'NIL' }}</td>
                                        </tr>
                                        <tr class="center-align">
                                            <td>(ii)</td>
                                            <td class="text-left">Overtime</td>
                                            <td>{{ isset($totals['Quarter_ending_march_OT']) ? number_format($totals['Quarter_ending_march_OT'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_june_OT']) ? number_format($totals['Quarter_ending_june_OT'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_september_OT']) ? number_format($totals['Quarter_ending_september_OT'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_december_OT']) ? number_format($totals['Quarter_ending_december_OT'], 2) : 'NIL' }}</td>
                                        </tr>
                                        <tr class="center-align">
                                            <td>(iii)</td>
                                            <td class="text-left">Dearness allowance and other allowances</td>
                                            <td>{{ isset($totals['Quarter_ending_march_DA_VDA']) ? number_format($totals['Quarter_ending_march_DA_VDA'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_june_DA_VDA']) ? number_format($totals['Quarter_ending_june_DA_VDA'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_september_DA_VDA']) ? number_format($totals['Quarter_ending_september_DA_VDA'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_december_DA_VDA']) ? number_format($totals['Quarter_ending_december_DA_VDA'], 2) : 'NIL' }}</td>
                                        </tr>

                                        <tr class="center-align">
                                            <td colspan="3">Total of (1) and (2)</td>
                                            <td>{{ isset($totals['Quarter_ending_march_total_basic']) && isset($totals['Quarter_ending_march_OT']) && isset($totals['Quarter_ending_march_DA_VDA']) ? number_format($totals['Quarter_ending_march_total_basic'] + $totals['Quarter_ending_march_OT'] + $totals['Quarter_ending_march_DA_VDA'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_june_total_basic']) && isset($totals['Quarter_ending_june_OT']) && isset($totals['Quarter_ending_june_DA_VDA']) ? number_format($totals['Quarter_ending_june_total_basic'] + $totals['Quarter_ending_june_OT'] + $totals['Quarter_ending_june_DA_VDA'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_september_total_basic']) && isset($totals['Quarter_ending_september_OT']) && isset($totals['Quarter_ending_september_DA_VDA']) ? number_format($totals['Quarter_ending_september_total_basic'] + $totals['Quarter_ending_september_OT'] + $totals['Quarter_ending_september_DA_VDA'], 2) : 'NIL' }}</td>
                                            <td>{{ isset($totals['Quarter_ending_december_total_basic']) && isset($totals['Quarter_ending_december_OT']) && isset($totals['Quarter_ending_december_DA_VDA']) ? number_format($totals['Quarter_ending_december_total_basic'] + $totals['Quarter_ending_december_OT'] + $totals['Quarter_ending_december_DA_VDA'], 2) : 'NIL' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div> <!-- Column -->
            </div> <!-- Row -->
        </div> <!-- Container -->
    </div> <!-- Content Page -->
</div> <!-- Wrapper -->

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table border="1" style="border: 1px solid black; border-collapse: collapse; width: 100%; text-align: center; font-size: 14px;">
                                    <thead>
                                        <tr>
                                            <th colspan="12" style="font-weight: bold; font-size: 18px; padding: 10px;">
                                                FORM 'D'<br>
                                                REGISTER OF WAGES OF EMPLOYEES<br>
                                                <span style="font-size: 14px;">
                                                    [ See Rule 5 of the Punjab Shops and Commercial Establishments Rules, 1958 ]
                                                </span>
                                            </th>
                                        </tr>

                                        <!-- Month-Year -->
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Month - Year</th>
                                            <th colspan="7" style="text-align: left; padding: 10px;">
                                                @if(isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? now())->format('F-Y') }}
                                                @endif
                                            </th>
                                        </tr>

                                        <!-- Wages Fixed -->
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Wages Fixed</th>
                                            @php
                                                $totalalleployeeEARNED_WAGES_TOTAL = 0;
                                            @endphp
                                            @if(isset($details) && !empty($details))
                                                @foreach($details as $item)
                                                    @php $totalalleployeeEARNED_WAGES_TOTAL += $item['EARNED_WAGES_TOTAL'] ?? 0; @endphp
                                                @endforeach
                                            @endif
                                            <th colspan="7" style="text-align: left; padding: 10px;">Rs. {{ number_format($totalalleployeeEARNED_WAGES_TOTAL, 2) }}</th>
                                        </tr>

                                        <!-- Column Headers -->
                                        <tr>
                                            <th rowspan="2">S.No</th>
                                            <th rowspan="2">Name of Employee</th>
                                            <th rowspan="2">Father’s/Husband’s Name</th>
                                            <th colspan="2">Arrears from Last Month</th>
                                            <th rowspan="2">Wages Due</th>
                                            <th rowspan="2">Deduction (Register – E)</th>
                                            <th rowspan="2">Advance (Date)</th>
                                            <th rowspan="2">Payments Made</th>
                                            <th rowspan="2">Signature of Employee</th>
                                            <th rowspan="2">Signature of Employer</th>
                                            <th rowspan="2">Remarks</th>
                                        </tr>
                                        <tr>
                                            <th>Wages Earned</th>
                                            <th>Overtime</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @php $sNo = 1; @endphp

                                        <!-- Placeholder rows if no details -->
                                        @if(!isset($details) || empty($details))
                                            @for($i=1; $i<=11; $i++)
                                                <tr>
                                                    @for($j=0;$j<12;$j++)
                                                        <td></td>
                                                    @endfor
                                                </tr>
                                            @endfor
                                        @endif

                                        <!-- Employee rows -->
                                        @if(isset($details) && !empty($details))
                                            @foreach($details as $item)
                                                <tr>
                                                    <td>{{ $sNo++ }}</td>
                                                    <td>{{ $item['fullname'] ?? 'Nil' }}</td>
                                                    <td>{{ $item['father_name'] ?? $item['spouse_name'] ?? 'Nil' }}</td>
                                                    <td>{{ $item['WAGES_ARREARS'] ?? '0' }}</td>
                                                    <td>{{ $item['OT_ARREARS'] ?? '0' }}</td>
                                                    <td>{{ !empty($item['WAGE_DUE']) ? round($item['WAGE_DUE']) : '0' }}</td>
                                                    <td>{{ ($item['FINES'] ?? 0) + ($item['DAMAGES_LOSS'] ?? 0) + ($item['OTHER_DEDUCTION'] ?? 0) + ($item['DEDUCTIONS_TOTAL'] ?? 0) }}</td>
                                                    <td>{{ !empty($item['SAL_ADV_DATE']) ? \Carbon\Carbon::parse($item['SAL_ADV_DATE'])->format('M d, Y') : 'Nil' }}</td>
                                                    <td>{{ $item['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] ?? 'Nil' }}</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>{{ $item['REMARKS'] ?? 'Nil' }}</td>
                                                </tr>
                                            @endforeach
                                        @endif

                                        <!-- Summary Row -->
                                        <tr>
                                            <td colspan="6" style="text-align: left; font-weight: bold;">Total Balance Claimed</td>
                                            <td colspan="3" style="text-align: left;"></td>
                                            <td style="text-align: left;">Stamp</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div> <!-- .table-responsive -->
                        </div> <!-- .card-body -->
                    </div> <!-- .card -->
                </div> <!-- .col-sm-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </div> <!-- .content-page -->
</div> <!-- .wrapper -->

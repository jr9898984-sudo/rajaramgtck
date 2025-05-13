<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center; font-size: 14px;">
                                    <thead>
                                        <tr>
                                            <th colspan="15" style="font-weight: bold; font-size: 18px; padding: 10px;">
                                                FORM 'E'<br>
                                                REGISTER OF DEDUCTIONS<br>
                                                <span style="font-size: 14px;">(Rule 5 of the Punjab Shops and Commercial Establishments Rules, 1958)</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="4" style="text-align: left; padding: 10px;">Name Of The Establishment</th>
                                            <th colspan="11" style="text-align: left; font-weight: bold; padding: 10px;">
                                                @if (isset($details) && count($details) > 0)
                                                    {{ $details[0]['company_name'] ?? 'Nil' }},<br>
                                                    {{ $details[0]['branch_address'] ?? 'Nil' }} - {{ $details[0]['location_code'] ?? 'Nil' }},
                                                    {{ $details[0]['state_name'] ?? 'Nil' }}
                                                @endif
                                            </th>                                        </tr>
                                        <tr>
                                            <th colspan="4" style="text-align: left; padding: 10px;">Year</th>
                                            <th colspan="11" style="text-align: left; padding: 10px;">
                                                @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? '')->format('Y') }}
                                                @endif
                                            </th>                                        </tr>
                                        <tr>
                                            <th colspan="4" style="text-align: left; padding: 10px;">Acts and Omissions approved by the authorities</th>
                                            <th colspan="11" style="text-align: left; padding: 10px;">NIL</th>
                                        </tr>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Name of Employee</th>
                                            <th>Parentage</th>
                                            <th>Wage Period </th>
                                            <th>Wages payable</th>
                                            <th>Amount Deducted</th>
                                            <th>Fault for which Deduction Made</th>
                                            <th>Date of Deduction</th>
                                            <th>Whether Employee Showed Cause Against Deduction</th>
                                            <th>Amount Of Deduction And Purpose For Which Utilized</th>
                                            <th>Date of Utilization</th>
                                            <th>Balance with The Employer</th>
                                            <th>Signature of Employee</th>
                                            <th>Signature of Employer</th>
                                            <th>Remarks</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                        @for($i = 1; $i <= 15; $i++)
                                            <td style = "tect-align: center;">{{ $i }}</td>
                    
                                           @endfor
                                        </tr>
                                    @if (isset($details) && !empty($details))
                                            @foreach ($details as $index => $item)
                                                <tr>
                                                    <td >{{ $loop->iteration }}</td>
                                                    <td style="text-align: center;">{{ $item['fullname'] ?? 'Nil' }}</td>
                                                    <td style="text-align: center;">
                                                        {{ $item['father_name'] ?? ($item['spouse_name'] ?? 'Nil') }}
                                                    </td>

                                                    <td style="text-align: center;">{{ isset($item['DATE_OF_PAYMENT']) ? \Carbon\Carbon::parse($item['DATE_OF_PAYMENT'])->format('d M Y') : 'Nil' }} </td>
                                                    <td style="text-align: center;">  {{ $item['EARNED_WAGES_TOTAL'] ?? ($item['EARNED_WAGES_TOTAL'] ?? 'Nil') }} </td>
                                                    <td style="text-align: center;">
                                                        {{ ($item['FINES'] ?? 0) + ($item['DAMAGES_LOSS'] ?? 0) + ($item['OTHER_DEDUCTION'] ?? 0) + ($item['DEDUCTIONS_TOTAL'] ?? 0) }}
                                                    </td>
                                                    <td style="text-align: center;">
                                                        {{ ($item['FINES'] ?? 0) + ($item['DAMAGES_LOSS'] ?? 0) + ($item['OTHER_DEDUCTION'] ?? 0) + ($item['DEDUCTIONS_TOTAL'] ?? 0) }}
                                                    </td>
                                                    <td style="text-align: center;">{{ isset($item['DATE_OF_PAYMENT']) ? \Carbon\Carbon::parse($item['DATE_OF_PAYMENT'])->format('d M Y') : 'Nil' }} </td>
                                                    <td style="text-align: center;" >YES</td>
                                                    <td style="text-align: center;">
                                                        {{ ($item['SAL_ADV'] ?? 0) +  ($item['FINES'] ?? 0) + ($item['DAMAGES_LOSS'] ?? 0) + ($item['OTHER_DEDUCTION'] ?? 0) + ($item['DEDUCTIONS_TOTAL'] ?? 0) }} AND  {{ $item['REMARKS'] ?? ($item['REMARKS'] ?? 'Nil') }}
                                                    </td>                                                    
                                                    <td style="text-align: center;">
                                                       {{ isset($item['FINES']) && $item['FINES'] 
                                                        ? (!empty($item['DATE_OF_PAYMENT']) 
                                                            ? \Carbon\Carbon::parse($item['DATE_OF_PAYMENT'])->format('d M Y') 
                                                            : 'Nil') 
                                                        : 'Nil' }}

                                                    </td>                                                  
                                                      <td></td>
                                                     <td></td>

                                                     <td></td>
                                                    <td>  {{ $item['REMARKS'] ?? ($item['REMARKS'] ?? 'Nil') }}</td>



                                                </tr>
                                            @endforeach
                                        @endif

                                     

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

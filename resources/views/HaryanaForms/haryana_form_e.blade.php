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
                                            <th colspan="16" style="font-weight: bold; font-size: 18px; padding: 10px;">
                                                FORM 'E'<br>
                                                REGISTER OF DEDUCTIONS<br>
                                                <span style="font-size: 14px;">(Rule 5 of the Punjab Shops and Commercial Establishments Rules, 1958)</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Name Of The Establishment</th>
                                            <th colspan="11" style="text-align: left; font-weight: bold; padding: 10px;">
                                                @if (isset($details) && count($details) > 0)
                                                    {{ $details[0]['company_name'] ?? 'Nil' }},<br>
                                                    {{ $details[0]['branch_address'] ?? 'Nil' }} - {{ $details[0]['location_code'] ?? 'Nil' }},
                                                    {{ $details[0]['state_name'] ?? 'Nil' }}
                                                @endif
                                            </th>                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Year</th>
                                            <th colspan="11" style="text-align: left; padding: 10px;">
                                                @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? '')->format('Y') }}
                                                @endif
                                            </th>                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Acts and Omissions approved by the authorities</th>
                                            <th colspan="11" style="text-align: left; padding: 10px;">N/A</th>
                                        </tr>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Name of Employee</th>
                                            <th>Parentage</th>
                                            <th>Wage Period From</th>
                                            <th>Wage Period To</th>
                                            <th>Wages</th>
                                            <th>Amount Deducted</th>
                                            <th>Fault for which Deduction Made</th>
                                            <th>Date of Deduction</th>
                                            <th>Whether Employee Showed Cause</th>
                                            <th>Amount & Purpose for Deduction</th>
                                            <th>Date of Utilization</th>
                                            <th>Balance with Employer</th>
                                            <th>Signature of Employee</th>
                                            <th>Signature of Employer</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @if (isset($details) && !empty($details))
                                            @foreach ($details as $index => $item)
                                                <tr>
                                                    <td >{{ $loop->iteration }}</td>
                                                    <td style="text-align: left;">{{ $item['fullname'] ?? 'Nil' }}</td>
                                                    <td style="text-align: left;"></td>
                                                    <td style="text-align: left;"></td>
                                                    <td style="text-align: left;"></td>

                                                    <td></td>
                                                    <td></td>
                                                    <td></td>

                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>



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

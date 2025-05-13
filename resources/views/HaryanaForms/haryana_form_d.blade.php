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
                                                <span style="font-size: 14px;">(Rule 5 of the Punjab Shops and Commercial Establishments Rules, 1958)</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Month - Year</th>
                                            <th colspan="7" style="text-align: left; padding: 10px;">
                                                @if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'] ?? '')->format('F-Y') }}
                                                @endif
                                            </th>                                        </tr>
                                        <tr>
                                            <th colspan="5" style="text-align: left; padding: 10px;">Wages Fixed</th>
                                            <!-- <th colspan="7" style="text-align: left; padding: 10px;">Rs. 20,000/-</th> -->
                                            <th colspan="7" style="text-align: left; padding: 10px;">NULL</th>

                                        </tr>
                                        <tr>
                                            <th rowspan="2">S.No</th>
                                            <th rowspan="2">Name of employee</th>
                                            <th rowspan="2">Father’s/Husband’s name</th>
                                            <th colspan="2">Arrears from last month</th>
                                            <th rowspan="2">Wages Due</th>
                                            <th rowspan="2">Deduction (Register – E)</th>
                                            <th rowspan="2">Advance (Date)</th>
                                            <th rowspan="2">Payments Made</th>
                                            <th rowspan="2"> Signature Of Employee </th>
                                            <th rowspan="2"> Signature Of Employer</th>
                                            <th rowspan="2">Remarks</th>
                                        </tr>
                                        <tr>
                                            <th>Wages Earned</th>
                                            <th>Overtime</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @if (isset($details) && !empty($details))
                                            @foreach ($details as $index => $item)
                                                <tr>
                                                    <td >{{ $loop->iteration }}</td>
                                                    <td style="text-align: left;">{{ $item['fullname'] ?? 'Nil' }}</td>
                                                    <td style="text-align: left;">{{ $item['father_name'] ?? 'Nil' }}</td>
                                                    <td style="text-align: left;"></td>
                                                    <td style="text-align: left;"></td>

                                                    <td>1</td>
                                                    <td>2</td>
                                                    <td>3</td>

                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>



                                                </tr>
                                            @endforeach
                                        @endif

                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>

                                            <td colspan="1" style="text-align: left;">Total Balance  Claimed</td>
                                            <td colspan="1" style="text-align: left;"></td>
                                            <td colspan="1" style="text-align: left;"></td>

                                            <td colspan="1" style="text-align: left;">Stamp</td>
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

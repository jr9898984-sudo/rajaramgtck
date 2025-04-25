<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%; font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th colspan="12" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM III <br>&nbsp; [See Rule 19] <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            The Karnataka Payment of Wages Rules, 1963<br>
                                            Register of advances made to employed persons
                                            </span>

                                        </th>
                                    </tr>
                                    <tr>
                                        <td colspan="3">Name of Factory/Industrial Establishment</td>
                                        <td colspan="9"style="font-weight: bold;" >@if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif</td>

                                    </tr>
                                    <tr>
                                        <td colspan="3">Month</td>
                                        <td colspan="9">@if (isset($details) && count($details))
                                                    {{ \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') }}
                                        @endif</td>
                                    </tr>
                                    
                                    
                                    <tr style="text-align: center;">
                                        <td>SL No</td>
                                        <td>Employee Code</td>
                                        <td>Name</td>
                                        <td>Father's or husband's name</td>
                                        <td>Department</td>
                                        <td>Amount of, and date on which, advance made</td>
                                        <td>Purpose(s) for which advance made</td>
                                        <td>No. of instalments which advance to be repaid</td>
                                        <td>Postponements by which advance to be repaid</td>
                                        <td>Postponements granted</td>
                                        <td>Date on which total amount repaid</td>
                                        <td>Remarks</td>
                                    </tr>



                                </thead>
                                <tbody>
                                <?php $i = 1; ?>  
                            @foreach($details as $detail)
                                <tr style="text-align: center;">
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $detail['employee_id'] ?? 'Nil' }}</td>
                                    <td style="text-align: left;">{{ $detail['fullname'] ?? 'Nil' }}</td>
                                    <td style="text-align: left;">{{ $detail['father_name'] ?? 'Nil' }}</td>
                                    <td style="text-align: left;">{{ $detail['department_name'] ?? 'Nil' }}</td>
                                    <td>
                                        {{ $detail['advance_amount_paid'] ?? 'Nil' }} and 
                                        {{ isset($detail['advance_amount_date']) && $detail['advance_amount_date'] != 'Nil' 
                                            ? \Carbon\Carbon::parse($detail['advance_amount_date'])->format('d M, Y') 
                                            : 'Nil' }}
                                    </td>
                                    <td>{{ $detail['advance_purpose'] ?? 'Nil' }}</td>
                                    <td>{{ $detail['no_of_advance_installment'] ?? 'Nil' }}</td>
                                    <td>
                                        {{ isset($detail['postponements_advance_date']) && $detail['postponements_advance_date'] != 'Nil' 
                                            ? \Carbon\Carbon::parse($detail['postponements_advance_date'])->format('d M, Y') 
                                            : 'Nil' }}
                                    </td>
                                    <td>{{ isset($detail['postponements_granted']) ? ucfirst($detail['postponements_granted']) : 'Nil' }}</td>
                                    <td>
                                        {{ isset($detail['date_of_total_amount_repaid']) && $detail['date_of_total_amount_repaid'] != 'Nil' 
                                            ? \Carbon\Carbon::parse($detail['date_of_total_amount_repaid'])->format('d M, Y') 
                                            : 'Nil' }}
                                    </td>
                                    <td>{{ $detail['remarks'] ?? 'Nil' }}</td>
                                </tr>
                            @endforeach


                            </table>



                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div> <!-- Column -->
            </div> <!-- Row -->
        </div> <!-- Container -->
    </div> <!-- Content Page -->
</div> <!-- Wrapper -->


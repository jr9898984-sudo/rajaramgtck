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
                                        <td colspan="9"style="font-weight: bold;" >@if (isset($details) && count($details) > 0)
                                            {{ isset($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NILl' }}, <br>
                                            {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NILl' }} -
                                            {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'NILl' }},
                                            {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NILl' }}
                                        @endif
                                        </td>

                                    </tr>
                                    <tr>
                                        <td colspan="3">Month</td>
                                        <td colspan="9">@if (isset($details[0]['monthly_start_date']))
                                            {{ isset($details[0]['monthly_start_date']) ? \Carbon\Carbon::parse($details[0]['monthly_start_date'])->format('F-Y') : 'NILl' }}
                                        @endif
                                        </td>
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
                                @php
                                    $i = 1;
                                    $hasEmployeeId = isset($details) && collect($details)->contains(function($item) {
                                        return !empty($item['employee_id']);
                                    });
                                @endphp

                                @if($hasEmployeeId)
                                    @foreach($details as $detail)
                                        <tr style="text-align: center;">
                                            <td>{{ $i++ }}</td>
                                            <td>{{ !empty($detail['employee_id']) ? $detail['employee_id'] : 'NIL' }}</td>
                                            <td style="text-align: left;">{{ !empty($detail['fullname']) ? $detail['fullname'] : 'NIL' }}</td>
                                            <td style="text-align: left;">{{ !empty($detail['father_name']) ? $detail['father_name'] : 'NIL' }}</td>
                                            <td style="text-align: left;">{{ !empty($detail['department_name']) ? $detail['department_name'] : 'NIL' }}</td>
                                            <td>
                                                {{ !empty($detail['advance_amount_paid']) ? $detail['advance_amount_paid'] : 'NIL' }} and
                                                {{ !empty($detail['advance_amount_date']) 
                                                    ? \Carbon\Carbon::parse($detail['advance_amount_date'])->format('d M, Y') 
                                                    : 'NIL' }}
                                            </td>
                                            <td>{{ !empty($detail['advance_purpose']) ? $detail['advance_purpose'] : 'NIL' }}</td>
                                            <td>{{ !empty($detail['no_of_advance_installment']) ? $detail['no_of_advance_installment'] : 'NIL' }}</td>
                                            <td>
                                                {{ !empty($detail['postponements_advance_date']) 
                                                    ? \Carbon\Carbon::parse($detail['postponements_advance_date'])->format('d M, Y') 
                                                    : 'NIL' }}
                                            </td>
                                            <td>{{ !empty($detail['postponements_granted']) ? ucfirst($detail['postponements_granted']) : 'NIL' }}</td>
                                            <td>
                                                {{ !empty($detail['date_of_total_amount_repaid']) 
                                                    ? \Carbon\Carbon::parse($detail['date_of_total_amount_repaid'])->format('d M, Y') 
                                                    : 'NIL' }}
                                            </td>
                                            <td>{{ !empty($detail['remarks']) ? $detail['remarks'] : 'NIL' }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    {{-- No employee_id present at all, show all NIL --}}
                                    <tr>
                                        @for($j = 0; $j < 12; $j++)
                                            <td style="text-align: center;">NIL</td>
                                        @endfor
                                    </tr>
                                @endif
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


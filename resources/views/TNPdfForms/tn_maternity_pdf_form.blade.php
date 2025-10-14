@php
    use Carbon\Carbon;

  
@endphp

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
                            <div class="table-responsive">
                                <table style="width: 100%; font-size: 12px;">
                                    <tr>
                                        <th colspan="7" style="text-align: center; font-weight: bold; font-size: 18px;">
                                            FORM 'A' <br>(See Sub-rule (1) of rule 3)<br>
                                            <span style="font-size: 14px;">Muster Roll<br> {{ $title_name ?? 'Nil' }}</span>
                                        </th>
                                    </tr>

                                    <tr>
                                        <td colspan="2" style="font-weight: bold; text-align: left;">Name and Address of Establishment</td>
                                        <td colspan="5" style="text-align: left;">
                                            <h2>{{ $details['branch_name'] ?? 'Nil' }}</h2>
                                            {{ $details['branch_address'] ?? 'Nil' }} - 
                                            {{ $details['location_code'] ?? 'Nil' }},
                                            {{ $details['state'] ?? 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>1</th>
                                        <th colspan="2" style="text-align: left;">Name of woman and age</th>
                                        <td colspan="4" style="text-align: left;">
                                            {{ $details['fullname'] ?? 'Nil' }}<br>AND {{ $details['age'] ?? 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>1(a)</th>
                                        <th colspan="2" style="text-align: left;">Emp. ID</th>
                                        <td colspan="4" style="text-align: left;">{{ $details['employee_id'] ?? 'Nil' }}</td>
                                    </tr>

                                    <tr>
                                        <th>2</th>
                                        <th colspan="2" style="text-align: left;">Name of husband or father</th>
                                        <td colspan="4" style="text-align: left;">
                                            {{ !empty($details['father_name']) ? $details['father_name'] : (!empty($details['spouse_name']) ? $details['spouse_name'] : 'Nil') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>3</th>
                                        <th colspan="2" style="text-align: left;">Nature of work</th>
                                        <td colspan="4" style="text-align: left;">{{ $details['nature_of_work'] ?? 'Nil' }}</td>
                                    </tr>

                                    <tr>
                                        <th>4</th>
                                        <th colspan="2" style="text-align: left;">Date on which employed</th>
                                        <td colspan="4" style="text-align: left;">
                                            <strong>Date of Appointment:</strong> 
                                            {{ !empty($details['group_date_of_joining']) ? Carbon::parse($details['group_date_of_joining'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>5</th>
                                        <th colspan="6" style="text-align: left;">Dates with month and year in which she is employed, laid off or not employed</th>
                                    </tr>

                                    <tr>
                                        <th></th>
                                        <th>Month</th>
                                        <th>No. of days employed</th>
                                        <th>No. of days laid off</th>
                                        <th>No. of days not employed</th>
                                        <th  colspan="2" >Remarks</th>
                                    </tr>
                                    @if(isset($details['monthly_attendance']) && count($details['monthly_attendance']) > 0)
                                        @foreach($details['monthly_attendance'] as $key => $data)
                                            <tr style="text-align: center;">
                                                <td></td>
                                                <td>{{ $key }}</td>
                                                <td>{{ $data['no_of_payable_days'] ?? 'Nil' }}</td>
                                                <td>{{ $data['mlDays'] ?? 'Nil' }}</td>
                                                <td>
                                                    @php
                                                        $currentMonthYear = date('F Y');
                                                        $monthYear = $data['month_year'] ?? null;
                                                    @endphp

                                                    @if($monthYear && ($monthYear == $currentMonthYear || strtotime($monthYear) < strtotime($currentMonthYear)))
                                                        0
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td colspan="2">{{ $data['remarks'] ?? 'Nil' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr style="text-align: center;">
                                            <td></td>
                                            @for ($i = 0; $i < 6; $i++)
                                                <td>NIL</td>
                                            @endfor
                                        </tr>
                                    @endif

                                    <tr>
                                        <th>6</th>
                                        <th colspan="4" style="text-align: left;">Date of giving notice of pregnancy</th>
                                        <td colspan="2">
                                            {{ !empty($details['pregnancy_proof_date']) ? Carbon::parse($details['pregnancy_proof_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>7</th>
                                        <th colspan="4" style="text-align: left;">Date of giving notice of delivery</th>
                                        <td colspan="2">
                                            {{ !empty($details['proof_of_delivery_date']) ? Carbon::parse($details['proof_of_delivery_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>8</th>
                                        <th colspan="4" style="text-align: left;">Date of production of proof of birth</th>
                                        <td colspan="2">
                                            {{ !empty($details['proof_illness_date']) ? Carbon::parse($details['proof_illness_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>9</th>
                                        <th colspan="4" style="text-align: left;">Date of production of proof of death, if any</th>
                                        <td colspan="2">
                                            {{ !empty($details['proof_of_death_date']) ? Carbon::parse($details['proof_of_death_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>10</th>
                                        <th colspan="4" style="text-align: left;">Date on which payment was made</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>

                                    <tr>
                                        <th>(a)</th>
                                        <th colspan="4" style="text-align: left;">Maternity benefit paid in advance of expected delivery</th>
                                        <td>
                                            {{ isset($details['benefit_amount_paid']) ? number_format($details['benefit_amount_paid'], 2) : 'Nil' }}
                                        </td>
                                        <td>
                                            {{ !empty($details['maternit_benefit_paid_date']) ? Carbon::parse($details['maternit_benefit_paid_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>(b)</th>
                                        <th colspan="4" style="text-align: left;">Subsequent payment of maternity benefit</th>
                                        <td>
                                            {{ isset($details['subsequent_amount_paid']) ? number_format($details['subsequent_amount_paid'], 2) : 'Nil' }}
                                        </td>
                                        <td>
                                            {{ !empty($details['subsequent_payment_date']) ? Carbon::parse($details['subsequent_payment_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>(c)</th>
                                        <th colspan="4" style="text-align: left;">Bonus</th>
                                        <td>
                                            {{ isset($details['bonus_paid']) ? number_format($details['bonus_paid'], 2) : 'Nil' }}
                                        </td>
                                        <td>
                                            {{ !empty($details['bonus_paid_date']) ? Carbon::parse($details['bonus_paid_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>(d)</th>
                                        <th colspan="4" style="text-align: left;">Leave wages as per Section 9</th>
                                        <td colspan="1">
                                            {{ isset($details['wages_paid_sec_9']) ? number_format($details['wages_paid_sec_9'], 2) : 'Nil' }}
                                        </td>
                                        <td colspan="1">
                                            {{ !empty($details['wages_paid_date']) ? Carbon::parse($details['wages_paid_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>(e)</th>
                                        <th colspan="4" style="text-align: left;">Leave wages as per Section 10</th>
                                        <td colspan="1">
                                            {{ isset($details['wages_paid_sec_10']) ? number_format($details['wages_paid_sec_10'], 2) : 'Nil' }}
                                        </td>
                                        <td colspan="1">
                                            {{ !empty($details['leave_granted_date']) ? Carbon::parse($details['leave_granted_date'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                      <tr>
                                        <td colspan="7" style="font-weight: bold;" style="font-weight: bold;text-align: left;">
                                            Note * TF - Transfer From, TT - Transfer To, DOL - Date of Leaving
                                            <br><br>
                                            <br><br>
                                            <br><br>


                                          <div style="text-align: right; font-weight: bold; font-size: 16px;">
                                            Signature of Employer / Manager / Contractor / Authorised Person
                                        </div>

                                        </td>
                                    </tr>

                                   

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
</div>

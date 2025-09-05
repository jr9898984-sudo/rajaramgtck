@php
    use Carbon\Carbon;


@endphp

@foreach ($details as $detail)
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
                                            <th colspan="6" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                FORM 'A' <br>&nbsp; (See Rule 3) <br>
                                                <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                                    Muster Roll <br>
                                               {{ $title_name ?? 'NIL' }}

                                                </span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="2" style="font-weight: bold; text-align: left;">Name and Address of Establishment</td>
                                            <td colspan="4" style="text-align: left;">
                                       
                                            <h2>{{ $detail['branch_name'] ?? 'NIL' }}</h2>
                                                {{ $detail['branch_address'] ?? 'NIL' }} -
                                                {{ $detail['location_code'] ?? 'NIL' }},
                                                {{ $detail['state'] ?? 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>1</td>
                                            <td colspan="2">Serial Number</td>
                                            <td colspan="3">
                                                {{ $detail['emp_company_id'] ?? 'NIL' }}
                                            </td>
                                        </tr>
                                         <tr>
                                            <td>1</td>
                                            <td colspan="2">Month</td>
                                            <td colspan="3">
                                                {{ $month_name.", ".$year }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>2</td>
                                            <td colspan="2">Name of woman and her father's (or if married, husband's) name</td>
                                            <td colspan="3">
                                                {{ $detail['fullname'] ?? 'NIL' }}  <br>
                                                {{ !empty($detail['father_name']) ? $detail['father_name'] : (!empty($detail['spouse_name']) ? $detail['spouse_name'] : 'NIL') }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>3</td>
                                            <td colspan="2">Date of appointment</td>
                                            <td colspan="3">
                                                {{ !empty($detail['group_date_of_joining']) ? Carbon::parse($detail['group_date_of_joining'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>4</td>
                                            <td colspan="2">Nature of work</td>
                                            <td colspan="3">
                                                {{ $detail['nature_of_work'] ?? 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>5</td>
                                            <td colspan="5">Dates with month and year in which she is employed, laid off or not employed</td>
                                        </tr>

                                        <tr style="text-align: center;">
                                            <td></td>
                                            <td>Months</td>
                                            <td>No. of days employed</td>
                                            <td>No. of days laid off</td>
                                            <td>No. of days not employed</td>
                                            <td>Remarks</td>
                                        </tr>
                                    @if(isset($detail['monthly_attendance']) && is_array($detail['monthly_attendance']))

                                       @foreach($detail['monthly_attendance'] as $key => $data)
                                            <tr style="text-align: center;">
                                                <td></td>
                                                <td>{{ $key }}</td> {{-- Key, e.g. month number or custom label --}}
                                                 <td>
                                                     @if(isset($data['no_of_payable_days']) && $data['no_of_payable_days'] !== null && $data['no_of_payable_days'] !== 0)
                                                         {{ $data['no_of_payable_days'] }}
                                                     @else
                                                         @php
                                                             // $key is the month label, $data['month_year'] should be in 'F Y' or 'Y-m' format
                                                             $monthYear = $data['month_year'] ?? null;
                                                             if ($monthYear) {
                                                                 // Try to parse month and year
                                                                 try {
                                                                     $carbon = \Carbon\Carbon::parse($monthYear);
                                                                     $daysInMonth = $carbon->daysInMonth;
                                                                 } catch (Exception $e) {
                                                                     $daysInMonth = '';
                                                                 }
                                                             } else {
                                                                 $daysInMonth = '';
                                                             }
                                                         @endphp
                                                         {{ $daysInMonth }}
                                                     @endif
                                                 </td>

                                                <td>{{ $data['mlDays'] ?? 0 }}</td>
                                                <td>
                                                    @php
                                                        $currentMonthYear = date('F Y'); // Example: "August 2025"
                                                    @endphp

                                                    @if(($data['month_year'] ?? '') == $currentMonthYear || strtotime($data['month_year']) < strtotime($currentMonthYear))
                                                        0
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                              <td>{{ $data['remarks'] ?? 'Nil' }}</td>
                                            </tr>
                                        @endforeach

                                        @else
                                          <tr style="text-align: center;">
                                            <td></td>
                                        @for ($i = 0; $i < 5 ; $i++)
                                            <td>NIL</td>
                                        @endfor
                                    </tr>

                                        @endif


                                           <tr>
                                            <td>6</td>
                                            <td colspan="4">Date on which the woman gives notice under section 6</td>
                                            <td>
                                                {{ !empty($detail['women_notice_date']) ? Carbon::parse($detail['women_notice_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>7</td>
                                            <td colspan="4">Date of discharge/ dismissal, if any</td>
                                            <td>
                                                {{ !empty($detail['discharge_date']) ? Carbon::parse($detail['discharge_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>8</td>
                                            <td colspan="4">Date of production of proof of pregnancy under section 6</td>
                                            <td>
                                                {{ !empty($detail['pregnancy_proof_date']) ? Carbon::parse($detail['pregnancy_proof_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>9</td>
                                            <td colspan="4">Date of birth of child</td>
                                            <td>
                                                {{ !empty($detail['child_birth_date']) ? Carbon::parse($detail['child_birth_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>10</td>
                                            <td colspan="4">Date of production of proof of delivery/ miscarriage/ death</td>
                                            <td>
                                                {{ !empty($detail['proof_of_delivery_date']) ? Carbon::parse($detail['proof_of_delivery_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>11</td>
                                            <td colspan="4">Date of production of proof of illness referred to in section 10</td>
                                            <td>
                                                {{ !empty($detail['proof_illness_date']) ? Carbon::parse($detail['proof_illness_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>12</td>
                                            <td colspan="4">Date with amount of maternity benefit paid in advance of expected delivery</td>
                                            <td>
                                                {{ !empty($detail['maternit_benefit_paid_date']) ? Carbon::parse($detail['maternit_benefit_paid_date'])->format('d-M-Y') : 'NIL' }}<br>
                                                {{ isset($detail['benefit_amount_paid']) ? number_format($detail['benefit_amount_paid'], 2) : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>13</td>
                                            <td colspan="4">Date with the amount of subsequent payment of maternity benefit</td>
                                            <td>
                                                {{ !empty($detail['subsequent_payment_date']) ? Carbon::parse($detail['subsequent_payment_date'])->format('d-M-Y') : 'NIL' }}<br>
                                                {{ isset($detail['subsequent_amount_paid']) ? number_format($detail['subsequent_amount_paid'], 2) : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>14</td>
                                            <td colspan="4">Date with the amount of bonus, if paid under section 8</td>
                                            <td>
                                                    {{ !empty($detail['bonus_date']) ? Carbon::parse($detail['bonus_date'])->format('d-M-Y') : 'NIL' }}<br>
                                                {{ isset($detail['bonus_paid']) ? number_format($detail['bonus_paid'], 2) : 'NIL' }}
                                            </td>
                                        </tr>

                                   <tr>
                                    <td>15</td>
                                    <td colspan="4">Date with the amount of wages paid on account of leave under section 9</td>
                                    <td>
                                        {{ !empty($detail['wages_paid_date']) ? Carbon::parse($detail['wages_paid_date'])->format('d-M-Y') : 'NIL' }}
                                        <br>
                                        {{ isset($detail['wages_paid_sec_9']) ? number_format($detail['wages_paid_sec_9'], 2) : 'NIL' }}
                                    </td>
                                </tr>
                                   <tr>
                                        <td>16</td>
                                        <td colspan="4">Date with the amount of wages paid on account of leave under section 10 and period of leave granted</td>
                                        <td>
                                            {{ !empty($detail['leave_granted_date']) ? Carbon::parse($detail['leave_granted_date'])->format('d-M-Y') : 'NIL' }}
                                            <br>
                                            {{ isset($detail['wages_paid_sec_10']) ? number_format($detail['wages_paid_sec_10'], 2) : 'NIL' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>17</td>
                                        <td colspan="4">Name of the person nominated by the woman under section 6</td>
                                        <td>{{ !empty($detail['nominated_person_name']) ? $detail['nominated_person_name'] : 'NIL' }}</td>
                                    </tr>

                                    <tr>
                                        <td>18</td>
                                        <td colspan="4">If the woman dies, the date of her death, the name of the person to whom maternity benefit and/or other amount was paid, the amount thereof, and the date of payment</td>
                                        <td>{{ !empty($detail['join_benefit_one_name']) ? $detail['join_benefit_one_name'] : 'NIL' }}</td>
                                    </tr>

                                    <tr>
                                        <td>19</td>
                                        <td colspan="4">If the woman dies and the child survives, the name of the person to whom the amount of maternity benefit was paid on behalf of the child and the period for which it was paid</td>
                                        <td>{{ !empty($detail['join_benefit_two_name']) ? $detail['join_benefit_two_name'] : 'NIL' }}</td>
                                    </tr>

                                    <tr>
                                        <td>20</td>
                                        <td colspan="4">Signature of the employer of the establishment authenticating the entries in the muster-roll</td>
                                        <td></td>
                                    </tr>

                                  <tr>
                                    <td>21</td>
                                    <td colspan="4">Remarks column for the use of the Inspector</td>
                                    <td>{{ !empty($detail['maternity_remarks']) ? $detail['maternity_remarks'] : 'NIL' }}</td>
                                </tr>


                                   <tr>
                                        <td colspan="6" style="font-weight: bold;">
                                            Note * TF - Transfer From, TT - Transfer To, DOL - Date of Leaving
                                            <br><br>
                                            <br><br>
                                            <br><br>


                                          <div style="text-align: right; font-weight: bold; font-size: 16px;">
                                            Signature of Employer / Manager / Contractor / Authorised Person
                                        </div>

                                        </td>
                                    </tr>







                                    </tbody>
                                </table>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-break"></div>
@endforeach

<style>

.center-align {
    text-align: center;
    vertical-align: middle;
}

.text-left {
    text-align: left;
}
    .page-break {
    page-break-after: always;
}
</style>



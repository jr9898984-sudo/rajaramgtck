@php
    use Carbon\Carbon;

    $monthly_attendance = $details['monthly_attendance'] ?? [];
    $year = $details['attendance_year'] ?? date('Y');

    // Prepare monthly data for the attendance table
    $monthlyData = [];
    for ($i = 0; $i < 12; $i++) {
        $currentMonth = Carbon::create($year, 1, 1)->addMonths($i);
        $monthKey = $currentMonth->format('M Y');  // Example: Jan 2025

        $pCount = 0;
        $laidOffDays = 0;
        $loCount = 0;
        $remarks = 'NIL';  // Default remark

        if (isset($monthly_attendance[$monthKey])) {
            $monthly = $monthly_attendance[$monthKey];

            // Calculate presence and laid off days according to your logic
            $pCount = ($monthly['P/OT'] ?? 0) + ($monthly['P'] ?? 0);
            $laidOffDays = ((isset($monthly['ML']) && $monthly['ML'] > 0) ? $monthly['ML'] + $pCount : 0);
            $loCount = $monthly['LO'] ?? 0;

            if (!empty($monthly['maternity_remarks'])) {
                $remarks = $monthly['maternity_remarks'];
            }
        }

        $monthlyData[] = [
            'month' => $monthKey,
            'p_count' => $pCount,
            'laid_off_days' => $laidOffDays,
            'lo_count' => $loCount,
            'remarks' => $remarks,
        ];
    }
@endphp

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
                                                <h2>{{ $details['branch_name'] ?? 'NIL' }}</h2>
                                                {{ $details['branch_address'] ?? 'NIL' }} - 
                                                {{ $details['location_code'] ?? 'NIL' }},
                                                {{ $details['state'] ?? 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>1</td>
                                            <td colspan="2">Serial Number</td>
                                            <td colspan="3">
                                                {{ $details['employee_id'] ?? 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>2</td>
                                            <td colspan="2">Name of woman and her father's (or if married, husband's) name</td>
                                            <td colspan="3">
                                                {{ $details['fullname'] ?? 'NIL' }}  <br>
                                                {{ !empty($details['father_name']) ? $details['father_name'] : (!empty($details['spouse_name']) ? $details['spouse_name'] : 'NIL') }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>3</td>
                                            <td colspan="2">Date of appointment</td>
                                            <td colspan="3">
                                                {{ !empty($details['group_date_of_joining']) ? Carbon::parse($details['group_date_of_joining'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>4</td>
                                            <td colspan="2">Nature of work</td>
                                            <td colspan="3">
                                                {{ $details['nature_of_work'] ?? 'NIL' }}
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

                                        @foreach($monthlyData as $data)
                                            <tr style="text-align: center;">
                                                <td></td>
                                                <td>{{ $data['month'] }}</td>
                                                <td>{{ $data['p_count'] }}</td>
                                                <td>{{ $data['laid_off_days'] }}</td>
                                                <td>-</td>
                                                <td>{{ $data['remarks'] }}</td>
                                            </tr>
                                        @endforeach

                                           <tr>
                                            <td>6</td>
                                            <td colspan="4">Date on which the woman gives notice under section 6</td>
                                            <td>
                                                {{ !empty($details['women_notice_date']) ? Carbon::parse($details['women_notice_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>7</td>
                                            <td colspan="4">Date of discharge/ dismissal, if any</td>
                                            <td>
                                                {{ !empty($details['discharge_date']) ? Carbon::parse($details['discharge_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>8</td>
                                            <td colspan="4">Date of production of proof of pregnancy under section 6</td>
                                            <td>
                                                {{ !empty($details['pregnancy_proof_date']) ? Carbon::parse($details['pregnancy_proof_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>9</td>
                                            <td colspan="4">Date of birth of child</td>
                                            <td>
                                                {{ !empty($details['child_birth_date']) ? Carbon::parse($details['child_birth_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>10</td>
                                            <td colspan="4">Date of production of proof of delivery/ miscarriage/ death</td>
                                            <td>
                                                {{ !empty($details['proof_of_delivery_date']) ? Carbon::parse($details['proof_of_delivery_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>11</td>
                                            <td colspan="4">Date of production of proof of illness referred to in section 10</td>
                                            <td>
                                                {{ !empty($details['proof_illness_date']) ? Carbon::parse($details['proof_illness_date'])->format('d-M-Y') : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>12</td>
                                            <td colspan="4">Date with amount of maternity benefit paid in advance of expected delivery</td>
                                            <td>
                                                {{ !empty($details['maternit_benefit_paid_date']) ? Carbon::parse($details['maternit_benefit_paid_date'])->format('d-M-Y') : 'NIL' }}<br>
                                                {{ isset($details['benefit_amount_paid']) ? number_format($details['benefit_amount_paid'], 2) : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>13</td>
                                            <td colspan="4">Date with the amount of subsequent payment of maternity benefit</td>
                                            <td>
                                                {{ !empty($details['subsequent_payment_date']) ? Carbon::parse($details['subsequent_payment_date'])->format('d-M-Y') : 'NIL' }}<br>
                                                {{ isset($details['subsequent_amount_paid']) ? number_format($details['subsequent_amount_paid'], 2) : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>14</td>
                                            <td colspan="4">Date with the amount of bonus, if paid under section 8</td>
                                            <td>
                                                    {{ !empty($details['bonus_date']) ? Carbon::parse($details['bonus_date'])->format('d-M-Y') : 'NIL' }}<br>
                                                {{ isset($details['bonus_paid']) ? number_format($details['bonus_paid'], 2) : 'NIL' }}
                                            </td>
                                        </tr>

                                   <tr>
                                    <td>15</td>
                                    <td colspan="4">Date with the amount of wages paid on account of leave under section 9</td>
                                    <td>
                                        {{ !empty($details['wages_paid_date']) ? Carbon::parse($details['wages_paid_date'])->format('d-M-Y') : 'NIL' }}
                                        <br>
                                        {{ isset($details['wages_paid_sec_9']) ? number_format($details['wages_paid_sec_9'], 2) : 'NIL' }}
                                    </td>
                                </tr>
                                   <tr>
                                        <td>16</td>
                                        <td colspan="4">Date with the amount of wages paid on account of leave under section 10 and period of leave granted</td>
                                        <td>
                                            {{ !empty($details['leave_granted_date']) ? Carbon::parse($details['leave_granted_date'])->format('d-M-Y') : 'NIL' }}
                                            <br>
                                            {{ isset($details['wages_paid_sec_10']) ? number_format($details['wages_paid_sec_10'], 2) : 'NIL' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>17</td>
                                        <td colspan="4">Name of the person nominated by the woman under section 6</td>
                                        <td>{{ !empty($details['nominated_person_name']) ? $details['nominated_person_name'] : 'NIL' }}</td>
                                    </tr>

                                    <tr>
                                        <td>18</td>
                                        <td colspan="4">If the woman dies, the date of her death, the name of the person to whom maternity benefit and/or other amount was paid, the amount thereof, and the date of payment</td>
                                        <td>{{ !empty($details['join_benefit_one_name']) ? $details['join_benefit_one_name'] : 'NIL' }}</td>
                                    </tr>

                                    <tr>
                                        <td>19</td>
                                        <td colspan="4">If the woman dies and the child survives, the name of the person to whom the amount of maternity benefit was paid on behalf of the child and the period for which it was paid</td>
                                        <td>{{ !empty($details['join_benefit_two_name']) ? $details['join_benefit_two_name'] : 'NIL' }}</td>
                                    </tr>

                                    <tr>
                                        <td>20</td>
                                        <td colspan="4">Signature of the employer of the establishment authenticating the entries in the muster-roll</td>
                                        <td></td>
                                    </tr>

                                  <tr>
                                    <td>21</td>
                                    <td colspan="4">Remarks column for the use of the Inspector</td>
                                    <td>{{ !empty($details['maternity_remarks']) ? $details['maternity_remarks'] : 'NIL' }}</td>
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

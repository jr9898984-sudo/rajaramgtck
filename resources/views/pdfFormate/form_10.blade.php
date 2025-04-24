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

                                    <tr>
                                        <th colspan="6" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM 'A' <br>&nbsp; (See Rule 3) <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            Muster Roll <br>
                                            The Maternity Benefit Act, 1961 and (Karnataka) Rules, 1966
                                            </span>
                                        </th>
                                    </tr>


                                <tbody>
                                <tr>
                                        <td colspan="2"  style="font-weight: bold;text-align: left;" >Name and Address of Establishment</td>
                                        <td colspan="4"  style=" text-align: left;"> @if (isset($details) && count($details))
                                                <h2>{{ $details[0]->company_name ?? 'NIL' }}</h2>
                                                {{ $details[0]->branch_address ?? 'NIL' }} - 
                                                {{ $details[0]->location_code ?? 'NIL' }}, 
                                                {{ $details[0]->state_name ?? 'NIL' }}
                                            @endif
                                            </td>
                                    </tr>

                                    <tr>
                                    <td>1</td>
                                    <td colspan="2">Serial Number</td>
                                    <td colspan="3">
                                    @if (!empty($details))
                                        {{ data_get($details, '0.employee_id', data_get($details, '0.0.employee_id', 'NIL')) }}
                                    @else
                                    NIL
                                    @endif

                                    </td>
                                </tr>

                                    <tr>
                                        <td>2</td>
                                        <td colspan="2">Name of woman and her father's(or if married, husband's) name</td>
                                        <td colspan="3">@if (isset($details) && count($details))
                                        @if (isset($details) && count($details))
                                        {{ $details[0]->fullname ?? 'NIL' }} <br>
                                        {{ $details[0]->father_name ?? 'NIL' }}
                                    @endif
                                    @endif
                                    </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td colspan="2">Date of appointment</td>
                                        <td colspan="3">
                                        @if (!empty($details))
                                        {{ data_get($details, '0.group_date_of_joining', data_get($details, '0.0.group_date_of_joining', 'NIL')) }}
                                    @else
                                    NIL
                                    @endif
                                        </td>


                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td colspan="2">Nature of work</td>
                                        <td colspan="3">@if (!empty($details))
                                {{ data_get($details, '0.nature_of_work', data_get($details, '0.0.nature_of_work', 'NIL')) }}
                                    @endif                                    </tr>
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

                                        @php
                            use Carbon\Carbon;

                            $empDetails = $details[0]->emp_details ?? [];

                            // Get monthly start date
                            $monthlyStartDate = !empty($details[0]->monthly_start_date) ? Carbon::parse($details[0]->monthly_start_date) : now();

                            // Get the year from the monthly start date
                            $year = $monthlyStartDate->format('Y');

                            // Optional: Keep maternity date logic for remarks
                            $maternityStartDate = !empty($details[0]->maternity_start_date) ? Carbon::parse($details[0]->maternity_start_date) : null;
                            $maternityEndDate = !empty($details[0]->maternity_end_date) ? Carbon::parse($details[0]->maternity_end_date) : null;

                            for ($i = 0; $i < 12; $i++) {
                                $currentMonth = Carbon::create($year, 1, 1)->addMonths($i);
                                $monthYear = $currentMonth->format('Y-m'); // e.g., 2025-01
                                $monthName = $currentMonth->format('M-Y'); // Jan-2025

                                $laidOffDays = isset($empDetails[$monthYear]['laid_off_days']) ? $empDetails[$monthYear]['laid_off_days'] : null;
                                $loCount = isset($empDetails[$monthYear]['lo_count']) ? $empDetails[$monthYear]['lo_count'] : null;

                                if ($laidOffDays === null || $loCount === null) {
                                    $laidOffDays = "-";
                                    $loCount = "-";
                                }

                                if ($loCount === 0) {
                                    $loCount = "NIL";
                                }

                                if ($laidOffDays !== "-" && $loCount !== "-") {
                                    $laidOffDays = is_numeric($laidOffDays) ? (int) $laidOffDays : 0;
                                    $loCount = is_numeric($loCount) ? (int) $loCount : 0;
                                    $totalDays = $laidOffDays + $loCount;
                                } else {
                                    $totalDays = "-";
                                }

                                if ($maternityEndDate && $currentMonth->gt($maternityEndDate)) {
                                    $laidOffDays = "-";
                                    $loCount = "-";
                                    $totalDays = "-";
                                    $remarks = "";
                                } else {
                                    $isMaternity = $maternityStartDate && $maternityEndDate && $currentMonth->between($maternityStartDate, $maternityEndDate);
                                    $remarks = $isMaternity ? '' : '';
                                }
                                @endphp

                                <tr style="text-align: center;">
                                    <td></td>
                                    <td>{{ $monthName }}</td>
                                    <td>{{ $laidOffDays }}</td>
                                    <td>{{ $loCount }}</td>
                                    <td>-</td>
                                    <td colspan="1">{{ $remarks }}</td>
                                </tr>

                                @php } @endphp
                                    <tr>
                                        <td>6</td>
                                        <td colspan="4">Date on which the woman gives notice under section 6</td>
                                        <td>{{ ($date = data_get($details, '0.women_notice_date', data_get($details, '0.0.women_notice_date'))) ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td colspan="4">Date of discharge/ dismissal, if any</td>
                                        <td>{{ ($date = data_get($details, '0.discharge_date', data_get($details, '0.0.discharge_date'))) ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}</td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td colspan="4">Date of production of proof of pregnancy under section 6</td>
                                        <td>{{ ($date = data_get($details, '0.pregnancy_proof_date', data_get($details, '0.0.pregnancy_proof_date'))) ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}</td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td colspan="4">Date of birth of child</td>
                                        <td>{{ ($date = data_get($details, '0.child_birth_date', data_get($details, '0.0.child_birth_date'))) ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}</td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td colspan="4">Date of production of proof of delivery/ miscarriage/ death</td>
                                        <td>{{ ($date = data_get($details, '0.proof_of_delivery_date', data_get($details, '0.0.proof_of_delivery_date'))) ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}</td>
                                    </tr>
                                    <tr>
                                        <td>11</td>
                                        <td colspan="4">Date of production of proof of illness referred to in section 10</td>
                                        <td>{{ ($date = data_get($details, '0.proof_illness_date', data_get($details, '0.0.proof_illness_date'))) ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}</td>
                                    </tr>
                                    <tr>
                                        <td>12</td>
                                        <td colspan="4">Date with amount of maternity benefit paid in advance of expected delivery</td>
                                        <td>
                                            {{ 
                                                ($date = data_get($details, '0.maternit_benefit_paid_date', data_get($details, '0.0.maternit_benefit_paid_date'))) 
                                                ? \Carbon\Carbon::parse($date)->format('d-M-Y') 
                                                : 'NIL' 
                                            }}
                                            <br>
                                            {{ 
                                                ($amount = data_get($details, '0.benefit_amount_paid', data_get($details, '0.0.benefit_amount_paid'))) 
                                                ? number_format($amount, 2) 
                                                : 'NIL' 
                                            }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>13</td>
                                        <td colspan="4">Date with the amount of subsequent payment of maternity benefit</td>
                                        <td>
                                            {{ 
                                                ($date = data_get($details, '0.subsequent_payment_date', data_get($details, '0.0.subsequent_payment_date'))) 
                                                ? \Carbon\Carbon::parse($date)->format('d-M-Y') 
                                                : 'NIL' 
                                            }}
                                            <br>
                                            {{ 
                                                ($amount = data_get($details, '0.subsequent_amount_paid', data_get($details, '0.0.subsequent_amount_paid'))) 
                                                ? number_format($amount, 2) 
                                                : 'NIL' 
                                            }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>14</td>
                                        <td colspan="4">Date with the amount of bonus, if paid under section 8</td>
                                        <td>
                                            {{ 
                                                ($date = data_get($details, '0.bonus_date', data_get($details, '0.0.bonus_date'))) 
                                                ? \Carbon\Carbon::parse($date)->format('d-M-Y') 
                                                : 'NIL' 
                                            }}
                                            <br>
                                            {{ 
                                                ($bonusAmount = data_get($details, '0.bonus_paid', data_get($details, '0.0.bonus_paid'))) 
                                                ? number_format($bonusAmount, 2) 
                                                : 'NIL' 
                                            }}
                                        </td>
                                    </tr>

                                   
                                    <tr>
                                        <td>14</td>
                                        <td colspan="4">Date with the amount of wages paid on account of leave under section 9</td>
                                        <td>
                                            {{ 
                                                ($date = data_get($details, '0.wages_paid_date', data_get($details, '0.0.wages_paid_date'))) 
                                                ? \Carbon\Carbon::parse($date)->format('d-M-Y') 
                                                : 'NIL' 
                                            }}
                                            <br>
                                            {{ 
                                                ($bonusAmount = data_get($details, '0.wages_paid_sec_9', data_get($details, '0.0.wages_paid_sec_9'))) 
                                                ? number_format($bonusAmount, 2) 
                                                : 'NIL' 
                                            }}
                                        </td>
                                    </tr> 
                                    <tr>
                                        <td>14</td>
                                        <td colspan="4">Date with the amount of wages paid on account of leave under section 10 and period of leave granted</td>
                                        <td>
                                            {{ 
                                                ($date = data_get($details, '0.leave_granted_date', data_get($details, '0.0.leave_granted_date'))) 
                                                ? \Carbon\Carbon::parse($date)->format('d-M-Y') 
                                                : 'NIL' 
                                            }}
                                            <br>
                                            {{ 
                                                ($bonusAmount = data_get($details, '0.wages_paid_sec_10', data_get($details, '0.0.wages_paid_sec_10'))) 
                                                ? number_format($bonusAmount, 2) 
                                                : 'NIL' 
                                            }}
                                        </td>
                                    </tr>    <tr>
                                        <td>17</td>
                                        <td colspan="4">Name of the person nominated by the woman under section 6</td>
                                        <td>{{ data_get($details, '0.nominated_person_name', data_get($details, '0.0.nominated_person_name', 'NIL')) }}</td>
                                    </tr>
                                    <tr>
                                        <td>18</td>
                                        <td colspan="4">If the woman dies, the date of her death, the name of the person to whom maternity benefit and/or other amount was paid, the amount thereof, and the date of payment</td>
                                        <td>{{ data_get($details, '0.join_benefit_one_name', data_get($details, '0.0.join_benefit_one_name', 'NIL')) }}</td>
                                    </tr>
                                    <tr>
                                        <td>19</td>
                                        <td colspan="4">If the woman dies and the child survives, the name of the person to whom the amount of maternity benefit was paid on behalf of the child and the period for which it was paid</td>
                                        <td>{{ data_get($details, '0.join_benefit_two_name', data_get($details, '0.0.join_benefit_two_name', 'NIL')) }}</td>
                                    </tr>
                                    <tr>
                                        <td>20</td>
                                        <td colspan="4">Signature of the employer of the establishment authenticating the entries in the muster-roll</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>21</td>
                                        <td colspan="4">Remarks column for the use of the Inspector</td>
                                        <td>{{ data_get($details, '0.maternity_remarks', data_get($details, '0.0.maternity_remarks', 'NIL')) }}</td>
                                    </tr>

                                    <tr>
                                        <td colspan="6" style="font-weight: bold;">Note * TF - Transfer From , TT - Transfer To , DOL - Date of Leaving</td>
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


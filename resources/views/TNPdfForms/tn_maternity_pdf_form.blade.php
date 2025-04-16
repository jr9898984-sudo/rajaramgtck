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
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%; font-size: 12px;">

                                    <tr>
                                        <th colspan="7" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM 'A' <br>&nbsp; (See Sub-rule (1) of rule 3)
                                            <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            Muster Roll <br>
                                            The Maternity Benefit Act, 1961 And (Tamil Nadu) Rules, 1967
                                            </span>
                                        </th>
                                    </tr>

                                <tbody>
                                    <tr>
                                        <td colspan="3"  style="font-weight: bold;text-align: left;" >Name and Address of Establishment</td>
                                        <td colspan="4"  style=" text-align: left;"> @if (isset($details) && count($details))
                                                <h2>{{ $details[0]->company_name ?? 'NIL' }}</h2>
                                                {{ $details[0]->branch_address ?? 'NIL' }} - 
                                                {{ $details[0]->location_code ?? 'NIL' }}, 
                                                {{ $details[0]->state_name ?? 'NIL' }}
                                            @endif
                                            </td>
                                    </tr>
                                    <tr>
                                    <th>1</th>
                                    <th colspan="2"style="text-align: left;">Name of woman and age
                                    </th>
                                    <td colspan="4" style="text-align: left;">
                                    @if (isset($details) && count($details))
                                        {{ $details[0]->fullname ?? 'NIL' }} <br>
                                        {{ $details[0]->father_name ?? 'NIL' }}
                                    @endif

                                    </td>
                                </tr>
                                <tr>
                                    <th>1(a)</th>
                                    <th colspan="2"style="text-align: left;">Emp. ID</th>
                                    </td>
                                    <td colspan="4" style="text-align: left;">
                                    @if (!empty($details))
                                        {{ data_get($details, '0.employee_id', data_get($details, '0.0.employee_id', 'NIL')) }}
                                    @else
                                    NIL
                                    @endif
                                    </td>
                                </tr>

                                    <tr>
                                        <th>2</th>
                                        <th colspan="2"style="text-align: left;">Name of husband or father</th>
                                        <td colspan="4" style="text-align: left;"> @if (!empty($details))
                                        {{ data_get($details, '0.father_name', data_get($details, '0.0.father_name', 'NIL')) }}
                                    @endif
                                    </td>
                                    </tr>
                                    <tr>
                                        <th>3</th>
                                        <th colspan="2" style="text-align: left;">Nature of work</th>
                                        <td colspan="4" style="text-align: left;">@if (!empty($details))
                                {{ data_get($details, '0.nature_of_work', data_get($details, '0.0.nature_of_work', 'NIL')) }}
                                    @endif

                                   </td>


                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <th colspan="2" style="text-align: left;">Date on which employed</th>
                                            <td colspan="4" style="text-align: left;">  @if (!empty($details))
                                        @php
                                            $joiningDate = data_get($details, '0.group_date_of_joining', data_get($details, '0.0.group_date_of_joining'));
                                        @endphp

                                        {{ $joiningDate ? \Carbon\Carbon::parse($joiningDate)->format('d-M-Y') : 'NIL' }}
                                    @endif
                                    </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <th colspan="6" style="text-align: left;">Dates with month and year in which she is employed, laid off or not employed</th>
                                    </tr>



                                               
                                           <tr style="text-align: center;">
                                                <td></td>
                                                <td>Months</td>
                                                <td>No. of days employed</td>
                                                <td>No. of days laid off</td>
                                                <td>No. of days not employed</td>
                                                <td  colspan="2">Remarks</td>
                                            </tr>

                                            @php
                                                use Carbon\Carbon;

                                                // Safely get employee details (mapped data with monthly keys)
                                                $empDetails = $details[0]->emp_details ?? [];

                                                // Define maternity start and end dates
                                                $maternityStartDate = !empty($details[0]->maternity_start_date) ? Carbon::parse($details[0]->maternity_start_date) : null;
                                                $maternityEndDate = !empty($details[0]->maternity_end_date) ? Carbon::parse($details[0]->maternity_end_date) : null;

                                                // Get current year from maternity start or system date
                                                $year = $maternityStartDate ? $maternityStartDate->format('Y') : now()->format('Y');

                                                for ($i = 0; $i < 12; $i++) {
                                                    $currentMonth = Carbon::create($year, 1, 1)->addMonths($i);
                                                    $monthYear = $currentMonth->format('Y-m'); // e.g., 2025-01
                                                    $monthName = $currentMonth->format('F');

                                                    // Check if data exists for this month
                                                    $laidOffDays = isset($empDetails[$monthYear]['laid_off_days']) ? $empDetails[$monthYear]['laid_off_days'] : null;
                                                    $loCount = isset($empDetails[$monthYear]['lo_count']) ? $empDetails[$monthYear]['lo_count'] : null;

                                                    // If no data exists for this month, display "-"
                                                    if ($laidOffDays === null || $loCount === null) {
                                                        $laidOffDays = "-";
                                                        $loCount = "-";
                                                    }

                                                    // If loCount is 0 for the existing month, display "NIL"
                                                    if ($loCount === 0) {
                                                        $loCount = "NIL";
                                                    }

                                                    // Calculate total days (only if laidOffDays and loCount are numeric)
                                                    if ($laidOffDays !== "-" && $loCount !== "-") {
                                                        // Ensure the values are numeric for total days calculation
                                                        $laidOffDays = is_numeric($laidOffDays) ? (int) $laidOffDays : 0;
                                                        $loCount = is_numeric($loCount) ? (int) $loCount : 0;
                                                        $totalDays = $laidOffDays + $loCount; // This will now work without errors
                                                    } else {
                                                        $totalDays = "-";
                                                    }

                                                    // Check if the month is after the maternity end date
                                                    if ($maternityEndDate && $currentMonth->gt($maternityEndDate)) {
                                                        // After the maternity end date, display hyphen for all fields
                                                        $laidOffDays = "-";
                                                        $loCount = "-";
                                                        $totalDays = "-";
                                                        $remarks = "";
                                                    } else {
                                                        // Check if month is within maternity range
                                                        $isMaternity = $maternityStartDate && $maternityEndDate && $currentMonth->between($maternityStartDate, $maternityEndDate);
                                                        $remarks = $isMaternity ? 'Maternity Period' : '';
                                                    }
                                            @endphp

                                            <tr style="text-align: center;">
                                                <td></td>
                                                <td>{{ $monthName }}</td>
                                                <td>{{ $laidOffDays }}</td>
                                                <td>{{ $loCount }}</td>
                                                <td>-</td>
                                                <td  colspan="2">{{ $remarks }}</td>
                                            </tr>

                                            @php
                                                }
                                            @endphp

                                            <tr>
                                                <th>6</th>
                                                <th colspan="4" style="text-align: left;">Date of giving notice of pregnancy</th>
                                                <td colspan="2">
                                                    @php
                                                        $date = data_get($details, '0.women_notice_date', data_get($details, '0.0.women_notice_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>7</th>
                                                <th colspan="4" style="text-align: left;">Date of giving notice of delivery</th>
                                                <td colspan="2">
                                                    @php
                                                        $date = data_get($details, '0.proof_of_delivery_date', data_get($details, '0.0.proof_of_delivery_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>8</th>
                                                <th colspan="4" style="text-align: left;">Date of production of proof of birth</th>
                                                <td colspan="2">
                                                    @php
                                                        $date = data_get($details, '0.proof_illness_date', data_get($details, '0.0.proof_illness_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>9</th>
                                                <th colspan="4" style="text-align: left;">Date of production of proof of death, if any</th>
                                                <td colspan="2">
                                                    @php
                                                        $date = data_get($details, '0.women_died_date', data_get($details, '0.0.women_died_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>10</th>
                                                <th colspan="4" style="text-align: left;">Date on which payment was made</th>
                                                <th colspan="1">Amount</th>
                                                <th colspan="1">Date</th>
                                            </tr>

                                            <tr>
                                                <th>(a)</th>
                                                <th colspan="4" style="text-align: left;">Maternity benefit paid in advance, of expected delivery</th>
                                                <td colspan="1">NIL</td>
                                                <td colspan="1">
                                                    @php
                                                        $date = data_get($details, '0.maternit_benefit_paid_date', data_get($details, '0.0.maternit_benefit_paid_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>(b)</th>
                                                <th colspan="4" style="text-align: left;">Subsequent payment of maternity benefit</th>
                                                <td colspan="1">NIL</td>
                                                <td colspan="1">
                                                    @php
                                                        $date = data_get($details, '0.subsequent_payment_date', data_get($details, '0.0.subsequent_payment_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>(c)</th>
                                                <th colspan="4" style="text-align: left;">Bonus</th>
                                                <td colspan="1">NIL</td>
                                                <td colspan="1">
                                                    @php
                                                        $date = data_get($details, '0.bonus_date', data_get($details, '0.0.bonus_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>(d)</th>
                                                <th colspan="4" style="text-align: left;">Leave wages as per Section 9</th>
                                                <td colspan="1">NIL</td>
                                                <td colspan="1">
                                                    @php
                                                        $date = data_get($details, '0.wages_paid_date', data_get($details, '0.0.wages_paid_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>(e)</th>
                                                <th colspan="4" style="text-align: left;">Leave wages as per Section 10</th>
                                                <td colspan="1">NIL</td>
                                                <td colspan="1">
                                                    @php
                                                        $date = data_get($details, '0.leave_granted_date', data_get($details, '0.0.leave_granted_date'));
                                                    @endphp
                                                    {{ $date ? \Carbon\Carbon::parse($date)->format('d-M-Y') : 'NIL' }}
                                                </td>
                                            </tr>

                                        <td colspan="7" style="font-weight: bold;text-align: left;">Note * TF - Transfer From , TT - Transfer To , DOL - Date of Leaving</td>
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


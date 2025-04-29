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
                                            <th colspan="9" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                FORM U <br>&nbsp;  COMBINED ANNUAL RETURN							
                                                <span style="font-weight: normal; font-size: 14px;"><br>
                                                [See Rule 24(9-C) of Karnataka Shops & Commercial Establishment Rules, 1963]	<br>
                                                In lieu of													                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                        <td style="border: 1px solid black;" colspan="2">1</td>
                                            <td colspan="7" style="text-align: left; border: 1px solid black;">
                                                Forms I and II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black;" colspan="2">2</td>
                                            <td colspan="7" style="text-align: left; border: 1px solid black;">
                                                Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black;" colspan="2">3</td>
                                            <td colspan="7" style="text-align: left; border: 1px solid black;">
                                                Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black;" colspan="2">4</td>
                                            <td colspan="7" style="text-align: left; border: 1px solid black;">
                                                Form XIII of Rule 43; Forms XVII, XVIII, XIX, XX, XXI, XXII of Rule 46(2)(a), (c) and (d) of the Inter-State Migrant Workmen (Regulation of Employment and Conditions of Service) Karnataka Rules, 1981
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black;" colspan="2">Name of the Establishment</td>
                                            <td colspan="7" style="text-align: left; border: 1px solid black;">
                                            @if (isset($Establishmentdetails) && $Establishmentdetails->isNotEmpty())
                                            @php
                                                $branch = $Establishmentdetails->first();
                                            @endphp
                                            {{ isset($branch->company_name) ? $branch->company_name : '' }}, 
                                            {{ isset($branch->branch_address) ? $branch->branch_address : '' }} - 
                                            {{ isset($branch->location_code) ? $branch->location_code : '' }}, 
                                            {{ isset($branch->state_name) ? $branch->state_name : '' }}
                                        @else
                                            No establishment details available
                                        @endif

                                            </td>
                                        </tr>


                                    <tbody>
                                        <tr>
                                            <th style="text-align: left; border: 1px solid black;" colspan="3">    Day in a Year {{ isset($year) ? $year : 'Year not set' }}    </th>
                                            <th style="text-align: center; border: 1px solid black;"  colspan="1">Sunday</th>
                                            <th style="text-align: center; border: 1px solid black;"  colspan="2">Saturday</th>
                                            <th style="text-align: center; border: 1px solid black;"  colspan="1">Holiday</th>
                                            <th style="text-align: center; border: 1px solid black;"  colspan="2">Total days during the Year</th>
                                        </tr>
                                        <tr>
                                        <td style="text-align: center; border: 1px solid black;" colspan="3">{{ isset($totalDays) ? $totalDays : ' NIL' }} </td>
                                        <td style="text-align: center; border: 1px solid black;" colspan="1">{{ isset($totalSundays) ? $totalSundays : ' NIL' }} </td>
                                        <td style="text-align: center; border: 1px solid black;" colspan="2">{{ isset($totalSaturdays) ? $totalSaturdays : ' NIL' }} </td>
                                        <td style="text-align: center; border: 1px solid black;" colspan="1">{{ isset($totalHolidays) ? $totalHolidays : ' NIL' }} </td>
                                        <td style="text-align: center; border: 1px solid black;" colspan="2">{{ isset($totalWorkingDays) ? $totalWorkingDays : ' NIL' }} </td>
                                    </tr>
                                        <tr>
                                        <th style="" colspan="9"></th>
                                        </tr>
                                       
                                        <tr>
                                            <th style="text-align: left; border: 1px solid black;" colspan="3">Particulars</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">Men</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">Women</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">Total</th>
                                            @php
                                            // Calculate total days in the year
                                            $totalDaysInYear = \Carbon\Carbon::createFromDate($year, 1, 1)->isLeapYear() ? 366 : 365;

                                            // Initialize overall total counters
                                            $totalMaleDays = 0;
                                            $totalFemaleDays = 0;
                                            $totalMaleHours = 0;
                                            $totalFemaleHours = 0;
                                            $totalMaleGross = 0;
                                            $totalFemaleGross = 0;
                                        @endphp

                                        @for ($month = 1; $month <= 12; $month++)
                                            <!-- Days in Month Column -->
                                            @php
                                                $monthnumber = \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth;
                                                $attPayDetails = isset($mergedData["$year-" . str_pad($month, 2, '0', STR_PAD_LEFT)]) 
                                                    ? $mergedData["$year-" . str_pad($month, 2, '0', STR_PAD_LEFT)] 
                                                    : [];
                                            @endphp

                                            @if (!empty($attPayDetails))
                                                @foreach ($attPayDetails as $details)
                                                    @php
                                                        $maleCount = isset($details['total_male_count']) ? $details['total_male_count'] : 0;
                                                        $femaleCount = isset($details['total_female_count']) ? $details['total_female_count'] : 0;
                                                        $maleWages = isset($details['total_male_earned_wages']) ? $details['total_male_earned_wages'] : 0;
                                                        $femaleWages = isset($details['total_female_earned_wages']) ? $details['total_female_earned_wages'] : 0;

                                                        // Calculate totals using isset values
                                                        $totalMaleDays += $maleCount * $monthnumber;
                                                        $totalMaleHours += $maleCount * $monthnumber * 8; // 8 hours per day for males
                                                        $totalFemaleDays += $femaleCount * $monthnumber;
                                                        $totalFemaleHours += $femaleCount * $monthnumber * 8; // 8 hours per day for females
                                                        $totalMaleGross += $maleWages;
                                                        $totalFemaleGross += $femaleWages;
                                                    @endphp
                                                @endforeach
                                            @endif
                                        @endfor


                                                <!-- Display Total Days -->
                                                <tr>
                                                    <td style="text-align: left; border: 1px solid black;" colspan="3">No of days</td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($totalMaleDays) && $totalMaleDays !== 0 ? $totalMaleDays : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($totalFemaleDays) && $totalFemaleDays !== 0 ? $totalFemaleDays : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ (isset($totalMaleDays) && isset($totalFemaleDays)) ? ($totalMaleDays + $totalFemaleDays) : 'NIL' }}
                                                    </td>
                                                </tr>

                                             <!-- Display Total Man Hours Worked -->
                                                        <tr>
                                                            <td style="text-align: left; border: 1px solid black;" colspan="3">No of man hours worked during the year</td>
                                                            
                                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                                {{ isset($totalMaleHours) && $totalMaleHours !== 0 ? $totalMaleHours : 'NIL' }}
                                                            </td>
                                                            
                                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                                {{ isset($totalFemaleHours) && $totalFemaleHours !== 0 ? $totalFemaleHours : 'NIL' }}
                                                            </td>
                                                            
                                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                                {{ (isset($totalMaleHours) ? $totalMaleHours : 0) + (isset($totalFemaleHours) ? $totalFemaleHours : 0) }}
                                                            </td>
                                                        </tr>


                                                <!-- Display Total Hours Worked including OT -->
                                                <tr>
                                                    <td style="text-align: left; border: 1px solid black;" colspan="3">No of hours worked including OT during the year</td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($total_male_ot) && $total_male_ot !== 0 ? $total_male_ot : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($total_female_ot) && $total_female_ot !== 0 ? $total_female_ot : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ ($total_male_ot !== 0 ? $total_male_ot : 0) + ($total_female_ot !== 0 ? $total_female_ot : 0) }}
                                                    </td>
                                                </tr>

                                                <!-- Display Total Salary/Wages Paid -->
                                                <tr>
                                                    <td style="text-align: left; border: 1px solid black;" colspan="3">Total amount of salary/wages paid including</td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($totalMaleGross) && $totalMaleGross !== 0 ? $totalMaleGross : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($totalFemaleGross) && $totalFemaleGross !== 0 ? $totalFemaleGross : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ (isset($totalMaleGross) && isset($totalFemaleGross)) ? ($totalMaleGross + $totalFemaleGross) : 'NIL' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="" colspan="9"></td>
                                                </tr>

                                                @php
                                                    // Initialize overall total counters for Jan 1st and Dec 31st data
                                                    $maleCountJan1 = 0;
                                                    $femaleCountJan1 = 0;
                                                    $totalCountJan1 = 0;

                                                    $maleCountDec31 = 0;
                                                    $femaleCountDec31 = 0;
                                                    $totalCountDec31 = 0;

                                                    // Get the Carbon date object for January 1st and December 31st of the given year
                                                    $janFirstDate = \Carbon\Carbon::createFromDate($year, 1, 1);
                                                    $decLastDate = \Carbon\Carbon::createFromDate($year, 12, 31);
                                                @endphp

                                                @for ($month = 1; $month <= 12; $month++)
                                                    @php
                                                        // Check if the current month's data exists in mergedData
                                                        $attPayDetails = $mergedData["$year-" . str_pad($month, 2, '0', STR_PAD_LEFT)] ?? [];
                                                    @endphp

                                                    @if($attPayDetails)
                                                        @foreach ($attPayDetails as $details)
                                                            <!-- For January 1st, count the number of males and females -->
                                                            @if ($janFirstDate->month == $month)
                                                                @php
                                                                    $maleCountJan1 += isset($details['total_male_count']) ? $details['total_male_count'] : 0;
                                                                    $femaleCountJan1 += isset($details['total_female_count']) ? $details['total_female_count'] : 0;
                                                                    $totalCountJan1 = $maleCountJan1 + $femaleCountJan1;
                                                                @endphp
                                                            @endif

                                                            <!-- For December 31st, count the number of males and females -->
                                                            @if ($decLastDate->month == $month)
                                                                @php
                                                                    $maleCountDec31 += isset($details['total_male_count']) ? $details['total_male_count'] : 0;
                                                                    $femaleCountDec31 += isset($details['total_female_count']) ? $details['total_female_count'] : 0;
                                                                    $totalCountDec31 = $maleCountDec31 + $femaleCountDec31;
                                                                @endphp
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                @endfor

                                                <!-- Display Employee Counts for January 1st -->
                                                <tr>
                                                    <th style="text-align: left; border: 1px solid black;" colspan="3">No of employees</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">Male</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">Female</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">Total</th>
                                                </tr>

                                                <tr>
                                                <td style="text-align: left; border: 1px solid black;" colspan="3">As on 1st Jan-{{ $year }}</td>
                                                <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                    {{ isset($maleCountJan1) && $maleCountJan1 !== 0 ? $maleCountJan1 : 'NIL' }}
                                                </td>
                                                <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                    {{ isset($femaleCountJan1) && $femaleCountJan1 !== 0 ? $femaleCountJan1 : 'NIL' }}
                                                </td>
                                                <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                    {{ isset($totalCountJan1) && $totalCountJan1 !== 0 ? $totalCountJan1 : 'NIL' }}
                                                </td>
                                            </tr>

                                            <!-- Display Employee Counts for December 31st -->
                                            <tr>
                                                <td style="text-align: left; border: 1px solid black;" colspan="3">As on 31st Dec-{{ $year }}</td>
                                                <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                    {{ isset($maleCountDec31) && $maleCountDec31 !== 0 ? $maleCountDec31 : 'NIL' }}
                                                </td>
                                                <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                    {{ isset($femaleCountDec31) && $femaleCountDec31 !== 0 ? $femaleCountDec31 : 'NIL' }}
                                                </td>
                                                <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                    {{ isset($totalCountDec31) && $totalCountDec31 !== 0 ? $totalCountDec31 : 'NIL' }}
                                                </td>
                                            </tr>



                                                <tr>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="9"></th>
                                                </tr>
                                                <tr>
                                                    <th style="text-align: left; border: 1px solid black;">Months</th>
                                                    <th style="text-align: center; border: 1px solid black;">Days</th>
                                                    <th style="text-align: center; border: 1px solid black;">No.of Male Employees</th>
                                                    <th style="text-align: center; border: 1px solid black;">No.of days</th>
                                                    <th style="text-align: center; border: 1px solid black;">No.of Female Employees</th>
                                                    <th style="text-align: center; border: 1px solid black;">No.of days</th>
                                                    <th style="text-align: center; border: 1px solid black;">Male Gross</th>
                                                    <th style="text-align: center; border: 1px solid black;">Female Gross</th>
                                                    <th style="text-align: center; border: 1px solid black;">Maternity</th>
                                                </tr>
                                                @php
                                                // Initialize overall total counters
                                                $totalMalecount = 0;
                                                $totalFeMalecount = 0;
                                                $totalMaleDays = 0;
                                                $totalFemaleDays = 0;
                                                $totalMaleGross = 0;
                                                $totalFemaleGross = 0;
                                                $totalMaternitySum = 0;
                                            @endphp

                                            @for ($month = 1; $month <= 12; $month++)
                                                <tr>
                                                    <!-- Month Column -->
                                                    <th style="text-align: left; border: 1px solid black;">
                                                        {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('M-y') }}
                                                    </th>

                                                    <!-- Days in Month Column -->
                                                    @php
                                                        $monthnumber = \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth;
                                                    @endphp
                                                    <td style="text-align: center; border: 1px solid black;">{{ $monthnumber }}</td>

                                                    <!-- Monthly Counters -->
                                                    @php
                                                        $monthlyMaternitySum = 0;
                                                        $monthlyMaleCount = 0;
                                                        $monthlyFemaleCount = 0;
                                                        $monthlyMaleDays = 0;
                                                        $monthlyFemaleDays = 0;
                                                        $monthlyMaleGross = 0;
                                                        $monthlyFemaleGross = 0;
                                                    @endphp

                                                    @php
                                                        $attPayDetails = $mergedData["$year-" . str_pad($month, 2, '0', STR_PAD_LEFT)] ?? [];
                                                    @endphp

                                                    @if(!empty($attPayDetails))
                                                        @foreach ($attPayDetails as $details)
                                                            <!-- Male Count -->
                                                            @php
                                                                $maleCount = isset($details['total_male_count']) ? $details['total_male_count'] : 0;
                                                                $maleEarnedWages = isset($details['total_male_earned_wages']) ? $details['total_male_earned_wages'] : 0;

                                                                $monthlyMaleCount += $maleCount;
                                                                $monthlyMaleDays += $maleCount * $monthnumber;
                                                                $monthlyMaleGross += $maleEarnedWages;
                                                            @endphp
                                                            <td style="text-align: center; border: 1px solid black;">
                                                                {{ $maleCount > 0 ? $maleCount : 'NIL' }}
                                                            </td>             
                                                            <td style="text-align: center; border: 1px solid black;">{{ $monthlyMaleDays !== 0 ? $monthlyMaleDays : 'NIL' }}</td>

                                                            <!-- Female Count -->
                                                            @php
                                                                $femaleCount = isset($details['total_female_count']) ? $details['total_female_count'] : 0;
                                                                $femaleEarnedWages = isset($details['total_female_earned_wages']) ? $details['total_female_earned_wages'] : 0;
                                                                $maternitySum = isset($details['maternity_sum']) ? $details['maternity_sum'] : 0;

                                                                $monthlyFemaleCount += $femaleCount;
                                                                $monthlyFemaleDays += $femaleCount * $monthnumber;
                                                                $monthlyFemaleGross += $femaleEarnedWages;
                                                                $monthlyMaternitySum += $maternitySum;
                                                            @endphp
                                                            <td style="text-align: center; border: 1px solid black;">{{ $femaleCount > 0 ? $femaleCount : 'NIL' }}</td>
                                                            <td style="text-align: center; border: 1px solid black;">{{ $monthlyFemaleDays !== 0 ? $monthlyFemaleDays : 'NIL' }}</td>

                                                            <!-- Male Gross Wages -->
                                                            <td style="text-align: center; border: 1px solid black;">
                                                                {{ $maleEarnedWages > 0 ? $maleEarnedWages : 'NIL' }}
                                                            </td> 

                                                            <!-- Female Gross Wages -->
                                                            <td style="text-align: center; border: 1px solid black;">
                                                                {{ $femaleEarnedWages > 0 ? $femaleEarnedWages : 'NIL' }}
                                                            </td>

                                                            <!-- Maternity -->
                                                            <td style="text-align: center; border: 1px solid black;">
                                                                {{ $maternitySum > 0 ? $maternitySum : 'NIL' }}
                                                            </td>
                                                        @endforeach
                                                    @else
                                                        <!-- No Data for the Month -->
                                                        <td style="text-align: center; border: 1px solid black;">NIL</td>
                                                        <td style="text-align: center; border: 1px solid black;">NIL</td>
                                                        <td style="text-align: center; border: 1px solid black;">NIL</td>
                                                        <td style="text-align: center; border: 1px solid black;">NIL</td>
                                                        <td style="text-align: center; border: 1px solid black;">NIL</td>
                                                        <td style="text-align: center; border: 1px solid black;">NIL</td>
                                                        <td style="text-align: center; border: 1px solid black;">NIL</td>
                                                    @endif

                                                    <!-- Add Monthly Totals to Overall Totals -->
                                                    @php
                                                        $totalMalecount += $monthlyMaleCount;
                                                        $totalFeMalecount += $monthlyFemaleCount;
                                                        $totalMaleDays += $monthlyMaleDays;
                                                        $totalFemaleDays += $monthlyFemaleDays;
                                                        $totalMaleGross += $monthlyMaleGross;
                                                        $totalFemaleGross += $monthlyFemaleGross;
                                                        $totalMaternitySum  +=  $monthlyMaternitySum;
                                                    @endphp
                                                </tr>
                                            @endfor


                                            <tr>
                                                <th style="text-align: left; border: 1px solid black;">Total</th>
                                                <td style="text-align: center; border: 1px solid black;">{{ $totalDaysInYear }}</td>
                                                <td style="text-align: center; border: 1px solid black;">{{ isset($totalMalecount) && $totalMalecount !== 0 ? $totalMalecount : 'NIL' }}</td>
                                                <td style="text-align: center; border: 1px solid black;">{{ isset($totalMaleDays) && $totalMaleDays !== 0 ? $totalMaleDays : 'NIL' }}</td>
                                                <td style="text-align: center; border: 1px solid black;">{{ isset($totalFeMalecount) && $totalFeMalecount !== 0 ? $totalFeMalecount : 'NIL' }}</td>
                                                <td style="text-align: center; border: 1px solid black;">{{ isset($totalFemaleDays) && $totalFemaleDays !== 0 ? $totalFemaleDays : 'NIL' }}</td>
                                                <td style="text-align: center; border: 1px solid black;">{{ isset($totalMaleGross) && $totalMaleGross !== 0 ? $totalMaleGross : 'NIL' }}</td>
                                                <td style="text-align: center; border: 1px solid black;">{{ isset($totalFemaleGross) && $totalFemaleGross !== 0 ? $totalFemaleGross : 'NIL' }}</td>
                                                <td style="text-align: center; border: 1px solid black;">{{ isset($totalMaternitySum) && $totalMaternitySum !== 0 ? $totalMaternitySum : 'NIL' }}</td>
                                            </tr>


                                                <tr>
                                                    <th style="text-align: left; border: 1px solid black;" colspan="2"></th>
                                                    <th style="text-align: center; border: 1px solid black;">Holidays & Sunday</th>
                                                    <td style="text-align: center; border: 1px solid black;">
                                                        {{ (isset($totalSundays) ? $totalSundays : 0) + (isset($totalHolidays) ? $totalHolidays : 0) !== 0 ? (isset($totalSundays) ? $totalSundays : 0) + (isset($totalHolidays) ? $totalHolidays : 0) : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;"></td>
                                                    <td style="text-align: center; border: 1px solid black;">
                                                        {{ (isset($totalSundays) ? $totalSundays : 0) + (isset($totalHolidays) ? $totalHolidays : 0) !== 0 ? (isset($totalSundays) ? $totalSundays : 0) + (isset($totalHolidays) ? $totalHolidays : 0) : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;"></td>
                                                    <td style="text-align: center; border: 1px solid black;"></td>
                                                    <td style="text-align: center; border: 1px solid black;"></td>
                                                </tr>

                                                <tr>
                                                    <th style="text-align: left; border: 1px solid black;" colspan="2"></th>
                                                    <th style="text-align: center; border: 1px solid black;">Absent</th>
                                                    <td style="text-align: center; border: 1px solid black;">
                                                        {{ isset($totalMaleAbsencesYear) && $totalMaleAbsencesYear !== 0 ? $totalMaleAbsencesYear : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;"></td>
                                                    <td style="text-align: center; border: 1px solid black;">
                                                        {{ isset($totalFemaleAbsencesYear) && $totalFemaleAbsencesYear !== 0 ? $totalFemaleAbsencesYear : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;"></td>
                                                    <td style="text-align: center; border: 1px solid black;"></td>
                                                    <td style="text-align: center; border: 1px solid black;"></td>
                                                </tr>

                                                <tr>
                                                <th style="text-align: left; border: 1px solid black;" colspan="2"></th>
                                                <th style="text-align: center; border: 1px solid black;">Total</th>
                                                @php
                                                    $hS = (isset($totalSundays) ? $totalSundays : 0) + (isset($totalHolidays) ? $totalHolidays : 0);
                                                    $totalMaleDays = isset($totalMaleDays) ? $totalMaleDays : 0;
                                                    $totalFemaleDays = isset($totalFemaleDays) ? $totalFemaleDays : 0;
                                                    $totalMaleAbsencesYear = isset($totalMaleAbsencesYear) ? $totalMaleAbsencesYear : 0;
                                                    $totalFemaleAbsencesYear = isset($totalFemaleAbsencesYear) ? $totalFemaleAbsencesYear : 0;
                                                    $totalMaternitySum = isset($totalMaternitySum) ? $totalMaternitySum : 0;

                                                    $adjustedMaleDays = $totalMaleDays - $hS - $totalMaleAbsencesYear;
                                                    $adjustedFemaleDays = $totalFemaleDays - $hS - $totalFemaleAbsencesYear;
                                                @endphp
                                                <td style="text-align: center; border: 1px solid black;">
                                                    {{ $adjustedMaleDays !== 0 ? $adjustedMaleDays : 'NIL' }}
                                                </td>
                                                <td style="text-align: center; border: 1px solid black;"></td>
                                                <td style="text-align: center; border: 1px solid black;">
                                                    {{ $adjustedFemaleDays !== 0 ? $adjustedFemaleDays : 'NIL' }}
                                                </td>
                                                <td style="text-align: center; border: 1px solid black;"></td>
                                                <td style="text-align: center; border: 1px solid black;"></td>
                                                <td style="text-align: center; border: 1px solid black;">
                                                    {{ $totalMaternitySum !== 0 ? $totalMaternitySum : 'NIL' }}
                                                </td>
                                            </tr>




                                                    <tr>
                                                        <td style="" colspan="9"></td>
                                                    </tr>
                                                
                                                    <tr>
                                                    <th style="text-align: left; border: 1px solid black;" colspan="9">No. of employees whose employment is ceased :</th>
                                                </tr>

                                                <tr>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="4">
                                                        No. of employees discharged / dismissed / terminated / retrenched / resigned / retired during the year
                                                    </th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="1">Amount of Compensation paid</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">No. of employees suspended during the year</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">Amount of subsistence allowance paid</th>
                                                </tr>
                                                @if(isset($finalSuspendedandCompensationData))
                                                @foreach($finalSuspendedandCompensationData as $fscd)
                                                    <tr>
                                                        <!-- No. of employees discharged -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="4">
                                                            {{ isset($fscd['total_employees']) && $fscd['total_employees'] > 0 ? $fscd['total_employees'] : 'NIL' }}
                                                        </td>

                                                        <!-- Amount of Compensation paid -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">
                                                            {{ isset($fscd['total_compensation']) && $fscd['total_compensation'] > 0 ? $fscd['total_compensation'] : 'NIL' }}
                                                        </td>

                                                        <!-- No. of employees suspended -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                            {{ isset($fscd['total_suspended']) && $fscd['total_suspended'] > 0 ? $fscd['total_suspended'] : 'NIL' }}
                                                        </td>

                                                        <!-- Amount of subsistence allowance paid -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                            {{ isset($fscd['total_amount_of_subsistance_allowance_paid']) && $fscd['total_amount_of_subsistance_allowance_paid'] > 0 ? $fscd['total_amount_of_subsistance_allowance_paid'] : 'NIL' }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                @else
                                                <tr>
                                                        <!-- No. of employees discharged -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="4">Nill</td>

                                                        <!-- Amount of Compensation paid -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">Nill</td>

                                                        <!-- No. of employees suspended -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="2">Nill</td>

                                                        <!-- Amount of subsistence allowance paid -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="2">Nill</td>
                                                    </tr>
                                                @endif

                                                    <td style="" colspan="9"></td>
                                                </tr>	
                                                <tr>
                                                <th style="text-align: left; border: 1px solid black;"  colspan="9">Particulars of Earned Leave with Wages :</th>

                                                </tr>
                                                <tr>
                                                    <th style="text-align: left; border: 1px solid black;"  colspan="1"> </th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="1">Category of Employees	</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="1">Total No. of Persons Employed</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">No. of employees eligible for Earned Leave</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">No. of employees availed / granted Earned Leave</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">No. of employees paid wages / salary in lieu of Earned Leave</th>

                                                </tr>
                                            
                                                    
                                                

                                                <!-- Display the accumulated totals after the loop -->
                                                <tr>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="1">i)</td>
                                                    <td style="text-align: left; border: 1px solid black;" colspan="1">Men</td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="1">
                                                        {{ isset($payrollDataonlyforearned['male_count']) && $payrollDataonlyforearned['male_count'] != 0 ? $payrollDataonlyforearned['male_count'] : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($payrollDataonlyforearned['male_count']) && $payrollDataonlyforearned['male_count'] != 0 ? $payrollDataonlyforearned['male_count'] : 'NIL' }}
                                                    </td>

                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($payrollDataonlyforearned['male_pl_leaves_taken']) ? $payrollDataonlyforearned['male_pl_leaves_taken'] : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($payrollDataonlyforearned['male_total_compensation']) ? $payrollDataonlyforearned['male_total_compensation'] : 'NIL' }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="1">ii)</td>
                                                    <td style="text-align: left; border: 1px solid black;" colspan="1">Women</td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="1">
                                                        {{ isset($payrollDataonlyforearned['female_count']) && $payrollDataonlyforearned['female_count'] != 0 ? $payrollDataonlyforearned['female_count'] : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($payrollDataonlyforearned['female_count']) && $payrollDataonlyforearned['female_count'] != 0 ? $payrollDataonlyforearned['female_count'] : 'NIL' }}
                                                    </td>

                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($payrollDataonlyforearned['female_pl_leaves_taken']) ? $payrollDataonlyforearned['female_pl_leaves_taken'] : 'NIL' }}
                                                    </td>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                        {{ isset($payrollDataonlyforearned['female_total_compensation']) ? $payrollDataonlyforearned['female_total_compensation'] : 'NIL' }}
                                                    </td>
                                                </tr>


                                                <tr>
                                                    <td style="" colspan="9"></td>
                                                </tr>	
                                                <tr>
                                                <th style="text-align: left; border: 1px solid black;"  colspan="9">Whether the following Welfare Measures are provided ? </th>

                                                </tr>
                                                <tr>
                                                    <td style="text-align: center; border: 1px solid black;"  colspan="1"> i)</td>
                                                    <th style="text-align: left; border: 1px solid black;" colspan="4">Canteen	</th>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="4">Not Applicable</td>
                                                
                                                </tr>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center; border: 1px solid black;"  colspan="1">ii) </td>
                                                    <th style="text-align: left; border: 1px solid black;" colspan="4">Crenches	</th>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="4"> Not Applicable</td>
                                                </tr>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center; border: 1px solid black;"  colspan="1">iii) </td>
                                                    <th style="text-align: left; border: 1px solid black;" colspan="4">	Shelter,Rest Rooms ad Lunch Rooms</th>
                                                    <td style="text-align: center; border: 1px solid black;" colspan="4">Yes </td>
                                                
                                                </tr>
                                                <tr>
                                                    <td style="" colspan="9"></td>
                                                </tr>	
                                                <tr>
                                                <th style="text-align: left; border: 1px solid black;"  colspan="9">Maternity Benefits : 9-A) Particulars of Maternity Benefits : </th>

                                                </tr>
                                                <tr>
                                            <td style="text-align: center; border: 1px solid black;" colspan="1">1</td>
                                            <th style="text-align: left; border: 1px solid black;" colspan="4">
                                                Total number of Women workers who worked for a period of 160 days in the last 12 months immediately preceding the date of delivery
                                            </th>
                                            <td style="text-align: center; border: 1px solid black;" colspan="4">
                                                {{ isset($womenworkers160daysAfter['employees_not_present_but_had_attendance']) && $womenworkers160daysAfter['employees_not_present_but_had_attendance'] != 0 
                                                    ? $womenworkers160daysAfter['employees_not_present_but_had_attendance'] 
                                                    : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: center; border: 1px solid black;" colspan="1">2</td>
                                            <th style="text-align: left; border: 1px solid black;" colspan="4">
                                                Number of Women workers discharged / dismissed in the last 12 months
                                            </th>
                                            <td style="text-align: center; border: 1px solid black;" colspan="4">
                                                {{ isset($dischargedDismissedWomenWorkersCount) && $dischargedDismissedWomenWorkersCount != 0 
                                                    ? $dischargedDismissedWomenWorkersCount 
                                                    : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: center; border: 1px solid black;" colspan="1">3</td>
                                            <th style="text-align: left; border: 1px solid black;" colspan="4">
                                                Number of Women workers for whom pre-natal confinement and post-natal confinement is provided by the employer free of cost
                                            </th>
                                            <td style="text-align: center; border: 1px solid black;" colspan="4">
                                                {{ isset($womenworkers160daysAfter['total_pre_post_natal_employees']) && $womenworkers160daysAfter['total_pre_post_natal_employees'] != 0 
                                                    ? $womenworkers160daysAfter['total_pre_post_natal_employees'] 
                                                    : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: center; border: 1px solid black;" colspan="1">4</td>
                                            <th style="text-align: left; border: 1px solid black;" colspan="2" rowspan="2">Number of Women Died</th>
                                            <th style="text-align: left; border: 1px solid black;" colspan="2">a. Before Delivery</th>
                                            <td style="text-align: center; border: 1px solid black;" colspan="4">
                                                {{ isset($womenworkers160daysAfter['women_died_before_delivery']) && $womenworkers160daysAfter['women_died_before_delivery'] != 0 
                                                    ? $womenworkers160daysAfter['women_died_before_delivery'] 
                                                    : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: center; border: 1px solid black;" colspan="1"></td>
                                            <th style="text-align: left; border: 1px solid black;" colspan="2">b. After Delivery</th>
                                            <td style="text-align: center; border: 1px solid black;" colspan="4">
                                                {{ isset($womenworkers160daysAfter['women_died_after_delivery']) && $womenworkers160daysAfter['women_died_after_delivery'] != 0 
                                                    ? $womenworkers160daysAfter['women_died_after_delivery'] 
                                                    : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <th style="text-align: left; border: 1px solid black;" colspan="9">9-B) Leave / Additional Leave details :</th>
                                        </tr>

                                        <tr>
                                            <th style="text-align: left; border: 1px solid black;" colspan="1">Item</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="4">No. of women applied for leave</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">Leave sanctioned</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">Leave rejected</th>
                                        </tr>

                                        <tr>
                                            <td style="text-align: left; border: 1px solid black;" colspan="1">Illness (Additional Leave under Sec 10)</td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="4">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->illness_claimed_employees) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->illness_claimed_employees) && $AdditionalLeaveANDMaternitybenefitpaid->illness_claimed_employees != 0 
                                                    ? number_format((float)$AdditionalLeaveANDMaternitybenefitpaid->illness_claimed_employees) 
                                                    : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->illness_leaves_sanctioned) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->illness_leaves_sanctioned) && $AdditionalLeaveANDMaternitybenefitpaid->illness_leaves_sanctioned != 0 
                                                    ? number_format((float)$AdditionalLeaveANDMaternitybenefitpaid->illness_leaves_sanctioned) 
                                                    : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->illness_claims_rejected) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->illness_claims_rejected) && $AdditionalLeaveANDMaternitybenefitpaid->illness_claims_rejected != 0 
                                                    ? number_format((float)$AdditionalLeaveANDMaternitybenefitpaid->illness_claims_rejected) 
                                                    : 'NIL' }}
                                            </td>
                                        </tr>
                                            
                                                                            
                                                                                <tr>
                                            <th style="text-align: left; border: 1px solid black;" colspan="9">C) Maternity benefit paid :</th>
                                        </tr>
                                        <tr>
                                            <th style="text-align: center; border: 1px solid black;" colspan="1">Item</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">No. of claims received</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">No. of Leaves sanctioned</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">No. of claims rejected</th>
                                            <th style="text-align: center; border: 1px solid black;" colspan="2">Total benefit paid in Rupees</th>
                                        </tr>

                                        <tr>
                                            <td style="text-align: left; border: 1px solid black;" colspan="1">Confinement</td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->confinement_claimed_employees) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->confinement_claimed_employees) && $AdditionalLeaveANDMaternitybenefitpaid->confinement_claimed_employees != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->confinement_claimed_employees) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->confinement_leaves_sanctioned) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->confinement_leaves_sanctioned) && $AdditionalLeaveANDMaternitybenefitpaid->confinement_leaves_sanctioned != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->confinement_leaves_sanctioned) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->confinement_claims_rejected) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->confinement_claims_rejected) && $AdditionalLeaveANDMaternitybenefitpaid->confinement_claims_rejected != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->confinement_claims_rejected) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->confinement_total_compensation_paid) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->confinement_total_compensation_paid) && $AdditionalLeaveANDMaternitybenefitpaid->confinement_total_compensation_paid != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->confinement_total_compensation_paid) : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: left; border: 1px solid black;" colspan="1">Miscarriage</td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_claimed_employees) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_claimed_employees) && $AdditionalLeaveANDMaternitybenefitpaid->miscarriage_claimed_employees != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_claimed_employees) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_leaves_sanctioned) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_leaves_sanctioned) && $AdditionalLeaveANDMaternitybenefitpaid->miscarriage_leaves_sanctioned != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_leaves_sanctioned) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_claims_rejected) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_claims_rejected) && $AdditionalLeaveANDMaternitybenefitpaid->miscarriage_claims_rejected != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_claims_rejected) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_total_compensation_paid) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_total_compensation_paid) && $AdditionalLeaveANDMaternitybenefitpaid->miscarriage_total_compensation_paid != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->miscarriage_total_compensation_paid) : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: left; border: 1px solid black;" colspan="1">Illness</td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->illness_claimed_employees) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->illness_claimed_employees) && $AdditionalLeaveANDMaternitybenefitpaid->illness_claimed_employees != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->illness_claimed_employees) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->illness_leaves_sanctioned) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->illness_leaves_sanctioned) && $AdditionalLeaveANDMaternitybenefitpaid->illness_leaves_sanctioned != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->illness_leaves_sanctioned) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->illness_claims_rejected) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->illness_claims_rejected) && $AdditionalLeaveANDMaternitybenefitpaid->illness_claims_rejected != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->illness_claims_rejected) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->illness_total_compensation_paid) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->illness_total_compensation_paid) && $AdditionalLeaveANDMaternitybenefitpaid->illness_total_compensation_paid != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->illness_total_compensation_paid) : 'NIL' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: left; border: 1px solid black;" colspan="1">Medical Bonus</td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->medical_bons_claimed_employees) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->medical_bons_claimed_employees) && $AdditionalLeaveANDMaternitybenefitpaid->medical_bons_claimed_employees != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->medical_bons_claimed_employees) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->medical_bons_claimed_employees) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->medical_bons_claimed_employees) && $AdditionalLeaveANDMaternitybenefitpaid->medical_bons_claimed_employees != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->medical_bons_claimed_employees) : 'NIL' }}
                                            </td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">NIL</td>
                                            <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                {{ isset($AdditionalLeaveANDMaternitybenefitpaid->total_compensation_medical_bonus_paid) && is_numeric($AdditionalLeaveANDMaternitybenefitpaid->total_compensation_medical_bonus_paid) && $AdditionalLeaveANDMaternitybenefitpaid->total_compensation_medical_bonus_paid != 0 ? number_format($AdditionalLeaveANDMaternitybenefitpaid->total_compensation_medical_bonus_paid) : 'NIL' }}
                                            </td>
                                        </tr>


                                                <tr>
                                            <td style="" colspan="9"></td>
                                        </tr>
                                
                                            <tr>
                                                <th style="text-align: left; border: 1px solid black;" colspan="9">Particulars of Deductions made from Salary (Wages):</th>
                                            </tr>
                                            <tr>
                                                <th style="text-align: center; border: 1px solid black;" colspan="2"></th>
                                                <th style="text-align: center; border: 1px solid black;" colspan="3">No. of Employees involved</th>
                                                <th style="text-align: center; border: 1px solid black;" colspan="4">Total amount of Deductions made</th>
                                            </tr>
                                          



                                            @php
                                                $finalDeductionsArray = $finalDeductions->toArray();
                                                $latestYear = array_key_last($finalDeductionsArray);

                                                // Now getting each value safely
                                                $employeesWithFinesCount = isset($finalDeductionsArray[$latestYear]['employees_with_fines_count']) 
                                                    ? $finalDeductionsArray[$latestYear]['employees_with_fines_count'] 
                                                    : 0;

                                                $totalFinesAmount = isset($finalDeductionsArray[$latestYear]['total_fines_amount']) 
                                                    ? $finalDeductionsArray[$latestYear]['total_fines_amount'] 
                                                    : 0;

                                                $employeesWithDamagesCount = isset($finalDeductionsArray[$latestYear]['employees_with_damages_count']) 
                                                    ? $finalDeductionsArray[$latestYear]['employees_with_damages_count'] 
                                                    : 0;

                                                $totalDamagesAmount = isset($finalDeductionsArray[$latestYear]['total_damages_amount']) 
                                                    ? $finalDeductionsArray[$latestYear]['total_damages_amount'] 
                                                    : 0;

                                                $employeesWithOtherDeductionsCount = isset($finalDeductionsArray[$latestYear]['employees_with_other_deductions_count']) 
                                                    ? $finalDeductionsArray[$latestYear]['employees_with_other_deductions_count'] 
                                                    : 0;

                                                $totalOthersAmount = isset($finalDeductionsArray[$latestYear]['total_others_amount']) 
                                                    ? $finalDeductionsArray[$latestYear]['total_others_amount'] 
                                                    : 0;

                                                // Handling breach of contract and compensation
                                                $employeesWithBreachOfContractCount = isset($finalSuspendedandCompensationData[0]) && isset($finalSuspendedandCompensationData[0]['total_breach_of_contract_count']) 
                                                    ? $finalSuspendedandCompensationData[0]['total_breach_of_contract_count'] 
                                                    : 0;

                                                $totalBreachOfContractCompensation = isset($finalSuspendedandCompensationData[0]) && isset($finalSuspendedandCompensationData[0]['total_breach_of_contract_compensation']) 
                                                    ? $finalSuspendedandCompensationData[0]['total_breach_of_contract_compensation'] 
                                                    : 0;

                                                // Grand Total Employees
                                                $grandTotalEmployees = $employeesWithFinesCount + $employeesWithDamagesCount + $employeesWithOtherDeductionsCount + $employeesWithBreachOfContractCount;

                                                // Grand Total Deductions (Amounts)
                                                $grandTotalDeductions = $totalFinesAmount + $totalDamagesAmount + $totalOthersAmount + $totalBreachOfContractCompensation;

                                            @endphp

                                            <tr>
                                                <td style="text-align: left;" colspan="2">i) Fines</td>
                                                <td style="text-align: center;" colspan="3">
                                                    {{ $employeesWithFinesCount > 0 ? $employeesWithFinesCount : 'NIL' }}
                                                </td>
                                                <td style="text-align: center;" colspan="4">
                                                    {{ $totalFinesAmount > 0 ? number_format($totalFinesAmount, 2) : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="text-align: left;" colspan="2">ii) Damages / Loss</td>
                                                <td style="text-align: center;" colspan="3">
                                                    {{ $employeesWithDamagesCount > 0 ? $employeesWithDamagesCount : 'NIL' }}
                                                </td>
                                                <td style="text-align: center;" colspan="4">
                                                    {{ $totalDamagesAmount > 0 ? number_format($totalDamagesAmount, 2) : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="text-align: left;" colspan="2">iii) Breach of Contract</td>
                                                <td style="text-align: center;" colspan="3">
                                                    {{ $employeesWithBreachOfContractCount > 0 ? number_format($employeesWithBreachOfContractCount) : 'NIL' }}
                                                </td>
                                                <td style="text-align: center;" colspan="4">
                                                    {{ $totalBreachOfContractCompensation > 0 ? number_format($totalBreachOfContractCompensation, 2) : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="text-align: left;" colspan="2">iv) Others</td>
                                                <td style="text-align: center;" colspan="3">
                                                    {{ $employeesWithOtherDeductionsCount > 0 ? $employeesWithOtherDeductionsCount : 'NIL' }}
                                                </td>
                                                <td style="text-align: center;" colspan="4">
                                                    {{ $totalOthersAmount > 0 ? number_format($totalOthersAmount, 2) : 'NIL' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="text-align: left;" colspan="2"><b>Total</b></td>
                                                <td style="text-align: center;" colspan="3">
                                                    <b>{{ $grandTotalEmployees > 0 ? $grandTotalEmployees : 'NIL' }}</b>
                                                </td>
                                                <td style="text-align: center;" colspan="4">
                                                    <b>{{ $grandTotalDeductions > 0 ? number_format($grandTotalDeductions, 2) : 'NIL' }}</b>
                                                </td>
                                            </tr>

                                                <td style="" colspan="9"></td>
                                            </tr>
                                             <tr>
                                                    <th style="text-align: left; border: 1px solid black;" colspan="9">Contract Labour :</th>
                                                </tr>
                                                <tr>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="1">Sno</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">Name and Address of the Contractors</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="1">Period of Contract From / To</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="1">Nature of Work</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="2">No. of contract workmen employed</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="1">No. of days worked</th>
                                                    <th style="text-align: center; border: 1px solid black;" colspan="1">No. of Mandays Worked</th>
                                                </tr>

                                                @php
                                                    use Carbon\Carbon;

                                                    function toRoman($num) {
                                                        $map = [
                                                            1000 => 'M', 900 => 'CM', 500 => 'D', 400 => 'CD',
                                                            100 => 'C', 90 => 'XC', 50 => 'L', 40 => 'XL',
                                                            10 => 'X', 9 => 'IX', 5 => 'V', 4 => 'IV', 1 => 'I'
                                                        ];
                                                        $returnValue = '';
                                                        foreach ($map as $value => $roman) {
                                                            while ($num >= $value) {
                                                                $returnValue .= $roman;
                                                                $num -= $value;
                                                            }
                                                        }
                                                        return $returnValue;
                                                    }

                                                    $romanIndex = 1;
                                                @endphp
                                                @if(isset($contractorLabourData))
                                                @foreach ($contractorLabourData as $contractordetails)
                                                    <tr>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">
                                                            {{ toRoman($romanIndex) }})
                                                        </td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                            {{ $contractordetails->contract_labour_name ?? 'NIL' }}
                                                        </td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">
                                                            {{ !empty($contractordetails->contract_start_date) ? Carbon::parse($contractordetails->contract_start_date)->format('d-M-Y') : 'NIL' }} /  
                                                            {{ !empty($contractordetails->contract_end_date) ? Carbon::parse($contractordetails->contract_end_date)->format('d-M-Y') : 'NIL' }}
                                                        </td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">
                                                            {{ $contractordetails->nature_of_work ?? 'NIL' }}
                                                        </td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="2">
                                                            {{ $contractordetails->no_of_contract_workmen_employed ?? 'NIL' }}
                                                        </td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">
                                                            {{ $contractordetails->no_of_days_worked ?? 'NIL' }}
                                                        </td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">
                                                            {{ $contractordetails->no_of_mandays_worked ?? 'NIL' }}
                                                        </td>
                                                    </tr>
                                                    @php $romanIndex++; @endphp
                                                @endforeach
                                                @else
                                                <tr>
                                                        <!-- No. of employees discharged -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">Nill</td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="2">Nill</td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">Nill</td>
                                                        <!-- Amount of Compensation paid -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">Nill</td>

                                                        <!-- No. of employees suspended -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="2">Nill</td>

                                                        <!-- Amount of subsistence allowance paid -->
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">Nill</td>
                                                        <td style="text-align: center; border: 1px solid black;" colspan="1">Nill</td>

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

    <style>
        .center-align {
            text-align: center;
            vertical-align: middle;
        }

        .text-left {
            text-align: left;
        }

        th, td {
            padding: 8px;
        }

        th {
            font-weight: bold;
        }
    </style>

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
                                            The Maternity Benefit Act, 1961 and (Karnataka) Rules, 1966
                                            </span>
                                        </th>
                                    </tr>
                                    
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="3" >Name and Address of Establishment</td>
                                        <td colspan="3" style="font-weight: bold;"> @if (isset($details) && count($details))
                                                {{ $details[0]['company_name'] ?? ($details[0][0]['company_name'] ?? 'No company name available') }},<br>
                                                {{ $details[0]['branch_address'] ?? ($details[0][0]['branch_address'] ?? 'No branch name available') }} - {{ $details[0]['location_code'] ?? ($details[0][0]['location_code'] ?? 'No location code available') }}, {{ $details[0]['state_name'] ?? ($details[0][0]['state_name'] ?? 'No State available')}}
                                                @endif
                                    </tr>
                                    <tr>
                                    <td>1</td>
                                    <td colspan="2">Serial Number</td>
                                    <td colspan="3">
                                        @if (isset($details) && count($details))
                                            {{ $details[0]['employee_id'] ?? ($details[0][0]['employee_id'] ?? 'No employee_id available') }}
                                        @else
                                            No details available
                                        @endif
                                    </td>
                                </tr>

                                    <tr>
                                        <td>2</td>
                                        <td colspan="2">Name of woman and her father's(or if married, husband's) name</td>
                                        <td colspan="3">@if (isset($details) && count($details))
                                                {{ $details[0]['fullname'] ?? ($details[0][0]['fullname'] ?? 'No Employer name available') }},  <br>
                                                 {{ $details[0]['father_name'] ?? ($details[0][0]['father_name'] ?? 'No Employer name available') }}
                                            @endif</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td colspan="2">Date of appointment</td>
                                        <td colspan="3">@if (isset($details) && count($details))
                                        {{ $details[0]['group_date_of_joining'] ?? ($details[0][0]['group_date_of_joining'] ?? 'No Employer name available') }} @endif</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td colspan="2">Nature of work</td>
                                        <td colspan="3">@if (isset($details) && count($details))
                                        {{ $details[0]['nature_of_work'] ?? ($details[0][0]['nature_of_work'] ?? 'No Employer name available') }} @endif</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td colspan="5">Dates with month and year in which she is employed, laid off or not employed</td>
                                    </tr>
                                               
                   
                                   
                                    <tr style="text-align: center;">
                                        <td></td>
                                        <td>Month</td>
                                        <td>No. of days employed</td>
                                        <td>No. of days laid off</td>
                                        <td>No. of days not employed</td>
                                        <td>Remarks</td>
                                    </tr>

                                    <tr style="text-align: center;">
                                        <td rowspan="12"></td>
                                        <td>
                                           January- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td></td>
                                        <td>
                                           
                                        </td>



                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>February- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>March-@if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>April-@if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>May- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>June- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>July- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>August- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr style="text-align: center;">
                                        <td>September- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr style="text-align: center;">
                                        <td>October- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr style="text-align: center;">
                                        <td>November- @if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr style="text-align: center;">
                                        <td>December-@if (isset($details) && count($details) && isset($details[0]['maternity_start_date']))
                                                {{ \Carbon\Carbon::parse($details[0]['maternity_start_date'])->format('Y') }}
                                            @else
                                                N/A
                                            @endif</td>
                                        <td></td>
                                        <td> </td>               
                                          <td></td>
                                        <td></td>
                                    </tr>





                                    <tr>
                                        <td>6</td>
                                        <td colspan="4">Date on which the woman gives notice under section 6</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['women_notice_date'] ?? ($details[0][0]['women_notice_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td colspan="4"> Date of discharge/ dismissal, if any</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['discharge_date'] ?? ($details[0][0]['discharge_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td colspan="4">Date of production of proof of pregnancy under section 6</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['pregnancy_proof_date'] ?? ($details[0][0]['pregnancy_proof_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td colspan="4">Date of birth of child</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['proof_illness_date'] ?? ($details[0][0]['proof_illness_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td colspan="4">Date of production of proof of delivery/ miscarriage/ death</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['proof_of_delivery_date'] ?? ($details[0][0]['proof_of_delivery_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>11</td>
                                        <td colspan="4">Date of production of proof of illness referred to in section 10</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['proof_illness_date'] ?? ($details[0][0]['proof_illness_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>12</td>
                                        <td colspan="4">Date with amount of maternity benefit paid in advance of expected delivery</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['maternit_benefit_paid_date'] ?? ($details[0][0]['maternit_benefit_paid_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>13</td>
                                        <td colspan="4">Date with the amount of subsequent payment of maternity benefit</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['subsequent_payment_date'] ?? ($details[0][0]['subsequent_payment_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>14</td>
                                        <td colspan="4">Date with the amount of bonus, if paid under section 8</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['bonus_date'] ?? ($details[0][0]['bonus_date'] ?? 'No Employer name available') }} @endif</td>                       
                                    </tr>
                                    <tr>
                                        <td>15</td>
                                        <td colspan="4">Date with the amount of wages paid on account of leave under 
                                        section </td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['wages_paid_date'] ?? ($details[0][0]['wages_paid_date'] ?? 'No Employer name available') }} @endif</td>                   
                                    </tr>
                                    <tr>
                                        <td>16</td>
                                        <td colspan="4">Date with the amount of wages paid on account of leave under section 
                                        10 and period of leave granted</td>
                                        <!-- <td colspan="1"></td>                        -->
                                        <td colspan="1">@if (isset($details) && count($details))
                                        {{ $details[0]['leave_granted_date'] ?? ($details[0][0]['leave_granted_date'] ?? 'No Employer name available') }} @endif</td> 
                                    </tr>

                                    <tr>
                                        <td>17</td>
                                        <td colspan="4">Name of the person nominated by the woman under section 6</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['nominated_person_name'] ?? ($details[0][0]['nominated_person_name'] ?? 'No Employer name available') }} @endif</td>                   
                                    
                                    </tr>
                                    <tr>
                                        <td>18</td>
                                        <td colspan="4">If the woman dies, the date of her death, the name of the person to 
                                        whom maternity benefit and/or other amount was paid, the amount 
                                        thereof, and the date of payment</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['join_benefit_one_name'] ?? ($details[0][0]['nominated_person_name'] ?? 'No Employer name available') }} @endif</td>                   
                                                  
                                    </tr>
                                    <tr>
                                        <td>19</td>
                                        <td colspan="4">If the woman dies and the child survives, the name of the person to 
                                            whom the amount of maternity benefit was paid on behalf of the child 
                                            and the period for which it was paid</td>
                                            <td>@if (isset($details) && count($details))
                                        {{ $details[0]['join_benefit_two_name'] ?? ($details[0][0]['join_benefit_two_name'] ?? 'No Employer name available') }} @endif</td>                   
                                               
                                    </tr>
                                    <tr>
                                        <td>20</td>
                                        <td colspan="4">Signature of the employer of the establishment authenticating the 
                                        entries in the muster-roll</td>
                                        <td></td>                       
                                    </tr>
                                    <tr>
                                        <td>21</td>
                                        <td colspan="4">Remarks column for the use of the Inspector</td>
                                        <td>@if (isset($details) && count($details))
                                        {{ $details[0]['maternity_remarks'] ?? ($details[0][0]['maternity_remarks'] ?? 'No Employer name available') }} @endif</td>                   
                                                   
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


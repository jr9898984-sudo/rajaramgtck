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
                                <thead>
                                    <tr>
                                    <th colspan="11" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                    FORM 2 <br>&nbsp;[See Rule 4 (1)] <br>
                                    Registers for Child Workers <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                             {{ $title_name ?? 'NIL' }}

                                            </th>
                                    </tr>
                                 
                                    <tr>
                                        <th colspan="2" style="text-align: left;">Name of Establishment</th>
                                        <td colspan="9" style="text-align: left;">
                                            @if (isset($details) && isset($details[0]))
                                                {{ isset($details[0]->branch_name) ? $details[0]->branch_name : 'Nil' }}, <br>
                                                {{ isset($details[0]->branch_address) ? $details[0]->branch_address : 'Nil' }} - 
                                                {{ isset($details[0]->location_code) ? $details[0]->location_code : 'Nil' }}, 
                                                {{ isset($details[0]->state_name) ? $details[0]->state_name : 'Nil' }}
                                            @else
                                                Nil
                                            @endif     
                                        </td>
                                    </tr>

                                    <tr>
                                        <th colspan="2" style="text-align: left;">Name and full postal address of the Employer</th>
                                        <td colspan="9" style="text-align: left;">
                                            @if (isset($details) && isset($details[0]))
                                                {{ isset($details[0]->emp_name) ? $details[0]->emp_name : 'Nil' }} <br>
                                                {{ isset($details[0]->branch_address) ? $details[0]->branch_address : 'Nil' }} - 
                                                {{ isset($details[0]->location_code) ? $details[0]->location_code : 'Nil' }}, 
                                                {{ isset($details[0]->state_name) ? $details[0]->state_name : 'Nil' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <th colspan="2" style="text-align: left;">Month & Year</th>
                                        <td colspan="9" style="text-align: left;">
                                            @if (isset($details) && isset($details[0]))
                                                {{ !empty($details[0]->monthly_start_date) 
                                                    ? \Carbon\Carbon::parse($details[0]->monthly_start_date)->format('M - Y') 
                                                    : 'Nil' }}
                                            @else
                                                Nil
                                            @endif
                                        </td>
                                    </tr>

                                                           
                                    
                                    <tr style="text-align: center;">
                                        <th colspan="1">SL No.</th>
                                        <th colspan="1">Name of the child and residential address</th>
                                        <th>Father's Name</th>
                                        <th>Date of Birth and age at the time of first employment*</th>
                                        <th>Date of Joining in the establishment</th>
                                        <th>Nature of work employed</th>
                                        <th>Daily hours of work</th>
                                        <th>Intervals of rest</th>
                                        <th>Wages paid</th>
                                        <th>Age as per the Certificate of age issued by Medical Authority*</th>
                                        <th>Remarks</th>
                                    </tr>

                                    <tr style="text-align: center;">
                                    @for ($i = 1; $i <= 11; $i++)
                                        <th>{{ $i }}</th>
                                    @endfor
                                </tr>

                                @if($details->isEmpty() || collect($details)->every(function($item) {
                                    return empty($item->fullname) &&
                                        empty($item->father_name) &&
                                        empty($item->date_of_birth) &&
                                        empty($item->permanent_address) &&
                                        empty($item->date_of_joining) &&
                                        empty($item->work) &&
                                        empty($item->daily_hours_of_work) &&
                                        empty($item->intervals_of_rest) &&
                                        empty($item->wages_paid) &&
                                        empty($item->remarks);
                                }))
                                    <tr>
                                        @for ($i = 1; $i <= 11; $i++)
                                            <td class="center-align">NIL</td>
                                        @endfor
                                    </tr>
                                @else
                                    @php $i = 1; @endphp
                                    @foreach($details as $detailsValue)
                                        <tr>
                                            <td class="center-align" style="font-weight: bold;">{{ $i++ }}</td>

                                            <td class="left-align">
                                                {{ isset($detailsValue->fullname) ? $detailsValue->fullname : 'NIL' }} and 
                                                {{ isset($detailsValue->permanent_address) ? $detailsValue->permanent_address : 'NIL' }}
                                            </td>

                                            <td class="left-align">{{ isset($detailsValue->father_name) ? $detailsValue->father_name : 'NIL' }}</td>

                                            <td class="center-align">
                                                @if(isset($detailsValue->date_of_birth) && !empty($detailsValue->date_of_birth))
                                                    @php
                                                        $dob = \Carbon\Carbon::parse($detailsValue->date_of_birth);
                                                        $doj = (isset($detailsValue->date_of_joining) && !empty($detailsValue->date_of_joining))
                                                                ? \Carbon\Carbon::parse($detailsValue->date_of_joining)
                                                                : null;
                                                        $ageAtJoining = $doj ? round($dob->diffInYears($doj)) : 'NIL';
                                                    @endphp
                                                    {{ $dob->format('d M, Y') }} and {{ $ageAtJoining }} years
                                                @else
                                                    0
                                                @endif
                                            </td>

                                            <td class="center-align">
                                                {{ (isset($detailsValue->date_of_joining) && !empty($detailsValue->date_of_joining))
                                                    ? \Carbon\Carbon::parse($detailsValue->date_of_joining)->format('d M, Y')
                                                    : 'NIL' }}
                                            </td>

                                            <td class="center-align">{{ isset($detailsValue->work) ? $detailsValue->work : 'NIL' }}</td>
                                            <td class="center-align">{{ isset($detailsValue->daily_hours_of_work) ? $detailsValue->daily_hours_of_work : 'NIL' }}</td>
                                            <td class="center-align">{{ isset($detailsValue->intervals_of_rest) ? $detailsValue->intervals_of_rest : 'NIL' }}</td>
                                            <td class="center-align">{{ isset($detailsValue->wages_paid) ? $detailsValue->wages_paid : 'NIL' }}</td>
                                            <td class="center-align">NIL</td>
                                            <td class="center-align">{{ isset($detailsValue->remarks) ? $detailsValue->remarks : 'NIL' }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                                  <tr>
                                        <td colspan="11" style="text-align: right; font-weight: bold; font-size: 16px; padding-top: 60px;">
                                            Signature of Employer / Manager / Contractor / Authorised Person
                                        </td>
                                    </tr>
                        
                                </thead>                           
                            </table>

                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div> <!-- Column -->
            </div> <!-- Row -->
        </div> <!-- Container -->
    </div> <!-- Content Page -->
</div> <!-- Wrapper -->


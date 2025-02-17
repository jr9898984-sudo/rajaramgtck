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
                                            The Tamil Nadu Child Labour (Prohibition and Regulation) Rules,1994
                                            </th>
                                    </tr>
                                 
                                    <tr>
                                        <th  colspan="2"style="text-align: left;">Name of Establishment</th>
                                        <td colspan="9"style="text-align: left;">
                                        @if (isset($details) && count($details))
                                            {{ $details[0]['company_name'] }}, <br>
                                            {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                        @endif        
                                    </td>
                                      
                                    </tr>
                                    <tr>
                                        <th  colspan="2" style="text-align: left;">      Name and full postal address of the Employer</th>
                                        <td colspan="9" style="text-align: left;">
                                        @if (isset($details) && count($details))
                                                    {{ $details[0]['emp_name'] }} <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif
                                      </td>
                                    </tr>
                                  
                                    <tr>
                                        <th  colspan="2"style="text-align: left;">Month & Year</th>
                                        <td colspan="9"style="text-align: left;">{{ \Carbon\Carbon::parse($details[0]['month_year'])->format('M - Y') }} </td>
                                      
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


                                        @php $i = 1; @endphp
                                        @foreach($details as $detailsValue)
                                            <tr>
                                                <td  class="center-align"  style="font-weight: bold;">{{ $i++ }}</td>
                                                <td class="center-align">
                                                            {{ $detailsValue->child_name ?? 'NIL' }} and  {{ $detailsValue->permanent_address ?? 'NIL' }}
                                                        </td>
                                                <td  class="center-align">{{ $detailsValue->father_name ?? 'NIL' }}</td>
                                                <td class="center-align">
                                                    @php
                                                        $dob = \Carbon\Carbon::parse($detailsValue->date_of_birth);
                                                        $doj = \Carbon\Carbon::parse($detailsValue->date_of_joining);
                                                        $ageAtJoining = round($dob->diffInYears($doj)); // Rounded Age at the time of joining
                                                    @endphp
                                                    {{ $dob->format('d M, Y') }} and {{ $ageAtJoining }} years
                                                </td>

                                                <td  class="center-align">{{ \Carbon\Carbon::parse($detailsValue->date_of_joining)->format('d M, Y') ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->nature_of_work ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->daily_hours_of_work ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->intervals_of_rest ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->wages_paid ?? 'NIL' }}</td>
                                                <td  class="center-align">NIL</td>

                                                <td  class="center-align">{{ $detailsValue->remarks ?? 'NIL' }}</td>
                                            </tr>
                                        @endforeach
                                        
                                    
                                   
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


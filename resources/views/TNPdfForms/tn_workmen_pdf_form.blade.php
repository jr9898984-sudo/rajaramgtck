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
                                    <th colspan="10" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                    Form 1 <br>&nbsp;[See sub-rule (1) under rule 6 of the Tamil Nadu Industrial Establishments (Conferment of Permanent Status to Workmen) Rules, 1981]

                                    <br>
                                    Register of Workmen
                                    <br>
                                    <span style="font-weight: normal; font-size: 14px; font-weight: bold;">

                                    (To be maintained by the employer of Industrial establishment)
                                    </th>
                                </span>
                                    </tr>
                                   
                                    <tr>
                                        <th  colspan="3" style="text-align: left;">Name of Establishment and postal address</th>
                                        <td colspan="7" style="text-align: left;"> {{ $details[0]->company_name ?? 'No company name available' }},<br>
                                            {{ $details[0]->branch_address ?? 'No branch address available' }} - 
                                            {{ $details[0]->location_code ?? 'No location code available' }}, 
                                            {{ $details[0]->state_name ?? 'No state available' }}</td>
                                        
                                      
                                    </tr>
                                  
                                    
                                    
                    

                                
                                    
                                                <tr style="text-align: center;">
                                                <th colspan="1">SL No.</th>
                                                <th colspan="1">E.code </th>
                                                <th>E Name and address of the workman</th>
                                                <th>Designation of
                                                the workman</th>
                                                <th>Whether Temporary, casual, badli, or
                                                    Apprentice (other than those covered under
                                                    the Apprentices Act, 1961)
                                                    </th>
                                                <th>Date of first entry
                                                into service</th>
                                                <th>Date on which he
                                                completed 480
                                                days of service</th>
                                                <th>Date on which
                                                    made
                                                    permanent</th>
                                                <th>Remarks</th>
                                                <th>Signature of the
                                                        workman with date (to
                                                        attest the entries)</th>
                                               

                                            </tr>
                                            <tr style="text-align: center;">
                                                <th colspan="1">1</th>
                                                <th>1A</th>
                                                <th>2</th>
                                                <th>3</th>
                                                <th>4</th>
                                                <th>5</th>
                                                <th>6</th>
                                                <th>7</th>
                                                <th>8</th>
                                                <th>9</th>
                                               
                                            </tr>
                                            <?php $i=1; ?>  
                                            @foreach($details as $detail)
                                            <tr style="text-align: center;">
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $detail->employee_id ?? 'Nill' }}</td>
                                                <td>{{ $detail->fullname ?? 'Nill' }} and {{ $detail->current_address_line1 ?? 'Nill' }}</td>
                                                <td>{{ $detail->designation_name ?? 'Nill' }}</td>
                                                <td>{{ isset($detail->employment_type) ? ucwords(str_replace('_', ' ', $detail->employment_type)) : 'Nill' }}</td>
                                                
                                                <!-- Joining Date -->
                                                <td>
                                                    @if(!empty($detail->entity_date_of_joining) && $detail->entity_date_of_joining != 'NIL')
                                                        {{ \Carbon\Carbon::parse($detail->entity_date_of_joining)->format('d M, Y') }}
                                                    @else
                                                        Nill
                                                    @endif
                                                </td>

                                                <!-- Completion of 480 Days -->
                                                <td>
                                                    @if(!empty($detail->completion_480_days) && $detail->completion_480_days != 'NIL')
                                                        {{ \Carbon\Carbon::parse($detail->completion_480_days)->format('d M, Y') }}
                                                    @else
                                                        Nill
                                                    @endif
                                                </td>

                                                <td>
                                                    @if(!empty($detail->completion_480_days) && $detail->completion_480_days != 'NIL')
                                                        {{ \Carbon\Carbon::parse($detail->completion_480_days)->format('d M, Y') }}
                                                    @else
                                                        Nill
                                                    @endif
                                                </td>

                                                <td>Nill</td>
                                                <td></td>
                                            </tr>
                                            @endforeach


                                        
                                       
                                        
                                        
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


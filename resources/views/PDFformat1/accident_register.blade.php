<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <br>
                    
                            <div class="table-responsive">
                            <table style="
                                    border-collapse: collapse; 
                                    width: 100%; 
                                    text-align: center; 
                                    border: 1px solid black;" 
                                    cellpadding="5" cellspacing="0"
                                >
                                    <thead>
                                        <tr>
                                            <th colspan="18" style=" text-align: center;  font-weight: bold; font-size: 18px;   line-height: 1.5;  border: 1px solid black;  ">
                                                <div style="display: inline-block;">
                                                    FORM 11 <br>
                                                    Accident Book <br>
                                                    Employee State Insurance Corporation <br>
                                                    (Regulation 66)
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                    <th style="border: 1px solid black;" rowspan="2">Sl.No</th>
                                    <th style="border: 1px solid black;" rowspan="2">Date of Notice</th>
                                    <th style="border: 1px solid black;" rowspan="2">Time of Notice</th>
                                    <th style="border: 1px solid black;" rowspan="2">Name and address of injured person</th>
                                    <th style="border: 1px solid black;" rowspan="2">Sex</th>
                                    <th style="border: 1px solid black;" rowspan="2">Age</th>
                                    <th style="border: 1px solid black;" rowspan="2">Insurance No.</th>
                                    <th style="border: 1px solid black;" rowspan="2">Shift, department and occupation of the employee</th>
                                    
                                    <!-- Details of Injury (Colspan with Sub-columns) -->
                                    <th style="border: 1px solid black;" colspan="5">Details of Injury</th>

                                    <th style="border: 1px solid black;" rowspan="2">What exactly was the injured person doing at the time of accident</th>
                                    <th style="border: 1px solid black;" rowspan="2">Name, Occupation, address and signature or the thumb impression of the person(s) giving notice</th>
                                    <th style="border: 1px solid black;" rowspan="2">Signature and designation of the person who makes the entry in the Accident Book</th>
                                    <th style="border: 1px solid black;" rowspan="2">Name, address and occupation of two witnesses</th>
                                    <th style="border: 1px solid black;" rowspan="2">Remarks, if any</th>
                                </tr>

                                <!-- Sub-columns for Details of Injury -->
                                <tr>
                                    <th style="border: 1px solid black;">Cause</th>
                                    <th style="border: 1px solid black;">Nature</th>
                                    <th style="border: 1px solid black;">Date</th>
                                    <th style="border: 1px solid black;">Time</th>
                                    <th style="border: 1px solid black;">Place</th>
                                </tr>

                                <tr>
                                    <!-- Earned Wages Columns -->
                                    @for($i = 1; $i <= 18; $i++)
                                        <th style="border: 1px solid black;">{{ $i }}</th>
                                    @endfor
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i=1; ?>  

                                @foreach($details as $detail)
                                <tr>
                                    <td style="border: 1px solid black;">{{ $i++ }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->date_of_notice ? \Carbon\Carbon::parse($detail->date_of_notice)->format('d-m-Y') : 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->time_of_notice ? \Carbon\Carbon::createFromFormat('H:i:s', $detail->time_of_notice)->format('h:i A') : 'Nill' }}</td>
                                    
                                    <td style="border: 1px solid black;">
                                        @if(isset($detail->fullname) && isset($detail->current_address_line1))
                                            {{ $detail->fullname }} and <br>{{ $detail->current_address_line1 }}
                                            @elseif(isset($detail->fullname))
                                            {{ $detail->fullname }}
                                        @elseif(isset($detail->current_address_line1))
                                            {{ $detail->current_address_line1 }}
                                        @else
                                            Nill
                                        @endif
                                    </td>

                                    <td style="border: 1px solid black;">{{ ucfirst($detail->gender ?? 'Nill') }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->age ?? 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->insurance_no ?? 'Nill' }}</td>
                                    <td style="border: 1px solid black;">
                                        @if(!empty($detail->shift_start_time) || !empty($detail->shift_end_time) || !empty($detail->department_name) || !empty($detail->designation_name))
                                            {{ !empty($detail->shift_start_time) ? \Carbon\Carbon::createFromFormat('H:i:s', $detail->shift_start_time)->format('h:i A') : '' }}
                                            @if(!empty($detail->shift_start_time) && !empty($detail->shift_end_time)) TO @endif
                                            {{ !empty($detail->shift_end_time) ? \Carbon\Carbon::createFromFormat('H:i:s', $detail->shift_end_time)->format('h:i A') : '' }}
                                            @if(!empty($detail->shift_start_time) || !empty($detail->shift_end_time)) , @endif
                                            {{ !empty($detail->department_name) ? $detail->department_name : '' }}
                                            @if(!empty($detail->department_name) && !empty($detail->designation_name)) , @endif
                                            {{ !empty($detail->designation_name) ? $detail->designation_name : '' }}
                                        @else
                                            Nill
                                        @endif
                                    </td>


                                    <!-- Details of Injury (Previously Colspan with Sub-columns) -->
                                    <td style="border: 1px solid black;">{{ $detail->cause_of_injury ?? 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->nature_of_injury ?? 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->date_of_injury ? \Carbon\Carbon::parse($detail->date_of_injury)->format('d-m-Y') : 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->time_of_injury ? \Carbon\Carbon::createFromFormat('H:i:s', $detail->time_of_injury)->format('h:i A') : 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->place_of_injury ?? 'Nill' }}</td>

                                    <td style="border: 1px solid black;">{{ $detail->activity_at_time_of_accident ?? 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->person_giving_notice ?? 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->person_entry_in_accident_book ?? 'Nill' }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->witness_one ?? 'Nill' }} <br>{{ $detail->witness_two }}</td>
                                    <td style="border: 1px solid black;">{{ $detail->remarks ?? 'Nill' }}</td>
                                        </tr>	
                                        @endforeach 
                                      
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
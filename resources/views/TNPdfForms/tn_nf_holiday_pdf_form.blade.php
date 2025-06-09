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
                                            <th colspan="19" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                Form No. VI<br>(See sub-rule (1) of rule 7)
                                                <br>Register of National and Festival Holidays
                                                <br>
                                                <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                                    The Tamil Nadu Industrial Establishments (National and Festival Holidays) Act, 1958
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="text-align: left;">
                                                Name and Address of the Establishment
                                            </td>
                                    
                                            <td colspan="16" style="font-weight: bold; text-align: left;">
                                                @if (isset($details) && count($details) > 0)
                                                    {{ $details['branchData']->branch_name ?? 'No branch name available' }}<br>
                                                    
                                                    {{ $details['branchData']->branch_address ?? 'No branch name available' }} - {{ $details['branchData']->location_code ?? 'No location code available' }},
                                                    {{ $details['branchData']->state_name ?? 'No State available'}}
                                                @else
                                                    No details available
                                                @endif
                                            </td>
                                        </tr>

                                        <thead>
                                        <tr style="text-align: center;">
                                            <th rowspan="3">Sl.no</th>
                                            <th rowspan="3">Name of the employee</th>
                                            <th rowspan="3">Ticket No. or Father's Name</th>
                                            <th colspan="16">
                                                Days, dates, and months of the year on which National and Festival Holidays
                                                are allowed under section 3 of the Tamil Nadu Industrial Establishments
                                                (National and Festival Holidays) Act, 1958 (Tamil Nadu Act XXXIII of 1958)
                                            </th>
                                        </tr>

                                        <tr style="text-align: center;">
                                            @php
                                                $holidayArray = [];
                                                $holidayCount = 0;
                                            @endphp

                                            @if(isset($details[0]->holiday_details) && !empty($details[0]->holiday_details))
                                                @php
                                                    $holidayArray = explode(', ', $details[0]->holiday_details);
                                                    $holidayCount = count($holidayArray);
                                                @endphp
                                                @foreach($holidayArray as $holiday)
                                                    @php
                                                        $holidayParts = explode(' - ', $holiday);
                                                        $holidayDate = isset($holidayParts[0]) ? $holidayParts[0] : '';
                                                        $holidayName = isset($holidayParts[1]) ? $holidayParts[1] : ''; // Get the holiday name
                                                    @endphp
                                                    <th>{{ $holidayName }}<br>({{ $holidayDate }})</th>
                                                @endforeach
                                            @endif

                                            <!-- Fill remaining columns with NIL if fewer than 15 holidays -->
                                            @for ($i = $holidayCount; $i < 15; $i++)
                                                <th>NIL</th>
                                            @endfor

                                            <th>Remarks</th>
                                        </tr>

                                        <tr style="text-align: center;">
                                            @for ($i = 1; $i <= 15; $i++)
                                                <th>{{ $i }}</th>
                                            @endfor
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($details) && count($details) > 0)
                                                @php
                                                    $hasValidData = false; // Track if any employee meets the condition
                                                @endphp
                                                @foreach ($details as $index => $item)
                                                    @php
                                                        $empDetails = isset($item->emp_details) ? json_decode($item->emp_details, true) : []; // Convert JSON to an array
                                                        $holidayClassifications = isset($item->holiday_classification) ? $item->holiday_classification : [];
                                                        $displayedColumns = 0;
                                                        $remarks = isset($empDetails['remarks']) ? $empDetails['remarks'] : 'N/A';
                                                        $validHolidayFound = false;
                                                    @endphp

                                                    @foreach($holidayClassifications as $classification)
                                                        @if(in_array($classification, ['H', 'W/D', 'W/H', 'N/E']))
                                                            @php $validHolidayFound = true; $hasValidData = true; @endphp
                                                            @break
                                                        @endif
                                                    @endforeach

                                                    @if($validHolidayFound)
                                                        <tr style="text-align: center;">
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td style="text-align: left;">{{ isset($item->fullname) ? $item->fullname : 'Nill' }}</td> <!-- FIXED -->
                                                            <td>{{ isset($item->employee_id) ? $item->employee_id : 'Nill' }}</td> <!-- FIXED -->

                                                            @if (!empty($holidayArray))
                                                                @foreach($holidayArray as $holiday)
                                                                    @php
                                                                        $holidayParts = explode(' - ', $holiday);
                                                                        $holidayDate = isset($holidayParts[0]) ? $holidayParts[0] : null;
                                                                        $classification = isset($holidayClassifications[$holidayDate]) ? $holidayClassifications[$holidayDate] : 'NIL';
                                                                    @endphp
                                                                    <td>{{ $classification }}</td>
                                                                    @php $displayedColumns++; @endphp
                                                                @endforeach
                                                            @endif

                                                            @for ($i = $displayedColumns; $i < 15; $i++)
                                                                <td>NIL</td>
                                                            @endfor

                                                            <td>{{ $remarks }}</td>
                                                        </tr>
                                                    @endif
                                                @endforeach

                                                @if (!$hasValidData)
                                                    <tr>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                        <td colspan="1" style="text-align: center;">NIL</td>
                                                    </tr>
                                                @endif
                                            @else
                                                <tr>
                                                    <td colspan="19" style="text-align: center;">No records found</td>
                                                </tr>
                                            @endif
                                        </tbody>


                                    <tr>
                                        <th colspan="19" style="text-align: left;">
                                            Note: To be marked as follows <br>
                                            'H' - for holidays allowed, 'W/D' - for work on double wages,
                                            'W/H' - for work with substituted holiday, 'N/E' - if not eligible for the wages
                                        </th>
                                    </tr>
                                </table>
                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div> <!-- Column -->
            </div> <!-- Row -->
        </div> <!-- Container -->
    </div> <!-- Content Page -->
</div> <!-- Wrapper -->

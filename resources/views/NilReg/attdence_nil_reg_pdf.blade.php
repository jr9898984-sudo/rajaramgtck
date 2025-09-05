<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- Action Buttons -->
                            <div style="text-align: right; margin-top: 10px;">
                                @if(!isset($is_pdf))
                                    <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                    <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">Generate PDF</a>
                                @endif
                            </div>

                            @php
                                // Generate all dates for April 2025
                                $dates = [];
                                $start = \Carbon\Carbon::create(2025, 4, 1);
                                $end = $start->copy()->endOfMonth();
                                for($date = $start; $date->lte($end); $date->addDay()) {
                                    $dates[] = $date->copy();
                                }
                                $colspan = 12 + count($dates);
                            @endphp

                            <br>

                            <!-- Form T Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                    <thead>
                                        <!-- Header Section -->
                                        <tr>
                                            <th colspan="{{ $colspan }}" style="font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                FORM 'T' <br>
                                                Combined Muster Roll-cum-Register of Wages <br>
                                                [See Rule 24(9-B) of the Karnataka Shops and Commercial Establishments Rules, 1963] <br>
                                                in lieu of <br>[part I]
                                            </th>
                                        </tr>

                                        <!-- Establishment & Employer Info -->
                                        <tr style="text-align: left;">
                                            <td colspan="5">Name and Address of the Establishment</td>
                                            <td colspan="{{ ($colspan - 10)/2 }}">
                                                KN Support Services Private Limited,
                                                Obeya Gusto, L367, 3rd Floor (Rear Wing), 5th Main, Sector 6, HSR Layout, Bengaluru, Karnataka - 560102.
                                            </td>
                                            <td colspan="5">Name and Address of the Employer</td>
                                            <td colspan="{{ ($colspan - 9)/2 }}">
                                                Mr Pradeep Bhaskaran Menon, Obeya Gusto, L367, 3rd Floor (Rear Wing), 5th Main, Sector 6, HSR Layout, Bengaluru, Karnataka - 560102.
                                            </td>
                                        </tr>

                                        <!-- Month-Year Info -->
                                        <tr style="text-align: left;">
                                            <td colspan="5">Month and Year</td>
                                            <td colspan="{{ $colspan - 5 }}">
                                                April-2025
                                            </td>
                                        </tr>

                                        <!-- References -->
                                        <tr>
                                            <td>1</td>
                                            <td colspan="{{ $colspan - 1 }}" style="text-align:left;">Forms I & II of Rule 22(4); Form IV of Rule 28(2); Forms V & VII of Rule 29(1) and (5) of the Karnataka Minimum Wages Rules, 1958</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td colspan="{{ $colspan - 1 }}" style="text-align:left;">Form I of Rule 3(1) of the Karnataka Payment of Wages Rules, 1963</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td colspan="{{ $colspan - 1 }}" style="text-align:left;">Form XIII of Rule 75; Forms XV, XVII, XX, XXI, XXII and XXIII of Rule 78(1)(a)(i), (ii) and (iii) of the Contract Labour (Regulation & Abolition) (Karnataka) Rules, 1974</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td colspan="{{ $colspan - 1 }}" style="text-align:left;">Form XIII of Rule 43; Forms XVII–XXII of Rule 46(2)(a), (c) and (d) of the Inter-State Migrant Workmen (Karnataka) Rules, 1981</td>
                                        </tr>

                                        <!-- Column Headers -->
                                        <tr>
                                            <td rowspan="3">S.No</td>
                                            <td rowspan="3">E. Code</td>
                                            <td rowspan="3">Name of Employee</td>
                                            <td rowspan="3">Father/Husband Name</td>
                                            <td rowspan="3">Male/Female</td>
                                            <td rowspan="3">Designation/Dept.</td>
                                            <td rowspan="3">Date of Joining</td>
                                            <td rowspan="3">ESI No.</td>
                                            <td rowspan="3">PF No.</td>
                                            <td rowspan="3">Wages Fixed (Incl. VDA)</td>
                                            <td colspan="{{ count($dates) }}">Attendance<br>(mention suspension date if any)</td>
                                            <td rowspan="3">Payable Days</td>
                                            <td rowspan="3">Total OT Hours</td>
                                        </tr>
                                        <tr>
                                            @foreach($dates as $date)
                                                <td>{{ $date->format('d') }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            @foreach($dates as $date)
                                                <td>{{ $date->format('D') }}</td>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- NIL Row -->
                                        <tr>
                                            <td>1</td>
                                            @for($i=0; $i<$colspan-1; $i++)
                                                <td>NIL</td>
                                            @endfor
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

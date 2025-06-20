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
                                        <!-- Title -->
                                        <tr>
                                            <th colspan="7" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                FORM B<br>[See Rule 7(2)]<br>Register of Establishments
                                                <br><span style="font-weight: bold; font-size: 14px;">
                                                    The Delhi Shops and Establishments Rules, 1954
                                                </span>
                                            </th>
                                        </tr>

                                        <!-- Description -->
                                        <tr>
                                            <td colspan="7" style="text-align: left;">
                                                Register of Festival Holidays, Casual and Sick Leave in respect of ......... (Employee Name) for the year ..... (2025),
                                                under the Punjab Industrial Establishment (National and Casual and Sick Leave) Rules, 1966.
                                            </td>
                                        </tr>

                                        <!-- Employee ID Row -->
                                    <tr>
                                            <th colspan="2" style="text-align: left;">Employee ID</th>
                                            <th colspan="3" style="text-align: left; font-weight: bold;">
                                                {{-- {{ $details->emp_id ?? '' }} --}}
                                            </th>
                                            <th style="text-align: left;">Date of Joining</th>
                                            <th style="text-align: left; font-weight: bold;">
                                                {{-- {{ $details->date_of_joining ?? '' }} --}}
                                            </th>
                                        </tr>

                                        <tr>
                                            <th colspan="6" style="text-align: left;">Whether covered by the Employees State Insurance Scheme (Yes/No)</th>
                                            <th style="text-align: left; font-weight: bold;">
                                                {{-- {{ $details->esi_covered ?? '' }} --}}
                                            </th>
                                        </tr>


                                        <!-- Group Header -->
                                        <tr style="text-align: center;">
                                            <th rowspan="2">SL. No</th>
                                            <th rowspan="2">Name of Festival Holidays / Casual / Sick Leave Due at the Beginning of the Year</th>
                                            <th colspan="3">Period for Which Leave is Applied</th>
                                            <th rowspan="2">Whether Granted / Refused</th>
                                            <th rowspan="2">Remarks</th>
                                        </tr>

                                        <!-- Sub-header -->
                                        <tr style="text-align: center;">
                                            <th>Festival Holidays</th>
                                            <th>Casual Leave</th>
                                            <th>Sick Leave</th>
                                        </tr>

                                        <!-- Index Row -->
                                        <tr style="text-align: center; font-weight: normal;">
                                            <th>1</th>
                                            <th>2</th>
                                            <th>3</th>
                                            <th>4</th>
                                            <th>5</th>
                                            <th>6</th>
                                            <th>7</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                        </tr>
                                        <tr>
                                            <td colspan="7" style="text-align: center;">No records found</td>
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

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
                                <tr>
                                <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>

                                            <!-- Details of Injury (Previously Colspan with Sub-columns) -->
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>

                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>

                                            <!-- Details of Injury (Previously Colspan with Sub-columns) -->
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>

                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
                                            <td style="border: 1px solid black;"></td>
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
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
                                        <th colspan="11" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM A <br>&nbsp; [See Rule 3(1)] <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            The Karnataka Child Labour (Prohibition and Regulation) Rules, 1998
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th colspan="3">Name and Address of Establishment</th>
                                        <td colspan="8" style="font-weight: bold;">@if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif</td>

                                    </tr>
                                    <tr>
                                        <td colspan="3" style="font-weight: bold;">Name and address of the Employer</td>
                                        <td colspan="8"> @if (isset($details) && count($details))
                                                    {{ $details[0]['emp_name'] }}, Director <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif</td>

                                    </tr>
                                    <tr>
                                        <td colspan="3" style="font-weight: bold;">Nature of work done by the
                                        Establishment</td>
                                        <td colspan="8"></td>

                                    </tr>
                                    <tr>
                                        <th colspan="2">Month & Year</th>
                                        <td colspan="1">June-2023</td>
                                        <th colspan="3">Place of Work</th>
                                        <td colspan="5">@if (isset($details) && count($details))
                                                    {{ $details[0]['branch_address'] }}
                                                @endif</td>
                                    </tr>
                                    
                                    <tr>
                                    <td class="center-align">SL No</td>
                                    <td class="center-align">Name of the child</td>
                                    <td class="center-align">Father's Name</td>
                                    <td class="center-align">Date of Birth</td>
                                    <td class="center-align">Permanent Address</td>
                                    <td class="center-align">Date of Joining in the establishment</td>
                                    <td class="center-align">Nature of work employed</td>
                                    <td class="center-align">Daily hours of work</td>
                                    <td class="center-align">Intervals of rest</td>
                                    <td class="center-align">Wages Paid</td>
                                    <td class="center-align">Remarks</td>
                                </tr>


                                </thead>
                                <tbody>
                                    
                                <tr style="text-align: center;">
                                    <th>1</th>
                                    <th>2</th>
                                    <th>3</th>
                                    <th>4</th>
                                    <th>5</th>
                                    <th>6</th>
                                    <th>7</th>
                                    <th>8</th>
                                    <th>9</th>
                                    <th>10</th>
                                    <th>11</th>
                                </tr>
                                <tr style="text-align: center;">
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
                                    <td>NIL</td>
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

<style>
  
    .center-align {
        text-align: center;
        vertical-align: middle;
    }

    .text-left {
        text-align: left;
    }
</style>

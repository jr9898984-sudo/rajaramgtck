<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table border="1" style="border-collapse: collapse; width: 100%;">
                                        <thead>
                                            <tr>
                                            <th colspan="7" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                    <div style="display: inline-block;">
                                                    FORM B &nbsp; <br>[See Rule 29] <br>
                                                    Register of Fines Realised and unpaid accumulations for the year 2023 <br>
                                                    The Karnataka Labour Welfare Fund Rules, 1968
                                                </div>
                                                </th>
                                            </tr>
                                            <tr >
                                                <td colspan="4" >Name and address of the Establishment</td>
                                                <th colspan="3" style="text-align: left;">@if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif</th>
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                        
                                                
                                        <tr>
                                            <td colspan="1" class="center-align">S.No</td>
                                            <td colspan="2" class="center-align">Details of fine and unpaid accumulations</td>
                                            <td colspan="1" class="center-align">Quarter ending 31st March</td>
                                            <td colspan="1" class="center-align">Quarter ending 30th June</td>
                                            <td colspan="1" class="center-align">Quarter ending 30th September</td>
                                            <td colspan="1" class="center-align">Quarter ending 31st December</td>
                                        </tr>
                                        <tr class="center-align">
                                            <td>1</td>
                                            <td colspan="2">2</td>
                                            <td colspan="1">3</td>
                                            <td colspan="1">4</td>
                                            <td colspan="1">5</td>
                                            <td>6</td>
                                        </tr>

                                                      
                                        <tr class="center-align">
                                            <td>1</td>
                                            <td colspan="2" class="text-left">Total realisations under fines</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr class="center-align">
                                            <td rowspan="4">2</td>
                                            <td colspan="2" class="text-left">Total amount becoming "Unpaid accumulations" of</td>
                                            <td colspan="1">NIL</td>
                                            <td colspan="1">NIL</td>
                                            <td colspan="1"></td>
                                            <td colspan="1"></td>
                                        </tr>
                                        <tr class="center-align">
                                            <td>(i)</td>
                                            <td class="text-left">Basic Wages</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr class="center-align">
                                            <td>(ii)</td>
                                            <td class="text-left">Overtime</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr class="center-align">
                                            <td>(iii)</td>
                                            <td class="text-left">Dearness allowance and other allowances</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr class="center-align">
                                            <td colspan="3">Total of (1) and (2)</td>
                                            <td>NIL</td>
                                            <td>NIL</td>
                                            <td></td>
                                            <td></td>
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
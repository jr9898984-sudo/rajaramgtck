<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                    <div class="card-body">
                        
                        <div style="text-align: right; margin-top: 10px;">
                            @if(!isset($is_pdf)) <!-- Hide button when generating PDF -->
                            <button type="button" class="btn btn-danger" onclick="window.location='{{ url('/All-pdf-generation-forms') }}'">Back</button>
                                <!-- <a href="{{ url('pdf-generate') }}" class="btn btn-primary" target="_blank">
                                    Generate PDF
                                </a>             -->
                            @endif
                        </div>
                        

                            <br>
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                            <table style="border-collapse: collapse; width: 100%; text-align: center; border: 1px solid black;">
                                    <thead>
                                        <tr>
                                            <th colspan="43" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5; border: 1px solid black;">
                                                <div style="display: inline-block;">
                                                    Form - V <br>
                                                    (See sub-rule (1) of Rule 16) <br>
                                                    Register of Employment <br>
                                                    The Tamil Nadu Shops and Establishment Rules, 2022
                                                </div>
                                            </th>

                                        </tr>
                                      
                                        <tr>
                                        <td style="border: 1px solid black; text-align: left;"   colspan="43"> <strong>For the period </strong> From: 01-06-2023 To:30-06-2023</td>
                                    
                                    
                                            </tr>
                                        <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="3">Name and Address of the Establishment:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="40">
                                        Granary Wholesale Private Limited,<br>
                                        No.7/1 A and 7/1 B, Athivakkam Village, Thiruvallar District Puzal Chennai, Chennai - 600052, Tamil Nadu.
                                        </td>
                                            </tr>
                                            <tr>
                                            <tr>
                                            <!-- Name and Address of the Employer -->
                                            <th style="border: 1px solid black; text-align: left;" rowspan="3" colspan="4">
                                                Name and Address of the Employer:
                                            </th>
                                            <td style="border: 1px solid black; text-align: left;" rowspan="3" colspan="15">
                                                Mr. Tarun Mangal
                                                Khatha No. 458/660/64/31/A, Harlur Main Road, Marathahalli, Sub Zone, Mahadevapura Zone, Ward No. 150,
                                                Bengaluru, Karnataka, 560103
                                            </td>

                                            <!-- Festival Holidays Approval -->
                                            <th style="border: 1px solid black; text-align: left;" colspan="3">
                                                Festival Holidays Approval Proceedings No. and Date:
                                            </th>
                                            <td style="border: 1px solid black; text-align: left;" colspan="21">
                                                TNAIL/7CBENFSH468-21-00182 and 24-11-2021
                                            </td>
                                        </tr>

                                        <tr>
                                            <!-- Approved Festival Holidays -->
                                            <th style="border: 1px solid black; text-align: left;" colspan="3" rowspan="2">
                                                Approved Festival Holidays:
                                            </th>

                                            <!-- Holiday Headers -->
                                            <th style="border: 1px solid black; text-align: center;" colspan="5">(1)</th>
                                            <th style="border: 1px solid black; text-align: center;" colspan="4">(2)</th>
                                            <th style="border: 1px solid black; text-align: center;" colspan="4">(3)</th>
                                            <th style="border: 1px solid black; text-align: center;" colspan="4">(4)</th>
                                            <th style="border: 1px solid black; text-align: center;" colspan="4">(5)</th>
                                        </tr>

                                        <tr>
                                            <!-- Holiday Date Details -->
                                            <td style="border: 1px solid black; text-align: center;" colspan="5">
                                                25-12-2023 - Christmas (Sun, Asht.)
                                            </td>
                                            <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                            <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                            <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                            <td style="border: 1px solid black; text-align: center;" colspan="4">-</td>
                                        </tr>

                                            </tr>                                                                 
                                    <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="4"> Name of the Manager/In charge:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="39">
                                        Mr. Sanjay R Nambeesan
                                        </td>
                                            </tr>
                                            <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="4"> Registration Cerificate No :</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="39">
                                        TN/AIL7CBE/NFSH/68-21-00182
                                        </td>
                                            </tr>
                                            <tr>
                                        <td style="border: 1px solid black; text-align: left;"   colspan="43">H-Weekly Holiday, FH - Festival Holiday, NH - National Holiday, EL - Earned Leave, ML - Medical Leave, HW - Holidays with Wages, MBL - Maternity Leave,
                                            SH - Substituted Holidays, SP - Suspension, LOP - Loss of Pay</td>
                                            </tr>
                                                                    
                                           <tr>
                                            <th style="border: 1px solid black;" rowspan="2">Serial Number</th>
                                            <th style="border: 1px solid black;" rowspan="2">ame of the Employee</th>
                                            <th style="border: 1px solid black;" rowspan="2">Employee Identifycation No.</th>
                                            <th style="border: 1px solid black;" rowspan="2">Time at which work commences</th>
                                            <th style="border: 1px solid black;" rowspan="2">Rest  Interval</th>
                                            <th style="border: 1px solid black;" rowspan="2">Time at which work ends</th>
                                            
                                            <th colspan="31" rowspan="2" style="border: 1px solid black;">ADaily Hours of work including overtime (if any)*</th>

                                            <th style="border: 1px solid black;" rowspan="2">Total Days</th>
                                            <th style="border: 1px solid black;" rowspan="2">Total OT Hours Worked</th>
                                            <th style="border: 1px solid black;" rowspan="2">Number of days on Loss of Pay</th>
                                            <th style="border: 1px solid black;" rowspan="2">days on Loss of Pay 11 Benefit availed for working on National Holiday</th>
                                            <th style="border: 1px solid black;" rowspan="2">Benefit availed for working on Festival Holiday</th>
                                            <th style="border: 1px solid black;" rowspan="2">Remarks</th>


                                        </tr>
                                    </thead>
                                    <tbody>
                                       
                                  
                                            

                                            

                                       

                                    </tbody>
                                    <tbody>
                                    <tr>
                                                <td style="border: 1px solid black;">1</td>
                                                <td style="border: 1px solid black;">2</td>
                                                <td style="border: 1px solid black;">3</td>
                                                <td style="border: 1px solid black;">4</td>
                                                <td style="border: 1px solid black;">5</td>
                                                <td style="border: 1px solid black;">6</td>
                                                <td style="border: 1px solid black;">1</td>
                                                <td style="border: 1px solid black;">2</td>
                                                <td style="border: 1px solid black;">3</td>
                                                <td style="border: 1px solid black;">4</td>
                                                <td style="border: 1px solid black;">5</td>
                                                <td style="border: 1px solid black;">6</td>
                                                <td style="border: 1px solid black;">7</td>
                                                <td style="border: 1px solid black;">8</td>
                                                <td style="border: 1px solid black;">9</td>
                                                <td style="border: 1px solid black;">10</td>
                                                <td style="border: 1px solid black;">11</td>
                                                <td style="border: 1px solid black;">12</td>
                                                <td style="border: 1px solid black;">13</td>
                                                <td style="border: 1px solid black;">14</td>
                                                <td style="border: 1px solid black;">15</td>
                                                <td style="border: 1px solid black;">16</td>
                                                <td style="border: 1px solid black;">17</td>
                                                <td style="border: 1px solid black;">18</td>
                                                <td style="border: 1px solid black;">19</td>
                                                <td style="border: 1px solid black;">20</td>
                                                <td style="border: 1px solid black;">21</td>
                                                <td style="border: 1px solid black;">22</td>
                                                <td style="border: 1px solid black;">23</td>
                                                <td style="border: 1px solid black;">24</td>
                                                <td style="border: 1px solid black;">25</td>
                                                <td style="border: 1px solid black;">26</td>
                                                <td style="border: 1px solid black;">27</td>
                                                <td style="border: 1px solid black;">28</td>
                                                <td style="border: 1px solid black;">29</td>
                                                <td style="border: 1px solid black;">30</td>
                                                <td style="border: 1px solid black;">31</td>
                                                <td style="border: 1px solid black;">8</td>
                                                <td style="border: 1px solid black;">9</td>
                                                <td style="border: 1px solid black;">10</td>
                                                <td style="border: 1px solid black;">11</td>
                                                <td style="border: 1px solid black;">12</td>
                                                <td style="border: 1px solid black;">13</td>
                                            </tr>
                                    <tr>
                                                <td style="border: 1px solid black;" >NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>

                                                 <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td> 

                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                            </tr>
                                    <tr>
                                                <th style="border: 1px solid black;" colspan="6">Total</th>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                               
                                                
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                                <td style="border: 1px solid black;">NIL</td>
                                            </tr>
                                    </tbody>
                                </table>
                               Holiday List:  15/06/2023 - Yma Day /Raja Sankranti, 29/06/2023 - Bakrid (Idul Azha), 30/06/2023 - Hui Diwas/Id-Ul-Zuha/Remna Ni
                                </div> <!-- Table Responsive -->
                            </div> <!-- Card Body -->
                        </div> <!-- Card -->
                    </div> <!-- Column -->
                </div> <!-- Row -->
            </div> <!-- Container -->
        </div> <!-- Content Page -->
    </div> <!-- Wrapper -->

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
                                            <th colspan="30" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5; border: 1px solid black;">
                                                <div style="display: inline-block;">
                                                FORM-W <br>
                                                [See Sub-rule(1) of rule(16)]<br>
                                                Register Of Wages  <br>
                                                The Tamil Nadu Shops and Establishment Rules,1948
                                                </div>
                                            </th>

                                        </tr>
                                      
                                        
                                        <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="3">Name and Address of the Establishment:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="8">
                                        Granary Wholesale Private Limited,<br>
                                        No.7/1 A and 7/1 B, Athivakkam Village, Thiruvallar District Puzal Chennai, Chennai - 600052, Tamil Nadu.
                                        </td>
                                        <th style="border: 1px solid black; text-align: center;" colspan="20">Total Number of Persons employed :</th>
                                            </tr>
                                            <tr>
                                        <tr>
                                        <!-- Name and Address of the Employer -->
                                        <th style="border: 1px solid black; text-align: left;"  colspan="3">
                                            Name and Address of the Employer:
                                        </th>
                                        <td style="border: 1px solid black; text-align: left;"  colspan="8">
                                            Mr. Tarun Mangal
                                            Khatha No. 458/660/64/31/A, Harlur Main Road, Marathahalli, Sub Zone, Mahadevapura Zone, Ward No. 150,
                                            Bengaluru, Karnataka, 560103
                                        </td>

                                        <!-- Festival Holidays Approval -->
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">
                                            Men
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">
                                            Women
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">
                                        Male Young Person
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="8">
                                        Female Young Person 
                                        </th>
                                        
                                    </tr>

                                   

                                    

                                                                
                                    <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="3">Name of the Manager/In charge:</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="8">
                                        Mr. Sanjay R Nambeesan
                                        </td>
                                         <!-- Festival Holidays Approval -->
                                         <th style="border: 1px solid black; text-align: center;" colspan="4">
                                         Nil
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">
                                        Nil
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="4">
                                        Nil
                                        </th>
                                        <th style="border: 1px solid black; text-align: center;" colspan="8">
                                        Nil
                                        </th>
                                            </tr>
                                            <tr>
                                        <th style="border: 1px solid black; text-align: left;"   colspan="3"> Registration Cerificate No :</th>
                                        <td style="border: 1px solid black; text-align: left;" colspan="8">
                                        TN/AIL7CBE/NFSH/68-21-00182
                                        </td>
                                        <td style="border: 1px solid black; text-align: center;" colspan="8">
                                        <strong>Wage Period</strong>   Monthly
                                        </td>
                                        <td style="border: 1px solid black; text-align: center;" colspan="4">
                                         <strong> Month</strong> June
                                        </td>
                                        <td style="border: 1px solid black; text-align: center;" colspan="8">
                                        <strong>Year </strong> 2023 
                                         </td>
                                            </tr>
                                           
                                                                    
                                           
                                            <tr>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Serial Number</th>
                                                <th rowspan="3"style="border: 1px solid black; text-align: center;">Name of the Employee</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Employee Identification No.</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Number of Days Worked</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Basic Wage</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Dearness Allowance</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">House Rent Allowance</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Other Allowances (nature may be specified)</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Overtime Wages</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Overtime Wages (wages for EL availed / double wages for National Festival Holidays / wages for accumulated leave)</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Gross Wages</th>  <!-- 3 row spans for Gross Wages -->
                                                <th colspan="13" style="border: 1px solid black; text-align: center;">Deductions</th>  <!-- 12 column spans for Deductions -->
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Net Wages</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Date of Payment</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Unpaid Accumulations</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Rate at which subsistence allowance calculated and amount paid</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Receipt by Employee / Bank Transaction ID and Date</th>
                                                <th rowspan="3" style="border: 1px solid black; text-align: center;">Remarks</th>
                                            </tr>
                                            <tr>
                                            <th  colspan="7"  style="border: 1px solid black; text-align: center;">Advances</th>
                                            <th   colspan="4"style="border: 1px solid black; text-align: center;">Damages/Fine</th>
                                            <th style="border: 1px solid black; text-align: center;" rowspan="2" >Any Other Deductions</th>
                                            <th style="border: 1px solid black; text-align: center;" rowspan="2">Total Deductions</th>
                                            </tr>
                                            <tr>
                                                <th style="border: 1px solid black; text-align: center;" >Provident Fund</th>
                                                <th style="border: 1px solid black; text-align: center;">ESI</th>
                                                <th style="border: 1px solid black; text-align: center;">Labour Welfare Fund</th>
                                                <th style="border: 1px solid black; text-align: center;">Advance Paid</th>
                                                <th style="border: 1px solid black; text-align: center;">Advance Recovery Pending at Beginning of Month</th>
                                                <th style="border: 1px solid black; text-align: center;">Advance Recovered</th>
                                                <th style="border: 1px solid black; text-align: center;">Pending Recovery</th>
                                                <th style="border: 1px solid black; text-align: center;">Deduction Imposed on Damages, Loss, or Fines</th>
                                                <th style="border: 1px solid black; text-align: center;">Deduction Recovery Pending at Beginning of Month</th>
                                                <th style="border: 1px solid black; text-align: center;">Deduction Made on Damages, Loss, or Fines</th>
                                                <th style="border: 1px solid black; text-align: center;">Pending Recovery</th>
                                                
                                            
                                            </tr>
    



                                            <tr>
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

                                            <!-- Generating numbers from 12 to 22 -->
                                            <?php for ($i = 12; $i <= 24; $i++) { ?>
                                                <td style="border: 1px solid black; text-align: center; padding: 10px; min-width: 40px;">
                                                    <?php echo $i; ?>
                                                </td>
                                            <?php } ?>

                                            <!-- Manually adding columns for "Any Other Deductions" (23) and "Total Deductions" (24) -->
                                            <!-- <td style="border: 1px solid black; text-align: center;">23</td>
                                            <td style="border: 1px solid black; text-align: center;">24</td> -->

                                            <!-- Remaining columns -->
                                            <td style="border: 1px solid black;">25</td>
                                            <td style="border: 1px solid black;">26</td>
                                            <td style="border: 1px solid black;">27</td>
                                            <td style="border: 1px solid black;">28</td>
                                            <td style="border: 1px solid black;">29</td>
                                            <td style="border: 1px solid black;">30</td>
                                        </tr>
                                        <tr>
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
                                            
                                            <!-- Advances (7 Columns) -->
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>

                                            <!-- Damages/Fine (4 Columns) -->
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>

                                            <!-- Any Other Deductions (1 Column) -->
                                            <td style="border: 1px solid black;">NIL</td>

                                            <!-- Total Deductions (1 Column) -->
                                            <td style="border: 1px solid black;">NIL</td>

                                            <!-- Remaining Columns -->
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                        </tr>


                                        <!-- total -->
                                       
                                        <tr>
                                            <td style="border: 1px solid black;" colspan="3">Total</td>
                                            <!-- <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td> -->
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            
                                            <!-- Advances (7 Columns) -->
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>

                                            <!-- Damages/Fine (4 Columns) -->
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>

                                            <!-- Any Other Deductions (1 Column) -->
                                            <td style="border: 1px solid black;">NIL</td>

                                            <!-- Total Deductions (1 Column) -->
                                            <td style="border: 1px solid black;">NIL</td>

                                            <!-- Remaining Columns -->
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
                                            <td style="border: 1px solid black;">NIL</td>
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




    
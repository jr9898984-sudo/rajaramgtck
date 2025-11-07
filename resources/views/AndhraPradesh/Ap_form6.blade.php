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
                  padding: 4px;
                  text-align: center;
                  font-size: 11px;
                }
                .text-left { text-align: left; }
                .text-center { text-align: center; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>
                    <tr>
                     <th colspan="30" style="text-align:center; font-size:18px; font-weight:bold;">
                        FORM - 6<br>
                        REGISTER OF EMPLOYEES<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [See Regulation (32) Employees State Insurance (General) Regulations, 1950]
                        </span>
                      </th>

                    </tr>

                    <tr>
                      <th colspan="15" class="text-left">
                        Name of the Factory/Establishment :
                      </th>
                      <th colspan="15" class="text-left">
                      </th>
                    </tr>

                    <tr>
                      <th colspan="8" class="text-left">ESI Code No.</th>
                      <th colspan="7" class="text-left"></th>
                  
                      <th colspan="15" class="text-left">Contribution Period From : ...............  To : ..............</th>
                      </tr>

                    <tr style="background-color:#f1f1f1;">
                      <th rowspan="2">Serial Number</th>
                      <th rowspan="2">Employee Id</th>
                      <th rowspan="2">Insurance Number</th>
                      <th rowspan="2">Name of Insured Person</th>
                      <th rowspan="2">Name of Dispensary to which attached</th>
                      <th rowspan="2">Occupation</th>
                      <th rowspan="2">Dept. and Shift, if any</th>
                      <th rowspan="2">If appointed during the contribution period<br>Date of Appointment</th>

                      <th colspan="3">Month - April / October</th>
                      <th colspan="3">Month - May / November		</th>
                      <th colspan="3">Month - June / December	</th>
                      <th colspan="3">Month - July / January	</th>
                      <th colspan="3">Month - August / February	</th>
                      <th colspan="3">Month - September / March	</th>

                      <th rowspan="2">Total No. of days in contribution period for which wages paid/payable</th>
                      <th rowspan="2">Total Amount of wages paid/payable in the contribution period</th>
                      <th rowspan="2">Total Employees share of contribution in the contribution period (Rs)</th>
                      <th rowspan="2">Daily Wages 25 / 26</th>
                    </tr>
                   

                    <tr style="background-color:#e9e9e9;">
                      <th>No. of days for which wages paid/payable</th>
                      <th>Total Amount of Wages paid/payable</th>
                      <th>Employees' Share of Contribution</th>

                      <th>No. of days for which wages paid/payable</th>
                      <th>Total Amount of Wages paid/payable</th>
                      <th>Employees' Share of Contribution</th>

                      <th>No. of days for which wages paid/payable</th>
                      <th>Total Amount of Wages paid/payable</th>
                      <th>Employees' Share of Contribution</th>

                      <th>No. of days for which wages paid/payable</th>
                      <th>Total Amount of Wages paid/payable</th>
                      <th>Employees' Share of Contribution</th>

                      <th>No. of days for which wages paid/payable</th>
                      <th>Total Amount of Wages paid/payable</th>
                      <th>Employees' Share of Contribution</th>

                      <th>No. of days for which wages paid/payable</th>
                      <th>Total Amount of Wages paid/payable</th>
                      <th>Employees' Share of Contribution</th>
                    </tr>
                     <tr>

                    @for ($i = 1; $i <= 30; $i++)
                        <th>{{ $i }}</th>
                    @endfor
                     </tr>
                  </thead>

                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>EMP001</td>
                      <td>1234567890</td>
                      <td>Ravi Kumar</td>
                      <td>Anna Nagar ESI Dispensary</td>
                      <td>Operator</td>
                      <td>Shift A</td>
                      <td>01-04-2024</td>

                      <td>26</td><td>15,000</td><td>195</td>
                      <td>26</td><td>15,200</td><td>198</td>
                      <td>26</td><td>15,500</td><td>201</td>
                      <td>26</td><td>15,100</td><td>196</td>
                      <td>26</td><td>15,400</td><td>200</td>
                      <td>26</td><td>15,600</td><td>202</td>

                      <td>156</td>
                      <td>91,800</td>
                      <td>1,192</td>
                      <td>3,500</td>
                    </tr>

                    <tr>
                      <td>2</td>
                      <td>EMP002</td>
                      <td>2345678901</td>
                      <td>Priya Devi</td>
                      <td>Ambattur ESI Clinic</td>
                      <td>Helper</td>
                      <td>Shift B</td>
                      <td>15-05-2024</td>

                      <td>25</td><td>12,500</td><td>162</td>
                      <td>25</td><td>12,700</td><td>164</td>
                      <td>25</td><td>12,800</td><td>166</td>
                      <td>25</td><td>12,600</td><td>163</td>
                      <td>25</td><td>12,900</td><td>168</td>
                      <td>25</td><td>13,000</td><td>169</td>

                      <td>150</td>
                      <td>76,500</td>
                      <td>992</td>
                      <td>3,000</td>
                    </tr>

                    <tr>
                      <td>3</td>
                      <td>EMP003</td>
                      <td>3456789012</td>
                      <td>Manoj Kumar</td>
                      <td>Perambur ESI Dispensary</td>
                      <td>Technician</td>
                      <td>Shift C</td>
                      <td>10-06-2024</td>

                      <td>26</td><td>14,800</td><td>192</td>
                      <td>26</td><td>15,000</td><td>195</td>
                      <td>26</td><td>15,300</td><td>199</td>
                      <td>26</td><td>15,200</td><td>197</td>
                      <td>26</td><td>15,400</td><td>200</td>
                      <td>26</td><td>15,500</td><td>201</td>

                      <td>156</td>
                      <td>91,200</td>
                      <td>1,184</td>
                      <td>3,480</td>
                    </tr>
                  
                  <tr>
                  @php
                      // total number of data columns after first 8 (6 months × 3 cols = 18 + 4 totals = 22)
                      $totalCols = 22;
                  @endphp

                  @foreach (['Total', "Employers' Share", 'Grand Total'] as $label)
                  <tr>
                    <td colspan="8"><b>{{ $label }}</b></td>
                    @for ($i = 1; $i <= $totalCols; $i++)
                        @if ($i % 3 == 1 && $i <= 18)
                            <td style="border:none;">&nbsp;</td> <!-- hide No. of days columns -->
                        @else
                            <td></td>
                        @endif
                    @endfor
                  </tr>
                  @endforeach


                  </tbody>
                

                  
                </table>
            </div> <!-- card-body -->
          </div> <!-- card -->
        </div> <!-- col -->
      </div> <!-- row -->
    </div> <!-- container -->
  </div> <!-- content-page -->
</div> <!-- wrapper -->

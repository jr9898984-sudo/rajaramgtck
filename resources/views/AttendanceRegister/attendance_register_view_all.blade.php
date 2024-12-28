<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">
                               
                                Employee  Attendance Register Details 
                                <!-- {{ $attendanceDetails->branch_name }} -->
                                
                            </h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">
                            <!-- Check if attendance details exist -->
                           
                                <!-- Section 1: Employee Name -->
                               <!-- Section 1: Employee Name and First Three Details -->
                            <section>
                          
                                <table class="table table-bordered">
                                
                                    <tbody>
                                      
                                        <tr>
                                        <td>Branch Name: <br><strong>{{ $attendanceDetails->branch_name }}</strong></td>
                                        <td>Employee Id: <br><strong>{{ $attendanceDetails->employee_id}}</strong></td>
                                        <td>Employee Name:<br><strong>{{ $attendanceDetails->full_name }}</strong></td>
                                        <td>Designation Name:<br><strong>{{ $attendanceDetails->designation_name }}</strong></td>



                                           
                                        </tr>
                                    </tbody>
                                </table>
                            </section>


                         
                               

                                <!-- Section 3: Display Key-Value Pairs (Split into Two Tables) -->
                            <?php
                            use Carbon\Carbon;

                            // Function to format keys if they match a date format
                            function formatKey($key) {
                                try {
                                    // Replace underscores with hyphens and check if it's a valid date
                                    $date = Carbon::createFromFormat('Y_m_d', str_replace('_', '-', $key));
                                    return $date->format('d M, Y'); // Format as '12 Dec, 2002'
                                } catch (Exception $e) {
                                    return ucfirst(str_replace('_', ' ', $key)); // Return original key if not a valid date
                                }
                            }

                            // Convert the object to an array
                            $empDetailsArray = (array) $empDetails;

                            // Remove the first 14 elements
                            $filteredDetails = array_slice($empDetailsArray, 0, null, true);

                            // Set the number of items per table
                            $itemsPerTable = 8;

                            // Calculate how many extra items there are after dividing equally
                            $extraItems = count($filteredDetails) % 4;

                            // Split the array into 4 parts, each containing 8 items, except for the last table
                            $table1 = array_slice($filteredDetails, 0, $itemsPerTable, true);
                            $table2 = array_slice($filteredDetails, count($table1), $itemsPerTable, true);
                            $table3 = array_slice($filteredDetails, count($table1) + count($table2), $itemsPerTable, true);

                            // Remove last 2 entries from $table4
                            $table4 = array_slice($filteredDetails, count($table1) + count($table2) + count($table3), $itemsPerTable + $extraItems, true);
                            $table4 = array_slice($table4, 0, count($table4) - 2, true); // Remove the last 2 entries

                            // Extract the last 2 items to display in a separate row
                            $lastTwoItems = array_slice($filteredDetails, count($table1) + count($table2) + count($table3) + count($table4), 2);
                        ?>

                        <div class="row">
                            <!-- Table 1 -->
                            <div class="col-md-3">
                                <table class="table table-bordered">
                                    <tbody>
                                        @foreach($table1 as $key => $value)
                                            <tr>
                                                <td>
                                                    {{ formatKey($key) }}: 
                                                    <br><strong>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Table 2 -->
                            <div class="col-md-3">
                                <table class="table table-bordered">
                                    <tbody>
                                        @foreach($table2 as $key => $value)
                                            <tr>
                                                <td>
                                                    {{ formatKey($key) }}: 
                                                    <br><strong>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Table 3 -->
                            <div class="col-md-3">
                                <table class="table table-bordered">
                                    <tbody>
                                        @foreach($table3 as $key => $value)
                                            <tr>
                                                <td>
                                                    {{ formatKey($key) }}: 
                                                    <br><strong>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Table 4 -->
                            <div class="col-md-3">
                                <table class="table table-bordered">
                                    <tbody>
                                        @foreach($table4 as $key => $value)
                                            <tr>
                                                <td>
                                                    {{ formatKey($key) }}: 
                                                    <br><strong>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Display last two items in a new row -->
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            @foreach($lastTwoItems as $key => $value)
                                                <td>
                                                    {{ formatKey($key) }}: 
                                                    <strong>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</strong>
                                                </td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                           
                        </div>

                        <!-- Back Button -->
                        <div class="form-group text-center">
                            <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/attendance') }}'">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

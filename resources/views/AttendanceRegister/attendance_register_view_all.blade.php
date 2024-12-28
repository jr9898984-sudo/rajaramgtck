<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger shadow-lg">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg">
                    <div class="card-header d-flex justify-content-between align-items-center shadow-sm p-3">
                        <div class="header-title">
                            <h2 class="font-weight-bold mb-0">Employee Attendance Register Details</h2>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">

                            <!-- Employee Info Section -->
                            <section>
                                <table class="table table-bordered shadow-sm">
                                    <tbody>
                                        <tr>
                                            <td>Branch Name: <br><strong>{{ $attendanceDetails->branch_name }}</strong></td>
                                            <td>Employee Id: <br><strong>{{ $attendanceDetails->employee_id }}</strong></td>
                                            <td>Employee Name: <br><strong>{{ $attendanceDetails->full_name }}</strong></td>
                                            <td>Designation Name: <br><strong>{{ $attendanceDetails->designation_name }}</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </section>

                            <!-- Section for Employee Details (Dynamic JSON Handling) -->
                            <?php

                            // Convert the object to an array
                            $empDetailsArray = (array) $empDetails;
                            $filteredDetails = array_slice($empDetailsArray, 0, null, true); 

                            // Set the number of items per table
                            $itemsPerTable = 8;
                            $extraItems = count($filteredDetails) % 4;

                            // Split data into sections for tables
                            $table1 = array_slice($filteredDetails, 0, $itemsPerTable, true);
                            $table2 = array_slice($filteredDetails, count($table1), $itemsPerTable, true);
                            $table3 = array_slice($filteredDetails, count($table1) + count($table2), $itemsPerTable, true);
                            $table4 = array_slice($filteredDetails, count($table1) + count($table2) + count($table3), $itemsPerTable + $extraItems, true);
                            $table4 = array_slice($table4, 0, count($table4) - 2, true); // Remove the last 2 entries

                            // Extract the last two items
                            $lastTwoItems = array_slice($filteredDetails, count($table1) + count($table2) + count($table3) + count($table4), 2);
                            ?>
                             <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-bordered shadow-sm">
                                            <tbody>
                                                <tr>
                                                    @foreach($lastTwoItems as $key => $value)
                                                        <td>
                                                            {{ ucfirst(str_replace('_', ' ', $key)) }}: <br> 
                                                            <strong>
                                                                @if(is_string($value) && preg_match('/^\[.*\]$/', $value))
                                                                    {{ implode(', ', json_decode($value)) }}
                                                                @elseif(is_array($value) || is_object($value))
                                                                    {{ implode(', ', (array) $value) }}
                                                                @else
                                                                    {{ $value }}
                                                                @endif
                                                            </strong>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            <!-- Display Tables -->
                            <div class="border border-3 border-dark p-3 mb-4 shadow-lg">
                            <div class="row">
                                @foreach (['table1', 'table2', 'table3', 'table4'] as $tableName)
                                    <div class="col-md-3 mb-4">
                                        <table class="table table-bordered shadow-sm">
                                            <tbody>
                                                @foreach($$tableName as $key => $value)
                                                    <tr>
                                                        <td>
                                                            @if (strtotime($key)) 

                                                            {{ \Carbon\Carbon::parse($key)->format('d M Y') }}
                                                            @else
                                                                {{ ucfirst(str_replace('_', ' ', $key)) }}: 
                                                            @endif
                                                            <br>
                                                            <h3>
                                                                @if(is_array($value) || is_object($value))
                                                                    {{ json_encode($value) }} 
                                                                @else
                                                                    <span 
                                                                        @if (str_contains($value, 'P')) 
                                                                            class="text-success font-weight-bold"  
                                                                        @elseif (str_contains($value, 'A')) 
                                                                            class="text-danger font-weight-bold" 
                                                                        @elseif (str_contains($value, 'H')) 
                                                                            class="text-primary font-weight-bold" 
                                                                        @else 
                                                                        class="text-dark font-weight-bold" 
                                                                        @endif
                                                                        >
                                                                        {{ $value }}
                                                                    </span>
                                                                @endif
                                                            </h3>

                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        </div>

                           

                        </div>

                        <div class="form-group text-center">
                            <button type="button" class="btn btn-danger mt-2 mx-4 shadow-sm" onclick="window.location='{{ url('/attendance') }}'">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

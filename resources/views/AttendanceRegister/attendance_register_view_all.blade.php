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
                               
                                {{ $empDetails->{'Employee ID'} ?? 'N/A' }} - Attendance Register Details 
                                {{ $attendanceDetails->branch_name }}
                                
                            </h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">
                            <!-- Check if attendance details exist -->
                            @if($attendanceDetails)
                                <!-- Section 1: Employee Name -->
                                <section>
                                    <h5>Employee Name</h5>
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr>
                                        <td>Branch Name</strong><br><strong>{{ $attendanceDetails->branch_name }}</strong></td>

                                            </tr>
                                        </thead>
                                    </table>
                                </section>

                                <!-- Section 2: Branch Name -->
                               

                                <!-- Section 3: Display Key-Value Pairs (Split into Two Tables) -->
                                <section>
                               <div class="row">
    <!-- Table 1 -->
    <div class="col-md-2">
        <table class="table table-bordered">
            <thead>
                <!-- You can add headings if needed -->
            </thead>
            <tbody>
                @php
                    // Convert the object to an array
                    $empDetailsArray = (array) $empDetails;
                    // Split the array into five parts
                    $firstFifth = array_slice($empDetailsArray, 0, ceil(count($empDetailsArray) / 5), true);
                @endphp
                @foreach($firstFifth as $key => $value)
                    <tr>
                        <td>
                            {{ $key }}<br>
                         <strong>   <span>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</span></strong>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table 2 -->
    <div class="col-md-2">
        <table class="table table-bordered">
            <thead>
                <!-- Add table headings if needed -->
            </thead>
            <tbody>
                @php
                    // Get the second fifth of the array
                    $secondFifth = array_slice($empDetailsArray, ceil(count($empDetailsArray) / 5), ceil(count($empDetailsArray) / 5), true);
                @endphp
                @foreach($secondFifth as $key => $value)
                    <tr>
                        <td>
                            {{ $key }}<br>
                            <strong>  <span>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</span></strong>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table 3 -->
    <div class="col-md-2">
        <table class="table table-bordered">
            <thead>
                <!-- Add table headings if needed -->
            </thead>
            <tbody>
                @php
                    // Get the third fifth of the array
                    $thirdFifth = array_slice($empDetailsArray, ceil(count($empDetailsArray) * 2 / 5), ceil(count($empDetailsArray) / 5), true);
                @endphp
                @foreach($thirdFifth as $key => $value)
                    <tr>
                        <td>
                            {{ $key }}<br>
                            <strong>      <span>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</span></strong>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table 4 -->
    <div class="col-md-2">
        <table class="table table-bordered">
            <thead>
                <!-- Add table headings if needed -->
            </thead>
            <tbody>
                @php
                    // Get the fourth fifth of the array
                    $fourthFifth = array_slice($empDetailsArray, ceil(count($empDetailsArray) * 3 / 5), ceil(count($empDetailsArray) / 5), true);
                @endphp
                @foreach($fourthFifth as $key => $value)
                    <tr>
                        <td>
                            {{ $key }}<br>
                            <strong> <span>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</span></strong>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table 5 -->
    <div class="col-md-2">
        <table class="table table-bordered">
            <thead>
                <!-- Add table headings if needed -->
            </thead>
            <tbody>
                @php
                    // Get the last fifth of the array
                    $lastFifth = array_slice($empDetailsArray, ceil(count($empDetailsArray) * 4 / 5), null, true);
                @endphp
                @foreach($lastFifth as $key => $value)
                    <tr>
                        <td>
                            {{ $key }}<br>
                            <strong>  <span>{{ is_array($value) || is_object($value) ? json_encode($value) : $value }}</span></strong>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


                            @endif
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

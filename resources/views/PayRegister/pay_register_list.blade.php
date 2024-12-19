
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach


<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

        @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif


            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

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
                                <h4 class="card-title"> Pay Register List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <!-- Action Buttons -->
                                <div class="col-sm-12">
                                <div class="user-list-files d-flex">
                                    <!-- Button to Trigger Upload File Modal with spacing on the right -->
                                    <button class="btn bg-primary me-2" id="uploadFileButton">
                                        Upload File
                                    </button>
                                            &nbsp    &nbsp    &nbsp    &nbsp
                                    <!-- Button for Add New with spacing on the left -->
                                    <!-- <button class="btn bg-success" id="AddNewButton">
                                        Add New
                                    </button> -->

                                </div>

                                </div>
                            </div><br>
                          <!-- <h3>Month : 1-Sep-2024 TO 1-OCT-2024</h3> -->
                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Branch Name</th>
                                            <th>Employee No</th>
                                            <th>Gross Salary</th>
                                            <th>Deduction </th>
                                            <th>Net Salary</th>
                                            <th>View </th>

                                    

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($employees) && count($employees) )
                                            @foreach ($employees as $index => $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->branch_name }}</td>
                                                    <td>{{ $item->employee_id }}</td>
                                                    <td>{{ json_decode($item->emp_details)->{'Total GROSS'} }}</td>
                                                    <td>{{ json_decode($item->emp_details)->{'DEDUCTIONS'} }}</td>

                                                    <td>{{ json_decode($item->emp_details)->{'Net SALARY'} }}</td>
                                                    <td>
                                                    <button class="btn bg-primary" id="ViewAllButton" data-pay_reg_id-id="{{ $item->pay_reg_id }}">
                                                        View All
                                                    </button>
                                                   
                                                    </td>
                                                </tr>
                                            @endforeach
                                   
                                        @endif
                                    </tbody>
                                 
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Wrapper End -->

<!-- DataTables JS and CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<!-- DataTable Initialization -->
<script>
$(document).ready(function() {
    $('#user-list-table').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "lengthChange": false,
        "pageLength": 10 // Default number of rows per page
    });
});


</script>



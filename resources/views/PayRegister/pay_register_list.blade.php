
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
                            <?php
                                $currentDate = \Carbon\Carbon::parse(\Carbon\Carbon::now()->startOfMonth()->format('M d Y'));
                                $nextMonthDate = \Carbon\Carbon::parse(\Carbon\Carbon::now()->addMonth()->startOfMonth()->format('M d Y'));
                                ?>

                                <h3>Month : {{ $currentDate->format('M Y') }} AND {{ $nextMonthDate->format('M  Y') }}</h3>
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
                                                    <td>{{ json_decode($item->emp_details)->{'TOTAL_GROSS'} }}</td>
                                                    <td>{{ json_decode($item->emp_details)->{'DEDUCTIONS'} }}</td>

                                                    <td>{{ json_decode($item->emp_details)->{'NET_SALARY'} }}</td>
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


$(document).ready(function () {
    $('#user-list-table').on('click', '#ViewAllButton', function () {
        const payRegId = $(this).data('pay_reg_id-id');
        const modal = $('#viewAllModal');

        $.ajax({
            url: `/getEmployeeDetails/${payRegId}`,
            method: 'GET',
            success: function (response) {
                if (!response || !response[0]) {
                    alert('Invalid data received. Please check the server response.');
                    return;
                }

                // Update modal title with dynamic data
                $('#viewAllModalLabel').html(`${response.branch_name || 'Unknown'} - Employee Details for <strong>(${response.employee_id || 'Unknown'})</strong>`);

                const empDetails = response[0];
                const defaultText = 'N/A';

                console.log(response)
                // Define columns to exclude (with trimmed keys)
                const excludedColumns = ['EMPLOYEE_ID', 'emp_comapny_job_id', 'status'];  // Columns you want to exclude

                // Clear existing table rows
                const tableBody = modal.find('table tbody');
                tableBody.empty();

                // Dynamically populate table rows in sets of three columns
                let rowContent = '';
                let colCount = 0;

                for (const key in empDetails) {
                    if (Object.hasOwnProperty.call(empDetails, key)) {
                        // Trim the key to ensure no leading/trailing spaces when checking
                        const trimmedKey = key.trim();

                        // Skip the excluded columns
                        if (excludedColumns.includes(trimmedKey)) {
                            continue;
                        }

                        // Apply logic: Replace only null or undefined with 'N/A', keep 0 intact
                        const value = (empDetails[key] === null || empDetails[key] === undefined) ? defaultText : empDetails[key];
                        colCount++;

                        rowContent += `
                            <td class="font-weight-bold">${key.replace(/_/g, ' ')}</td>
                            <td>${value}</td>
                        `;

                        // Check if the row should break after three columns
                        if (colCount % 3 === 0) {
                            tableBody.append(`<tr>${rowContent}</tr>`);
                            rowContent = ''; // Reset row content
                        }
                    }
                }

                // Append the remaining columns, if any
                if (rowContent) {
                    tableBody.append(`<tr>${rowContent}</tr>`);
                }

                // Show the modal
                modal.modal('show');
            },
            error: function () {
                alert('Error fetching employee details.');
            },
        });
    });
});

</script>



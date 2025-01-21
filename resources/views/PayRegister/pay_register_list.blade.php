
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach


<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Pay Register </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Pay Register </li>
            </ol>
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

                                <div class="user-list-files d-flex justify-content-end">
                                    <!-- Button to Trigger Upload File Modal -->
                                    <button class="btn bg-primary" id="uploadFileButton" data-toggle="modal" data-target="#uploadModal">
                                        Upload File
                                    </button>
                                </div>


                                </div>
                            </div><br>
                          

                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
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
                                                    <td>{{ json_decode($item->emp_details)->{'EARNED_WAGES_TOTAL'} }}</td>
                                                    <td>{{ json_decode($item->emp_details)->{'DEDUCTIONS_TOTAL'} }}</td>

                                                    <td>{{ json_decode($item->emp_details)->{'NET_PAYABLE'} }}</td>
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

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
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
        
        console.log("PayRegId: ", payRegId);  // Debug log

        $.ajax({
            url: `/getEmployeeDetails/${payRegId}`,
            method: 'GET',
            success: function (response) {
                console.log("AJAX Response: ", response);  // Debug log
                
                if (!response || !response.branch_name) {
                    alert('Invalid data received. Please check the server response.');
                    return;
                }

                // Update modal title with dynamic data
                $('#viewAllModalLabel').html(`<strong>${response.branch_name || 'Unknown'}</strong> - Employee Details for <strong>(${response.employee_id || 'Unknown'})</strong>`);

                const empDetails = response.empDetails || {};  // Make sure empDetails is retrieved from response
                const defaultText = 'N/A';

                // Define columns to exclude (with trimmed keys)
                const excludedColumns = ['EMPLOYEE_ID', 'emp_comapny_job_id', 'status'];  // Columns you want to exclude

                // Clear existing table rows
                const tableBody = modal.find('table tbody');
                tableBody.empty();

                // Variables to track rows and columns
                let rowContent = '';
                let colCount = 0;

                // Loop through the employee details and create rows with 5 columns per row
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

                        // Add the key-value pair as a table cell
                        rowContent += `
                            <td>
                                ${key.replace(/_/g, ' ')}: 
                                <br><strong>${(Array.isArray(value) || typeof value === 'object') ? JSON.stringify(value) : value}</strong>
                            </td>
                        `;

                        // If 5 columns are added, create a new row
                        if (colCount % 5 === 0) {
                            tableBody.append(`<tr>${rowContent}</tr>`);
                            rowContent = ''; // Reset row content
                        }
                    }
                }

                // If there are remaining columns (less than 5), append them as well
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



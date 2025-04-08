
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
            @if (session('success')) <div class="alert alert-success">{{ session('success') }} @if(session('danger')) <b class="alert alert-danger">{{ session('danger') }}</b> @endif @if(session()->has('exportData')) <a href="{{ route('download.mismatchedEmployees') }}" class="btn btn-success">Download Excel</a> @endif </div> @endif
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
                        <br>
                      

                        
                        <div class="card-body">
                        <div class="d-flex flex-wrap gap-3 mb-3">
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Group Name</h6>
                                <h5 class="fw-bold">{{ $employees->first()->company_name ?? 'N/A' }}</h5>
                            </div>
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Entity Name</h6>
                                <h5 class="fw-bold">{{ $employees->first()->entity_name ?? 'N/A' }}</h5>
                            </div>
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Branch Name</h6>
                                <h5 class="fw-bold">{{ $employees->first()->branch_name ?? 'N/A' }}</h5>
                            </div>
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Attendance Month</h6>
                                <h5 class="fw-bold">{{ isset($employees->first()->monthly_start_date) ? \Carbon\Carbon::parse($employees->first()->monthly_start_date)->format('M Y') : 'N/A' }}</h5>
                            </div>
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Total Employees</h6>
                                <h5 class="fw-bold">{{ $employees->count() }}</h5>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-danger shadow-sm mt-2" onclick="window.location='{{ url('/monthly-pay-register') }}'">
                                <i class="ri-arrow-left-line"></i> Back
                            </button>
                        </div>
                           

                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                             <th>Employee Id</th>
                                             <th>Employee Name</th>
                                            <th>Gross Salary</th>
                                            <th>Deduction </th>
                                            <th>Net Salary</th>
                                            <th>Date of Payment </th>
                                            <th>View </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                    @if (isset($employees) && count($employees))
                                    @foreach ($employees as $index => $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                            
                                                <td>{{ $item->employee_id }}</td>
                                                <td>{{ $item->full_name }}</td>
                                                
                                                {{-- Safely decode JSON --}}
                                                @php
                                                    $details = json_decode($item->emp_details);
                                                @endphp

                                                <td>₹{{ number_format($details->EARNED_WAGES_TOTAL ?? 0) }}</td>
                                                <td>₹{{ number_format($details->DEDUCTIONS_TOTAL ?? 0) }}</td>

                                                {{-- Now NET_PAYABLE will work correctly --}}
                                                <td>₹{{ number_format($item->NET_PAYABLE ?? 0) }}</td>

                                                <td>
                                                    {{ \Carbon\Carbon::parse($details->DATE_OF_PAYMENT ?? now())->format('d M, Y') }}
                                                </td>

                                                <td style="display: flex; gap: 10px; align-items: center;">
                                                    <form action="{{ route('salary.edit') }}" method="GET">
                                                        <input type="hidden" name="pay_reg_id" value="{{ $item->pay_reg_id }}">
                                                        <button type="submit" class="btn btn-success">Edit</button>
                                                    </form>

                                                    <button class="btn btn-info" id="ViewAllButton" data-pay_reg_id="{{ $item->pay_reg_id }}">
                                                        View All
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach

                                    @else
                                        <tr>
                                            <td colspan="10">No employees found for the selected payroll month.</td>
                                        </tr>
                                    @endif
                                   </tbody>                               
    </div>
</div>
<!-- Wrapper End -->

<!-- DataTables JS and CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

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
<script>
$(document).ready(function () {
    $(document).on('click', '#ViewAllButton', function () {
        const payRegId = $(this).data('pay_reg_id'); // Get PayRegId from the button
        const modal = $('#viewAllModal');

        // Log for debugging
        console.log("PayRegId: ", payRegId);

        // Make AJAX request
        $.ajax({
            url: `/getEmployeeDetails/${payRegId}`,
            method: 'GET',
            success: function (response) {
                console.log("Response: ", response);

                if (!response || !response.branch_name) {
                    alert('No data found for the selected record.');
                    return;
                }

                // Update modal title with Branch Name
                $('#viewAllModalLabel').html(`<strong>${response.branch_name}</strong> - Employee Details <strong>${response.employee_id}</strong>`);

                // Add Employee ID and Branch Name to the modal table
                $('#employeeInfo').html(`
                    <tr>
                    </tr>
                `);

                // Parse emp_details JSON string
                let empDetails = {};
                try {
                    empDetails = JSON.parse(response.emp_details);
                } catch (e) {
                    console.error("Failed to parse emp_details:", e);
                    empDetails = { error: "Invalid data format" };
                }

                // Clear existing table content for dynamic details
                $('#detailsTable').empty();

                // Prepare rows with 3 columns per row
                const fields = Object.entries(empDetails); // Convert JSON object to an array of [key, value]
                for (let i = 0; i < fields.length; i += 3) {
                    const row = `
                        <tr>
                            <td>${fields[i] ? `${fields[i][0].replace(/_/g, ' ')}: <strong>${fields[i][1]}</strong>` : ''}</td>
                            <td>${fields[i + 1] ? `${fields[i + 1][0].replace(/_/g, ' ')}: <strong>${fields[i + 1][1]}</strong>` : ''}</td>
                            <td>${fields[i + 2] ? `${fields[i + 2][0].replace(/_/g, ' ')}: <strong>${fields[i + 2][1]}</strong>` : ''}</td>
                        </tr>
                    `;
                    $('#detailsTable').append(row);
                }

                // Show the modal
                modal.modal('show');
            },
            error: function () {
                alert('Failed to fetch details. Please try again.');
            }
        });
    });
});
</script>


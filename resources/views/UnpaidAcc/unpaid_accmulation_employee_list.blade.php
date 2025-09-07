{{-- Include Modals --}}
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach

<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">

            <!-- Header Section -->
            <h1 class="mt-4">Unpaid Accumulations</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / Unpaid Accumulations</li>
            </ol>

            <!-- Session Alerts -->
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                    @if(session('danger'))
                        <br><b class="alert alert-danger">{{ session('danger') }}</b>
                    @endif
                    @if(session()->has('exportData') && session('danger'))
                        <br><a href="{{ route('download.mismatchedEmployees') }}" class="btn btn-success mt-2">Download Excel</a>
                    @endif

                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Unpaid Accumulations List</h4>
                            </div>
                        </div>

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
                                    <h5 class="fw-bold">{{ isset($employees->first()->unpaid_monthly_start_date) ? \Carbon\Carbon::parse($employees->first()->unpaid_monthly_start_date)->format('M Y') : 'N/A' }}</h5>
                                </div>
                                <div class="card shadow-sm p-3 flex-fill">
                                    <h6 class="text-muted">Total Employees</h6>
                                    <h5 class="fw-bold">{{ $employees->count() }}</h5>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="button" class="btn btn-danger shadow-sm mt-2" onclick="window.location='{{ url('/unpaid-accumulations') }}'">
                                    <i class="ri-arrow-left-line"></i> Back
                                </button>
                            </div>

                            <!-- DataTable -->
                            <div class="table-responsive mt-4">
                                <table id="datatablesSimple" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Employee Id</th>
                                            <th>Employee Name</th>
                                            <th>Basic Wages</th>
                                            <th>Fines</th>
                                            <th>Date of Due</th>
                                            <th>View</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($employees as $index => $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->employee_id }}</td>
                                                <td>{{ $item->full_name }}</td>
                                                <td>₹ {{ number_format($item->UNPAID_ACCUMULATION_BASIC_WAGES ?? 0) }}</td>
                                                <td>₹ {{ number_format($item->UNPAID_ACCUMULATION_FINES ?? 0) }}</td>
                                                <td>{{ $item->UNPAID_ACCUMULATION_DUE_DATE  }}</td>
                                                <td style="display: flex; gap: 10px;">
                                                    <form action="{{ route('unpaid_accumulation.edit') }}" method="GET">
                                                        <input type="hidden" name="unpaid_accumulation_id" value="{{ $item->unpaid_accumulation_id }}">
                                                        <button type="submit" class="btn btn-success btn-sm">Edit</button>
                                                    </form>
                                                    <button class="btn btn-info btn-sm" id="ViewAllButton" data-unpaid_accumulation_id="{{ $item->unpaid_accumulation_id }}">
                                                        View All
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">No employees found for the selected payroll month.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div> <!-- card-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Required CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<!-- DataTable Initialization -->
<script>
    window.addEventListener('DOMContentLoaded', event => {
        const datatablesSimple = document.getElementById('datatablesSimple');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
    });
</script>
<script>
$(document).ready(function () {
    function formatKey(key) {
        return key
            .replace(/^UNPAID_ACCUMULATION_/, 'UA ')
            .replace(/_/g, ' ')
            .replace(/&/g, 'and')
            .toUpperCase();
    }

    function formatDate(dateString) {
        if (!dateString) return '';
        const options = { day: '2-digit', month: 'short', year: 'numeric' };
        const date = new Date(dateString);
        if (isNaN(date)) return dateString;  // fallback if invalid date
        return date.toLocaleDateString('en-US', options);
    }

    $(document).on('click', '#ViewAllButton', function () {
        const unpaid_accumulation_id = $(this).data('unpaid_accumulation_id');

        $.get(`/getunpaidEmployeeDetails/${unpaid_accumulation_id}`, function (response) {
            $('#viewAllModalLabel').html(
                `<strong>${response.branch_name}</strong> - Employee ID: <strong>${response.employee_id}</strong>`
            );

            $('#detailsTable').empty();

            const unpaidDetails = typeof response.unpaid_emp_details === 'string'
                ? JSON.parse(response.unpaid_emp_details)
                : response.unpaid_emp_details;

            const skipKeys = ['BRANCH_CODE', 'EMPLOYEE_ID', 'employee_personal_id'];

            const entries = Object.entries(unpaidDetails).filter(([key]) => !skipKeys.includes(key));

            for (let i = 0; i < entries.length; i += 3) {
                $('#detailsTable').append(`
                    <tr>
                        <td><strong>${formatKey(entries[i][0])}</strong>: ${entries[i][0] === 'UNPAID_ACCUMULATION_DUE_DATE' ? formatDate(entries[i][1]) : entries[i][1]}</td>
                        <td><strong>${entries[i + 1] ? formatKey(entries[i + 1][0]) : ''}</strong>: ${entries[i + 1] ? (entries[i + 1][0] === 'UNPAID_ACCUMULATION_DUE_DATE' ? formatDate(entries[i + 1][1]) : entries[i + 1][1]) : ''}</td>
                        <td><strong>${entries[i + 2] ? formatKey(entries[i + 2][0]) : ''}</strong>: ${entries[i + 2] ? (entries[i + 2][0] === 'UNPAID_ACCUMULATION_DUE_DATE' ? formatDate(entries[i + 2][1]) : entries[i + 2][1]) : ''}</td>
                    </tr>
                `);
            }

            $('#viewAllModal').modal('show');
        });
    });
});
</script>


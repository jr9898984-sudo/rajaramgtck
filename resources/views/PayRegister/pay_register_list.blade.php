{{-- Include Modals --}}
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach

<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">

            <!-- Header Section -->
            <h1 class="mt-4">Pay Register</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / Pay Register</li>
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
                                <h4 class="card-title">Pay Register List</h4>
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
                            <div class="table-responsive mt-4">
                                <table id="datatablesSimple" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center" >Sno</th>
                                            <th class="text-center" >Employee Id</th>
                                            <th  >Employee Name</th>
                                            <th class="text-center" >Gross Salary</th>
                                            <th class="text-center" >Deduction</th>
                                            <th class="text-center" >Net Salary</th>
                                            <th class="text-center" >Date of Payment</th>
                                            <th class="text-center" >View</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($employees as $index => $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center" >{{ $item->employee_id }}</td>
                                                <td >{{ $item->full_name }}</td>
                                                <td class="text-center" >₹{{ number_format($item->EARNED_WAGES_TOTAL ?? 0) }}</td>
                                                <td class="text-center" >₹{{ number_format($item->DEDUCTIONS_TOTAL ?? 0) }}</td>
                                                <td class="text-center" >₹{{ number_format($item->NET_PAYABLE ?? 0) }}</td>
                                                    <td class="text-center">
                                                        {{ $item->DATE_OF_PAYMENT ? \Carbon\Carbon::parse($item->DATE_OF_PAYMENT)->format('d M, Y') : '-' }}
                                                    </td>
                                                <td style="display: flex; gap: 10px;">
                                                    <form action="{{ route('salary.edit') }}" method="GET">
                                                        <input type="hidden" name="pay_reg_id" value="{{ $item->pay_reg_id }}">
                                                        <button type="submit" class="btn btn-success btn-sm">Edit</button>
                                                    </form>
                                                    <button class="btn btn-info btn-sm" id="ViewAllButton" data-pay_reg_id="{{ $item->pay_reg_id }}">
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
    $(document).on('click', '#ViewAllButton', function () {
        const payRegId = $(this).data('pay_reg_id');

        $.get(`/getEmployeeDetails/${payRegId}`, function (response) {
            $('#viewAllModalLabel').html(
                `<strong>${response.branch_name}</strong> - Employee ID: <strong>${response.employee_id}</strong>`
            );

            $('#detailsTable').empty();

            const skip = [
                'id', 'pay_reg_id', 'branch_entity_id',
                'employee_id', 'branch_name',
                'is_active', 'created_at', 'updated_at'
            ];
            const data = Object.entries(response).filter(([key]) => !skip.includes(key));

            for (let i = 0; i < data.length; i += 3) {
                $('#detailsTable').append(`
                    <tr>
                        <td>${data[i] ? `${data[i][0].replace(/_/g, ' ')}: <strong>${data[i][1]}</strong>` : ''}</td>
                        <td>${data[i + 1] ? `${data[i + 1][0].replace(/_/g, ' ')}: <strong>${data[i + 1][1]}</strong>` : ''}</td>
                        <td>${data[i + 2] ? `${data[i + 2][0].replace(/_/g, ' ')}: <strong>${data[i + 2][1]}</strong>` : ''}</td>
                    </tr>
                `);
            }

            $('#viewAllModal').modal('show');
        });
    });
});
</script>

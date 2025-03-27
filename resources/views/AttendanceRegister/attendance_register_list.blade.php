

<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
    <!-- Welcome Section -->  
    <h1 class="mt-4">Attendance Register</h1>
    <ol class=" mb-4" style="padding-left: 0;">
        <li class="breadcrumb-item active">Dashboard/Attendance Register</li>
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
                                <h4 class="card-title">Attendance Register List</h4>
                            </div>
                        </div>

                        
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-3 mb-3">
                                <div class="card shadow-sm p-3 flex-fill">
                                    <h6 class="text-muted">Group Name</h6>
                                    <h5 class="fw-bold">{{ $attendance->first()->company_name ?? 'N/A' }}</h5>
                                </div>
                                <div class="card shadow-sm p-3 flex-fill">
                                    <h6 class="text-muted">Entity Name</h6>
                                    <h5 class="fw-bold">{{ $attendance->first()->entity_name ?? 'N/A' }}</h5>
                                </div>
                                <div class="card shadow-sm p-3 flex-fill">
                                    <h6 class="text-muted">Branch Name</h6>
                                    <h5 class="fw-bold">{{ $attendance->first()->branch_name ?? 'N/A' }}</h5>
                                </div>
                                <div class="card shadow-sm p-3 flex-fill">
                                    <h6 class="text-muted">Attendance Month</h6>
                                    <h5 class="fw-bold">{{ \Carbon\Carbon::parse($attendance->first()->monthly_start_date)->format('M Y') ?? 'N/A' }}</h5>
                                </div>
                                <div class="card shadow-sm p-3 flex-fill">
                                    <h6 class="text-muted">Total Employees</h6>
                                    <h5 class="fw-bold">{{ $attendance->count() }}</h5>
                                </div>
                            </div>
                            <div class="form-group">
                                <button type="button" class="btn btn-danger shadow-sm mt-2" onclick="window.location='{{ url('/attendance-month') }}'">
                                    <i class="ri-arrow-left-line"></i> Back
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Employee ID</th>
                                            <th>Employee Name</th>  
                                            <th>Total Working Days</th> 
                                            <th>Total Present Days</th>
                                            <th>Total Absent Days</th> 
                                            <th>Action</th>                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @foreach($attendance as $regAttendance)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $regAttendance->employee_id }}</td>
                                                <td>{{ $regAttendance->fullname }}</td>
                                                <td>{{ $regAttendance->NO_OF_PAYABLE_DAYS }}</td>
                                                <td>{{ $regAttendance->PRESENT_COUNT }}</td>
                                                <td>{{ $regAttendance->ABSENT_COUNT }}</td>
                                                <td>
                                                <div class="d-flex justify-content-around"> 
                                                <a class="btn btn-warning btn-sm" href="{{ route('atten-reg-edit', ['id' => $regAttendance->attendance_reg_id]) }}">
                                                    <i class="ri-edit-line"></i> Edit
                                                </a>
                                                <a class="btn btn-primary btn-sm" href="{{ route('atten-reg-view-all', $regAttendance->attendance_reg_id) }}">
                                                    <i class="ri-pencil-line"></i> View all
                                                </a>
                                                <div>    

                                                </td>
                                            </tr>
                                        @endforeach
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
<script>
window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});

$(document).ready(function () {
    $('#uploadFileButton').on('click', function () {
        $('#uploadModal').modal('show');
    });
});


</script>

<!-- Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
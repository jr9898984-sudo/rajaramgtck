@foreach($modelPopFiles as $file)
    @include($file)
@endforeach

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
                                <h4 class="card-title">Attendance Register List</h4>
                            </div>
                        </div>

                        
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <!-- Action Buttons -->
                                <div class="col-sm-12">
                                <div class="mt-4 mb-2 text-end">
                                    <!-- Button to Trigger Upload File Modal with spacing on the right -->
                                    <button class="btn bg-primary me-2" id="uploadFileButton" data-toggle="modal" data-target="#uploadModal">
                                        Upload File
                                    </button>

                                </div>

                                <form action="{{ route('file-display_view') }}" method="GET">
                                @include('states.state_wise_format')

                                </form>


                                </div>
                            </div><br>
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>                                          
                                            <th>Employee ID</th>
                                            <th>Payable Days</th> 
                                            <th>Periodic Cycle</th> 
                                            <th>Action</th>                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @foreach($attendance as $regAttendance)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $regAttendance->state_name }}</td>
                                                <td>{{ $regAttendance->branch_prefix }}</td>
                                                <td>{{ $regAttendance->branch_name }}</td>
                                                <td>{{ $regAttendance->employee_id }}</td>
                                                <td>{{ $regAttendance->NO_OF_PAYABLE_DAYS }}</td>
                                                <td>{{ \Carbon\Carbon::parse($regAttendance->monthly_start_date)->format('d M Y') }} TO 
                                                    {{ \Carbon\Carbon::parse($regAttendance->monthly_end_date)->format('d M Y') }}
                                                </td>
                                                <td>
                                                <div class="d-flex justify-content-around"> 
                                                <a class="btn btn-primary btn-sm" href="{{ route('atten-reg-view-all', $regAttendance->attendance_reg_id) }}">
                                                    <i class="ri-pencil-line"></i> View all
                                                </a>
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
@include('states.select_state_wise_company_details')

<!-- Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
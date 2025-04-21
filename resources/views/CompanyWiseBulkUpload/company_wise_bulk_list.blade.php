
<!-- Wrapper Start -->
<div class="wrapper">
    <!-- Loader -->
    <div id="loader" style="display: none;">
        <div class="loader-content">
            <div class="spinner"></div>
            <div class="loader-text">Processing your request, please wait...</div>
        </div>
    </div>

    <div class="content-page">
    <div class="container-fluid px-4">
    <!-- Welcome Section -->  
    <h1 class="mt-4">Company Wise Bulk List</h1>
    <ol class=" mb-4" style="padding-left: 0;">
        <li class="breadcrumb-item active">Dashboard/Company Wise Bulk List</li>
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
                                <h4 class="card-title">Company Wise Bulk List</h4>
                            </div>
                        </div>

                        
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <!-- Action Buttons -->
                                <div class="col-sm-12">
                                <div class="mt-4 mb-2 text-end">
                                  
                                </div>

                                <form action="{{ url('company-wise-bulk') }}" method="GET">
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
                                            <th>Group Name</th>
                                            <th>Entity Name</th>
                                            <th>Branch Name</th>
                                            <th>Branch Code</th>
                                            <th>Month & Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($attendance as $regAttendance)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $regAttendance->state_name ?? 'N/A' }}</td>
                                                <td>{{ $regAttendance->company_name }}</td>
                                                <td>{{ $regAttendance->entity_name }}</td>
                                                <td>{{ $regAttendance->branch_name }}</td>
                                                <td>{{ $regAttendance->branch_prefix }}</td>
                                                <td>{{ \Carbon\Carbon::parse($regAttendance->monthly_start_date)->format('M Y') }}</td>
                                                <td>
                                                <button type="button" 
                                                    class="btn btn-primary btn-sm sendDataBtn"
                                                    data-company="{{ $regAttendance->company_id ?? '' }}" 
                                                    data-entity="{{ $regAttendance->company_entity_id ?? '' }}" 
                                                    data-branch="{{ $regAttendance->branch_entity_id ?? '' }}" 
                                                    data-state-id="{{ $regAttendance->id ?? '' }}" 
                                                    data-month="{{ \Carbon\Carbon::parse($regAttendance->monthly_start_date)->format('m') }}" 
                                                    data-year="{{ \Carbon\Carbon::parse($regAttendance->monthly_start_date)->format('Y') }}"
                                                    data-email="{{$userEmail}}"
                                                    > 
                                                    Download
                                                </button>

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

<!-- Include SweetAlert2 CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="assets/css/loader.css" rel="stylesheet">

<script>
   $(document).ready(function() {
    $('.sendDataBtn').click(function() {
        const button = $(this);
        const dataToSend = {
            company_id: button.data('company'),
            entity_id: button.data('entity'),
            branch_id: button.data('branch'),
            state_id: button.data('state-id'),
            month: button.data('month'),
            year: button.data('year'),
            email: button.data('email'),

            _token: '{{ csrf_token() }}'
        };
        // console.log('Input Data:', dataToSend); // <-- ✅ This will show all input request data

        // Show loader for the initial upload
        Swal.fire({
            title: 'Processing...',
            html: 'Please wait while we process your request.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // First AJAX call to upload documents
        $.ajax({
            url: '{{ route("store.attendance.json") }}',
            method: 'POST',
            data: dataToSend,
            success: function(response) {
                Swal.close(); // Close the loader

                // Show confirmation dialog after successful upload
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'We will send all documents to the specified email.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, send it!',
                    cancelButtonText: 'No, cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loader before sending the report
                        Swal.fire({
                            title: 'Sending...',
                            html: 'Please wait while we send the documents.',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Prepare data for sending report
                        const reportData = {
                            ...dataToSend,
                            s3_paths: response.s3_paths // Assuming 's3_paths' is returned from the first AJAX call
                        };
console.log(reportData);
                        // Second AJAX call to send the report
                        $.ajax({
                            url: '{{ route("send.bulk.report") }}',
                            method: 'POST',
                            data: reportData,
                            success: function(sendResponse) {
                                Swal.close(); // Close the loader
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Documents sent successfully!',
                                    confirmButtonText: 'OK'
                                });
                                console.log(sendResponse);
                            },
                            error: function(xhr) {
                                Swal.close(); // Close the loader
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to send documents.',
                                    confirmButtonText: 'OK'
                                });
                                console.error(xhr.responseText);
                            }
                        });
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Cancelled',
                            text: 'Your action has been cancelled.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            },
            error: function(xhr) {
                Swal.close(); // Close the loader
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong during the upload!',
                    confirmButtonText: 'OK'
                });
                console.error(xhr.responseText);
            }
        });
    });
});


</script>


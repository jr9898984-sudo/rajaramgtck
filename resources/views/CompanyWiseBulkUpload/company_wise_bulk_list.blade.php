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
            @if (session('success')) 
                <div class="alert alert-success">{{ session('success') }} 
                    @if(session('danger')) 
                        <b class="alert alert-danger">{{ session('danger') }}</b> 
                    @endif 
                    @if(session()->has('exportData')) 
                        <a href="{{ route('download.mismatchedEmployees') }}" class="btn btn-success">Download Excel</a> 
                    @endif 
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
                                        @foreach($attendance as $index => $regAttendance)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $regAttendance->state_name ?? 'N/A' }}</td>
                                            <td>{{ $regAttendance->company_name }}</td>
                                            <td>{{ $regAttendance->entity_name }}</td>
                                            <td>{{ $regAttendance->branch_name }}</td>
                                            <td>{{ $regAttendance->branch_prefix }}</td>
                                            <td>{{ \Carbon\Carbon::parse($regAttendance->monthly_start_date)->format('M Y') }}</td>
                                            <td>
                                               
                                                <form class="bulkForm" action="{{ route('store.s3-and-database-bulk-data') }}" method="POST">
                                                    @csrf
                                                    <!-- hidden inputs -->
                                                    <input type="hidden" name="company_id" value="{{ $regAttendance->company_id ?? '' }}">
                                                    <input type="hidden" name="company_entity_id" value="{{ $regAttendance->company_entity_id ?? '' }}">
                                                    <input type="hidden" name="branch_entity_id" value="{{ $regAttendance->branch_entity_id ?? '' }}">
                                                    <input type="hidden" name="state_id" value="{{ $regAttendance->id ?? '' }}">
                                                    <input type="hidden" name="month" value="{{ \Carbon\Carbon::parse($regAttendance->monthly_start_date)->format('m') }}">
                                                    <input type="hidden" name="year" value="{{ \Carbon\Carbon::parse($regAttendance->monthly_start_date)->format('Y') }}">
                                                    <input type="hidden" name="email" value="{{ $userEmail }}">
                                                    <button type="submit" class="btn btn-primary btn-sm sendDataBtn">Download</button>
                                                </form>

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
$(document).ready(function () {
    $('.bulkForm').on('submit', function (e) {
        e.preventDefault(); // Stop default form submission

        const form = $(this);
        const formData = new FormData(this);

        $('#loader').fadeIn(); // Show loader during upload

        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#loader').fadeOut();
                // Full success: offer to send email
                offerEmailSend(form);
            },
            error: function (xhr) {
                $('#loader').fadeOut(); // Hide loader

                let showCustomError = false;
                console.error(xhr);
               
                if (xhr.status === 400  && xhr.responseJSON) {
                    const response = xhr.responseJSON;

                    if (response.message && response.errors) {
                        errorTitle = response.message;
                        errorMessage = response.errors;
                        showCustomError = true;
                    }
                }

                if (showCustomError) {
                    Swal.fire({
                        icon: 'warning',
                        title: errorTitle,
                        html: `<div style="text-align:left;">${errorMessage}</div><br><b>Do you still want to send this report to email?</b>`,
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Send Email',
                        cancelButtonText: 'No'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#loader').fadeIn(); // Show loader for email
                            sendReportToEmail(form);
                        } else {
                            location.reload(); // Refresh page if user says "No"
                        }
                    });
                } else {
                    const response = xhr.responseJSON;

                    errorMessage = response.message;

                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed',
                        html: `<div style="text-align:center;">${errorMessage}</div><br><b><span style="color:red;">Please Contact Admin</span></b>`,
                        confirmButtonText: 'OK'
                    });
                }

                console.error(xhr.responseText);
            }

        });

        function offerEmailSend(form) {
            Swal.fire({
                title: 'Send to Email?',
                text: 'Do you want to send this document to the registered email?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Send',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#loader').fadeIn();
                    sendReportToEmail(form);
                } else {
                    location.reload(); // Refresh page if user says "No"
                }
            });
        }

        function sendReportToEmail(form) {
            const reportData = {
                company_id: form.find('[name="company_id"]').val(),
                entity_id: form.find('[name="company_entity_id"]').val(),
                branch_id: form.find('[name="branch_entity_id"]').val(),
                state_id: form.find('[name="state_id"]').val(),
                month: form.find('[name="month"]').val(),
                year: form.find('[name="year"]').val(),
                email: form.find('[name="email"]').val(),
                _token: '{{ csrf_token() }}'
            };

            $.ajax({
                url: '{{ route("send.bulk.report") }}',
                method: 'POST',
                data: reportData,
                success: function () {
                    $('#loader').fadeOut();
                    Swal.fire({
                        icon: 'success',
                        title: 'Email Sent',
                        text: 'Document sent successfully!',
                        confirmButtonText: 'OK'
                    });
                },
                error: function (xhr) {
                    $('#loader').fadeOut();

                    let errorMessage = 'Failed to send email.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = xhr.responseJSON.errors;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Email Error',
                        text: errorMessage,
                        confirmButtonText: 'OK'
                    });

                    console.error(xhr.responseText);
                }
            });
        }
    });
});
</script>

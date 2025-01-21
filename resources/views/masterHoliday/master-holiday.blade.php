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
            <h1 class="mt-4">Holiday Master</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Holiday Master</li>
            </ol>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Master Holiday List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                            <div class="mt-4 mb-2 text-end">
                            <button class="btn bg-primary me-2" id="uploadFileButton">
                                        Upload File
                                    </button>
                                            &nbsp    &nbsp    &nbsp    &nbsp
                                    <!-- Button for Add New with spacing on the left -->
                                    <button class="btn bg-success" id="AddNewButton">
                                        Add New
                                    </button>                                </div>
                                <!-- Action Buttons -->
                                <div class="col-sm-12">
                               

                                </div>
                            </div><br>

                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>State</th>
                                            <th>Holiday</th>
                                            <th>Date</th>
                                            <th>Day</th>
                                            <th>Type</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                            @foreach ($insertedData as $index => $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->state_name }}</td>
                                                    <td>{{ $item->holiday_name }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->date)->format('l') }}</td>

                                                    <td>{{ $item->holiday_type }}</td>
                                                    <td>
                                                    <button 
                                                            type="button" 
                                                            class="btn btn-primary btn-sm EditButton" 
                                                            data-holiday-id="{{ $item->holiday_id }}"
                                                            data-holiday-state-id="{{ $item->state_id }}"
                                                            data-holiday-name="{{ $item->holiday_name }}"
                                                            data-holiday-type="{{ $item->holiday_type }}"
                                                            data-holiday-date="{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}">
                                                            <i class="ri-pencil-line"></i> Edit
                                                        </button>


                                                <button type="button" class="btn btn-danger btn-sm" 
                                                    onclick="deleteMasterHolidays({{ $item->holiday_id }}, '{{ addslashes($item->holiday_name) }}')">
                                                    <i class="ri-delete-bin-line"></i> Delete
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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>


<!-- DataTable Initialization -->
<script>
$(document).ready(function () {
    $('#uploadFileButton').on('click', function () {
        $('#uploadModal').modal('show');
    });
    
});
$(document).ready(function () {
    $('#AddNewButton').on('click', function () {
        $('#addNewModal').modal('show');
    });
    
});

function deleteMasterHolidays(holiday_id, holiday_name) {
    console.log('Triggered delete for:', holiday_id, holiday_name); // Debugging

    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 is not loaded.');
        return;
    }

    Swal.fire({
        title: 'Are you sure?',
        html: `Do you really want to deactivate the holiday <br>"<span style="color: red;">${holiday_name}</span>"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, deactivate it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            console.log('Confirmed deactivation for:', holiday_id); // Debugging

            // Send an AJAX DELETE request to deactivate the holiday
            $.ajax({
                url: `/delete-master-holiday/${holiday_id}`,  // Ensure this matches your delete route
                method: 'GET', // Use DELETE for deactivating
                success: function(response) {
                    Swal.fire({
                        title: 'Success',
                        text: 'The holiday has been marked as inactive.',
                        icon: 'success'
                    }).then(() => {
                        // Redirect to the holiday list page after success
                        window.location.href = '/master-holidays'; // Change this to the relevant route
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Error',
                        text: 'An error occurred while marking the holiday as inactive.',
                        icon: 'error'
                    });
                }
            });
        }
    });
}


</script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>


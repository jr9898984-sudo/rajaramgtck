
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
                                    <button class="btn bg-success" id="AddNewButton">
                                        Add New
                                    </button>

                                </div>

                                </div>
                            </div><br>

                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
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
                                        @if (isset($insertedData) && count($insertedData) > 0)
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
                                        @else
                                            <tr>
                                                <td colspan="7" class="text-center bg-dark">No Data Available</td>
                                            </tr>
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
// SweetAlert2 Delete Confirmation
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



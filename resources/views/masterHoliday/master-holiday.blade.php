@foreach($modelPopFiles as $file)
    @include($file)
@endforeach

<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">Holiday Master</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Holiday Master</li>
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
                                        <th>Holiday Type</th>
                                        <th>State</th>
                                        <th>Count</th>
                                    </tr>
                                </thead>





                                        <tbody>
                                            @php $sno = 1; @endphp

                                            {{-- National Holidays - Displayed only once with "All" --}}
                                            @if(isset($insertedData['National']))
                                            
                                                <tr>
                                                    <td>{{ $sno++ }}</td>
                                                    <td>National</td>
                                                    <td>All</td>
                                                    <td>
                                                        <button type="button" class="btn btn-dark btn-sm viewHolidayBtn" 
                                                            data-state_id="0"  
                                                            data-holiday-type="National">
                                                            <i class="ri-eye-line"></i> {{ $insertedData['National']['All']['count'] }}
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endif

                                            {{-- Regional & Optional Holidays --}}
                                            @foreach($insertedData as $holiday_type => $states)
                                                @if($holiday_type !== 'National') 
                                                    @foreach($states as $stateId => $details)
                                                        @php 
                                                            $count = $details['count'] ?? 0; // Extract count correctly
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $sno++ }}</td>
                                                            <td>{{ $holiday_type }}</td>
                                                            <td>{{ $details['state_name'] ?? 'All' }}</td>
                                                            <td>
                                                                <button type="button" class="btn btn-dark btn-sm viewHolidayBtn" 
                                                                    data-state_id="{{ $details['state_id'] ?? 0 }}"  
                                                                    data-holiday-type="{{ $holiday_type }}">
                                                                    <i class="ri-eye-line"></i> {{ $details['count'] }}
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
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

<script>
$(document).on('click', '.viewHolidayBtn', function () {
    var state_id = $(this).data('state_id');
    var holiday_type = $(this).data('holiday-type');

    $('#viewHolidayModal .modal-title').text('Holidays Master - ' + holiday_type);
    $('#viewHolidayModal').modal('show');

    fetchHolidays(state_id, holiday_type);
});

function fetchHolidays(state_id, holiday_type) {
    console.log("Fetching holidays for:", holiday_type);

    $.ajax({
        url: '/get-holiday-details/' + state_id + '/' + holiday_type,  
        type: 'GET',
        dataType: 'json',
        beforeSend: function () {
            $('#holidayTableBody').html('<tr><td colspan="4" class="text-center">Loading holidays...</td></tr>');
        },
        success: function (response) {
            if (response.directors && response.directors.length > 0) {
                populateHolidaysTable(response.directors);
            } else {
                $('#holidayTableBody').html('<tr><td colspan="4" class="text-center">No holidays found.</td></tr>');
            }
        },
        error: function (xhr, status, error) {
            console.error("Error fetching holidays:", error);
            $('#holidayTableBody').html('<tr><td colspan="4" class="text-center">Failed to load holidays. Please try again later.</td></tr>');
        }
    });
}

function populateHolidaysTable(holidays) {
    var tableBody = $('#holidayTableBody');
    tableBody.empty();

    holidays.forEach(function (holiday, index) {
        var row = `<tr>
            <td>${index + 1}</td>  
            <td>${holiday.holiday_type}</td>  
            <td>${holiday.state_name || 'All'}</td>  
            <td>${holiday.holiday_name}</td>  
            <td>${holiday.holiday_date}</td>  
            <td> 
                <button type="button" class="btn btn-dark btn-sm EditHolidayBtn"  
                    data-holiday_id="${holiday.holiday_id}"> Edit
                </button>
            </td>
        </tr>`;
        tableBody.append(row);
    });
}

$(document).on('click', '.EditHolidayBtn', function () {
    var row = $(this).closest('tr');
    var holidayId = $(this).data('holiday_id');

    row.data('originalHolidayType', row.find('td:eq(1)').text().trim());
    row.data('originalStateName', row.find('td:eq(2)').text().trim());
    row.data('originalHolidayDate', row.find('td:eq(4)').text().trim());
    row.data('originalHolidayName', row.find('td:eq(3)').text().trim());

    var holidayType = row.find('td:eq(1)').text().trim();
    var stateName = row.find('td:eq(2)').text().trim();
    var holidayDate = row.find('td:eq(4)').text().trim();
    var holidayName = row.find('td:eq(3)').text().trim();

    var dateObj = new Date(holidayDate);
    var formattedDate = dateObj.getFullYear() + '-' + 
                        String(dateObj.getMonth() + 1).padStart(2, '0') + '-' + 
                        String(dateObj.getDate()).padStart(2, '0');

    row.find('td:eq(1)').html(`<input type="text" class="form-control holidayTypeInput" value="${holidayType}">`);
    row.find('td:eq(2)').html(`<input type="text" class="form-control stateNameInput" value="${stateName}" disabled>`);
    row.find('td:eq(3)').html(`<input type="text" class="form-control holidayNameInput" value="${holidayName}">`);
    row.find('td:eq(4)').html(`<input type="date" class="form-control holidayDateInput" value="${formattedDate}">`);

    row.find('td:eq(5)').html(`
        <button type="button" class="btn btn-success btn-sm UpdateHolidayBtn" data-holiday_id="${holidayId}">Update</button>
        <button type="button" class="btn btn-secondary btn-sm CancelEditBtn">Cancel</button>
    `);
});

$(document).on('click', '.CancelEditBtn', function () {
    var row = $(this).closest('tr');

    row.find('td:eq(1)').text(row.data('originalHolidayType'));
    row.find('td:eq(2)').text(row.data('originalStateName'));
    row.find('td:eq(4)').text(row.data('originalHolidayDate'));
    row.find('td:eq(3)').text(row.data('originalHolidayName'));

    row.find('td:eq(5)').html(`
        <button type="button" class="btn btn-dark btn-sm EditHolidayBtn" data-holiday_id="${$(this).data('holiday_id')}">Edit</button>
    `);
});

$(document).on('click', '.UpdateHolidayBtn', function () {
    var row = $(this).closest('tr');
    var holidayId = $(this).data('holiday_id');

    var updatedHolidayType = row.find('.holidayTypeInput').val();
    var updatedHolidayDate = row.find('.holidayDateInput').val();
    var updatedStateName = row.find('.stateNameInput').val();
    var updatedHolidayName = row.find('.holidayNameInput').val();

    $.ajax({
        url: '/update-holiday/' + holidayId,
        type: 'GET',
        data: {
            holiday_type: updatedHolidayType,
            holiday_date: updatedHolidayDate,
            state_name: updatedStateName,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            row.find('td:eq(1)').text(updatedHolidayType);
            row.find('td:eq(2)').text(updatedStateName);
            row.find('td:eq(4)').text(formatDate(updatedHolidayDate));
            row.find('td:eq(3)').text(updatedHolidayName);

            row.find('td:eq(5)').html(`
                <button type="button" class="btn btn-dark btn-sm EditHolidayBtn" data-holiday_id="${holidayId}">Edit</button>
            `);
        },
        error: function (xhr) {
            console.error("Error updating holiday:", xhr.responseText);
            alert("Error: " + xhr.responseText);
        }
    });
});

function formatDate(date) {
    let d = new Date(date);
    let day = d.getDate().toString().padStart(2, '0');
    let months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    return `${day} ${months[d.getMonth()]} ${d.getFullYear()}`;
}
</script>


<!-- DataTables JS and CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

<script>


    // Ensure modal is properly removed on close
    $('#uploadModal').on('hidden.bs.modal', function () {
        $('.modal-backdrop').remove(); // Remove any leftover backdrop
        $('body').removeClass('modal-open'); // Remove body class that prevents scrolling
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
$(document).on('click', '#AddNewButton, .EditButton', function () {
        // Create a new modal instance
        var myModal = new bootstrap.Modal(document.getElementById('addNewModal'));

        if ($(this).attr('id') === 'AddNewButton') {
            // Title for Add New
            $('#addNewModalLabel').text('Add New Master Holiday');

            // Clear all input fields
            $('#state_id').val('').change();
            $('#holiday_name').val('');
            $('#holiday_type').val('');
            $('#date').val('');
            $('#holiday_id').val('');  // Clear the hidden holiday ID field

            // Change the button text to "Add"
            $('#saveButton').text('Add');
        } else if ($(this).hasClass('EditButton')) {
            // Title for Edit
            $('#addNewModalLabel').text('Edit Master Holiday');

            // Populate input fields with data from the clicked button
            let holidayId = $(this).data('holiday-id'); // Get the holiday ID
            let stateId = $(this).data('holiday-state-id');
            let holidayName = $(this).data('holiday-name');
            let holiday_type = $(this).data('holiday-type');
            let holidayDate = $(this).data('holiday-date');

            $('#holiday_id').val(holidayId); // Set the holiday ID
            $('#state_id').val(stateId).change(); // Set the state
            $('#holiday_name').val(holidayName); // Set holiday name
            $('#holiday_type').val(holiday_type); // Set holiday type
            $('#date').val(holidayDate); // Set holiday date (in YYYY-MM-DD format)

            // Change the button text to "Update"
            $('#saveButton').text('Update');
        }

        // Show the modal
        myModal.show();
    });


</script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>


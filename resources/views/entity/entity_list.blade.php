@include('entity.pop_up_model')  <!-- Include the modal -->
<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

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
                                <h4 class="card-title">Entity List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <!-- Search Form -->
                                <div class="col-sm-6">
                                    <form action="{{ '/company-entity' }}" method="get" class="mr-3 position-relative">
                                        <div class="form-group mb-4">
                                            <label for="company_id">Select Group :</label>
                                            <select id="company_id" name="company_id" class="form-control">
                                                <option value="">Select Group name</option>
                                                @foreach ($companies as $company)
                                                    <option value="{{ $company->company_id }}" 
                                                            @if(request()->get('company_id') == $company->company_id) selected @endif>
                                                        {{ $company->company_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group mb-0">
                                            <button class="btn btn-primary" type="submit">Search</button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Action Buttons -->
                                <div class="col-sm-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ '/company-entity/create?' }}@if(request()->get('company_id'))company_id={{ request()->get('company_id') }} @endif">
                                            Add Entity
                                        </a>
                                        <a class="bg-primary" href="{{ 'upload-entity' }}">
                                            Upload File
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>ClientID</th>
                                            <th>Entity Name</th>
                                            <th>Branch Count</th>
                                            <th>Director Names</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($entity as $index => $entities)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ strtoupper($entities['prefix']).'#'.$entities['company_entity_id'] }}</td>
                                                <td>{{ $entities['entity_name'] }}</td>
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="{{ 'branch?company_entity_id=' . $entities->company_entity_id }}">
                                                        <i class="ri-eye-line"></i> {{ $entities->branches_count }}
                                                    </a>
                                                </td> 
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="{{ url('/directors/' . $entities['company_entity_id']) }}">
                                                        <i class="ri-eye-line"></i> Add Directors
                                                    </a>
                                                    <button type="button" class="btn btn-info btn-sm" id="viewDirectorsButton" 
                                                            data-company_entity_id="{{ $entities['company_entity_id'] }}" 
                                                            data-entity_name="{{ $entities['entity_name'] }}">
                                                        <i class="ri-eye-line"></i> View Details
                                                    </button>

                                                    <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block" 
                                                        data-toggle="modal" 
                                                        data-target="#editDirectorModal" 
                                                        id="viewDirectorsBtn" 
                                                        data-company_entity_id="{{ $entities['company_entity_id'] }}" 
                                                        data-entity_name="{{ $entities['entity_name'] }}">
                                                            View Directors
                                                        </a>
                                                    </div>
                                                </td>


                                                <td>
                                                    <a class="btn btn-secondary btn-sm" href="{{ route('view_entity', $entities['company_entity_id']) }}">
                                                        <i class="ri-eye-line"></i> View Entity
                                                    </a>
                                                    <a class="btn btn-primary btn-sm" href="{{ 'company-entity/' . $entities['company_entity_id'] }}">
                                                        <i class="ri-pencil-line"></i> Edit Entity
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteCompanyEntity({{ $entities['company_entity_id'] }}, '{{ $entities['entity_name'] }}', {{ $entities->branches_count }})">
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
</script>

<!-- Function for Deleting Company Entity -->
<script>
function deleteCompanyEntity(company_entity_id, entity_name, branches_count) {
    if (branches_count !== 0) {
        Swal.fire({
            title: 'Deletion not allowed',
            html: `The company entity "<span style="color: red;">${entity_name}</span>" contains <span style="color: red;">${branches_count}</span> branches, so it can't be deleted.`,
            icon: 'warning',
            showCancelButton: true,
            cancelButtonColor: '#3085d6',
            cancelButtonText: 'Okay'
        });
    } else {
        Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to delete the company entity "<span style="color: red;">${entity_name}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `{{ url('/delete-companyEntity') }}/${company_entity_id}`;
            }
        });
    }
}


$(document).on('click', '#viewDirectorsBtn', function() {
    // Get the company_entity_id and entity_name from the data attributes
    var company_entity_id = $(this).data('company_entity_id');
    var entity_name = $(this).data('entity_name'); // Get the entity name

    console.log("Company Entity ID:", company_entity_id);
    console.log("Entity Name:", entity_name);

    // Set the modal title dynamically based on the entity_name
    $('#editDirectorModal .modal-title').text('Edit Directors for ' + entity_name);

    // Show the modal
    $('#editDirectorModal').modal('show');

    // Make AJAX request to get the directors list
    $.ajax({
        url: '/get-directors/' + company_entity_id, // Replace with your actual route
        type: 'GET',
        data: { company_entity_id: company_entity_id },
        dataType: 'json',
        beforeSend: function() {
            // Optional: Show loading spinner
            $('#editDirectorsForm').html('<p>Loading directors...</p>');
        },
        success: function(response) {
            console.log("AJAX Response:", response);

            // Check if response.success is true and directors data is available
            if (response.success && response.directors && response.directors.length > 0) {
                var formHtml = '<table class="table table-bordered"><thead><tr><th>S.No</th><th>Director Name</th><th>Action</th></tr></thead><tbody>';

                // Loop through the directors in the response and generate rows
                $.each(response.directors, function(index, director) {
                    formHtml += '<tr>';
                    formHtml += '<td>' + (index + 1) + '</td>';
                    formHtml += '<td>' + director.name + '</td>';
                    formHtml += '<td><button class="btn btn-primary btn-sm">Edit</button></td>';
                    formHtml += '</tr>';
                });

                formHtml += '</tbody></table>';

                // Populate the form with the generated HTML
                $('#editDirectorsForm').html(formHtml);
            } else {
                // If no directors are available or empty list
                $('#editDirectorsForm').html('<p>No directors data available to edit.</p>');
            }
        },
        error: function(xhr, status, error) {
            console.error("Error fetching directors:", error);
            // Show a generic error message if the AJAX request fails
            $('#editDirectorsForm').html('<p>Failed to load directors. Please try again later.</p>');
        }
    });
});


</script>

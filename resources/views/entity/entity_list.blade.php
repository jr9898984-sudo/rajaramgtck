@include('entity.pop_up_model')  <!-- Include the modal -->
<!-- Wrapper Start -->
<div class="wrapper">
   
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Entity </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ Entity</li>
            </ol>

            <div class="content-page">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                
            @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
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
                                    <div class="mt-4 mb-2 text-end">

                                        <a class="btn btn-primary bg-dark" href="{{ 'upload-entity' }}">
                                            Upload File
                                        </a>
                                        
                                        <a class="btn btn-primary btn-block" href="{{ '/company-entity/create?' }}@if(request()->get('company_id'))company_id={{ request()->get('company_id') }} @endif">
                                            Add Entity
                                        </a>
                                    </div>
                                </div>

                            <div class="row justify-content-between">
                                <!-- Search Form -->
                                <form action="{{ '/company-entity' }}" method="get" class="d-flex align-items-center">
                                    <div class="form-floating col-md-4 mb-3 me-3">
                                        <select id="company_id" name="company_id" class="form-control">
                                            <option value="">Select Group name</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->company_id }}" 
                                                        @if(request()->get('company_id') == $company->company_id) selected @endif>
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="company_id">Group Name</label>
                                    </div>
                                    <button class="btn btn-primary" type="submit">Search</button>
                                </form>



                            </div>

                           

                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="entityTable" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">   
                                       <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>ClientID</th>
                                            <th>Entity Name</th>
                                            <th>Branch Count</th>
                                            <th style="text-align: center;">Director Names</th>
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
                                                <td style="text-align: center;">

                                                @if(isset($directors) && $directors->contains('company_entity_id', $entities['company_entity_id']))
                                                    <button type="button" class="btn btn-dark btn-sm" id="viewDirectorsBtn" 
                                                        data-company_entity_id="{{ $entities['company_entity_id'] }}" 
                                                        data-entity_name="{{ $entities['entity_name'] }}">
                                                        <i class="ri-eye-line"></i> View Directors
                                                    </button>
                                                @else
                                                    <a class="btn btn-primary btn-sm" href="{{ url('/directors/' . $entities['company_entity_id']) }}">
                                                        <i class="ri-eye-line"></i> Add Directors
                                                    </a>
                                                @endif

                                                   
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
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>



<!-- Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>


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

<script>
function deleteCompanyEntity(company_entity_id, entity_name, branches_count) {
    if (branches_count !== 0) {
        // Alert with only a Cancel button when there are entities
        Swal.fire({
            title: 'Deletion not allowed',
            html: `The group "<span style="color: red;">${entity_name}</span>" contains <span style="color: red;">${branches_count}</span> branches so it can't be deleted.`,
            icon: 'warning',
            showCancelButton: true,
            showConfirmButton: false, // Disable the confirm button
            cancelButtonColor: '#3085d6',
            cancelButtonText: 'Okay'
        });
    } else {
        // Proceed with the normal deletion flow if no entities are present
        Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to delete the entity "<span style="color: red;">${entity_name}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                performDeletion(company_entity_id);
            }
        });
    }
}

function performDeletion(company_entity_id) {
    // AJAX request to delete the company entity
    $.ajax({
        url: '/delete-companyEntity/' + company_entity_id, // Ensure this matches the correct route
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            Swal.fire({
                title: 'Success',
                text: 'The entity has been deleted.',
                icon: 'success'
            }).then(() => {
                // Redirect after success
                window.location.reload();
            });
        },
        error: function () {
            Swal.fire({
                title: 'Error',
                text: 'An error occurred while deleting the entity.',
                icon: 'error'
            });
        }
    });
}

$(document).on('click', '#viewDirectorsBtn', function() {
    // Get the company_entity_id and entity_name from the data attributes
    var company_entity_id = $(this).data('company_entity_id');
    var entity_name = $(this).data('entity_name');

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



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('entityTable');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

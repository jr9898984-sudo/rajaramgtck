<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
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
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form action="{{ '/company-entity' }}" method="get" class="mr-3 position-relative">
                                            <div class="form-group mb-4">
                                                <label for="company_id">Select Group :</label>
                                                <select id="company_id" name="company_id" class="form-control">
                                                    <option value="">Select Group name</option>
                                                    @foreach ($companies as $company)
                                                        <option value="{{ $company->company_id }}" @if(isset($_GET['company_id']) && $_GET['company_id'] == $company->company_id) selected @endif>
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
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ '/company-entity/create?' }}@if(isset($_GET['company_id']))company_id={{ $_GET['company_id'] }} @endif ">
                                            Add Entity
                                        </a>
                                        <a class="bg-primary" href="{{ 'upload-entity' }}">
                                            Upload File
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">ClientID</th>
                                            <th scope="col">Entity Name</th>
                                            <th scope="col">Branch Count</th>
                                            <th scope="col">Director Names</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($entity as $entities)
                                            <tr>

                                                <td>{{ $i++ }}</td>
                                                <td>{{ strtoupper($entities['prefix']).'#'.$entities['company_entity_id'] }}</td>
                                                <td>{{ $entities['entity_name'] }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-around">
                                                        <a class="btn btn-primary btn-sm" href="{{ 'branch?company_entity_id=' . $entities->company_entity_id }}">
                                                            <i class="ri-eye-line"></i>{{ $entities->branches_count }}
                                                        </a>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-around">
                                                        <a class="btn btn-primary btn-sm" href="{{ 'directors/' }}{{ $entities['company_entity_id'] }}">
                                                            <i class="ri-eye-line"></i>Add Directors
                                                        </a>
                                                    </div>
                                                </td>

                                                <td>
                                                <div class="d-flex justify-content-around">
                                                <a class="btn btn-secondary btn-sm" href="{{ isset($entities['company_entity_id']) ? route('view_entity', $entities['company_entity_id']) : route('view_entity') }}">
                                                <i class="ri-eye-line"></i>View entity</a>
</a>


                                                     <a class="btn btn-primary btn-sm" href="{{ 'company-entity/' }}{{ $entities['company_entity_id'] }}">
                                                            <i class="ri-pencil-line"></i>Edit entity
                                                        </a>

                                                        <button type="button" class="btn btn-danger btn-sm" 
                                                            onclick="deleteCompanyEntity({{ $entities['company_entity_id'] }}, '{{ $entities['entity_name'] }}', {{ $entities->branches_count }})" 
                                                            aria-label="Delete Company Entity">Delete</button>

                                                        </div>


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

    <!-- Include DataTables CSS and JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <!-- Initialize DataTables -->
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
        function deleteCompanyEntity(company_entity_id, entity_name, branches_count) {
    // Case where the company entity has branches
    if (branches_count !== 0) {
        // Alert with only a Cancel button when there are branches
        Swal.fire({
            title: 'Deletion not allowed',
            html: `The company entity "<span style="color: red;">${entity_name}</span>" contains <span style="color: red;">${branches_count}</span> branches, so it can't be deleted.`,
            icon: 'warning',
            showCancelButton: true,
            showConfirmButton: false, // Disable the confirm button
            cancelButtonColor: '#3085d6',
            cancelButtonText: 'Okay'
        });
    } else {
        // Case where there are no branches, proceed with deletion prompt
        Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to delete the company entity "<span style="color: red;">${entity_name}</span>"?.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX call to delete the company entity
                $.ajax({
                    url: '/delete-companyEntity/' + company_entity_id, // Assuming this matches your delete route
                    type: 'GET',
                    dataType: 'json', 
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include CSRF token if using Laravel
                    },
                    success: function () {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'The company entity has been successfully deleted.',
                            icon: 'success'
                        }).then(() => {
                            // Redirect to the list page
                            window.location.href = '/company-entity'; // Redirect to CompanyController's index
                        });
                    },
                    error: function () {
                        Swal.fire({
                            title: 'Error',
                            text: 'An error occurred while deleting the company entity.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    }
}


    </script>
</div>
<!-- Wrapper End -->

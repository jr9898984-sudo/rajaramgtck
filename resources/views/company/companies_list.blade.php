<!-- Wrapper Start -->
<div class="wrapper">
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
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h2 class="card-title "> Group of Companies</h2>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-end">
                                <div class="col-sm-6 col-md-6 text-right">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ '/companies/create' }}">
                                            Add New Company
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="table-responsive">
                                <table id="companyTable" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Group Name</th>
                                            <th scope="col">Registered Address</th>
                                            <th scope="col">Registered Date</th>
                                            <th scope="col">Group Short Name</th>
                                            <th scope="col">Entity Count</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($companies as $company)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $company['company_name'] }}</td>
                                                <td>{{ $company['company_address'] }}</td>
                                                <td>{{ date('d M, Y', strtotime($company['company_registered_date'])) }}</td>
                                                <td>{{ strtoupper($company['prefix']) }}</td>
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="{{ ('company-entity?company_id='.$company->company_id) }}">
                                                        <i class="ri-eye-line"></i> {{ $company->entities_count }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-around">
                                                        <a class="btn btn-primary btn-sm" href="{{ '/companies/'.$company['company_id'] }}" aria-label="Edit Company">
                                                            <i class="ri-pencil-line"></i> Edit Company
                                                        </a>
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="deleteCompany({{ $company['company_id'] }},'{{ $company['company_name'] }}',{{ $company->entities_count }})" aria-label="Delete Company">Delete</button>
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
</div>

<!-- Include jQuery and DataTables -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#companyTable').DataTable({
            // Optional: You can customize the DataTable options here
            "paging": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            "pageLength": 10,
        });
    });

    function deleteCompany(company_id, group_name, entity_count) {
    if (entity_count !== 0) {
        // Alert with only a Cancel button when there are entities
        Swal.fire({
            title: 'Deletion not allowed',
            html: `The group "<span style="color: red;">${group_name}</span>" contains <span style="color: red;">${entity_count}</span> entities so it can't be deleted.`,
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
            html: `Do you really want to delete the group "<span style="color: red;">${group_name}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                performDeletion(company_id);
            }
        });
    }
}

function performDeletion(company_id) {
    // AJAX request to delete the company
    $.ajax({
        url: '/delete-companies/' + company_id, // Adjust the URL according to your route
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            Swal.fire({
                title: 'Success',
                text: 'The company has been deleted.',
                icon: 'success'
            }).then(() => {
                // Redirect after success
                window.location.href = '/companies'; // Redirect to the index function of CompanyController
            });
        },
        error: function () {
            Swal.fire({
                title: 'Error',
                text: 'An error occurred while deleting the company.',
                icon: 'error'
            });
        }
    });
}


</script>

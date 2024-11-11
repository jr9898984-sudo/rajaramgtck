<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Group of Companies</h4>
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
                                            <th scope="col">Company Name</th>
                                            <th scope="col">Registered Address</th>
                                            <th scope="col">Registered Date</th>
                                            <th scope="col">Company Prefix</th>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    if (entity_count > 0) {
        Swal.fire({
            title: 'Are you sure?',
            text: `The group "${group_name}" contains entities. Do you really want to delete it?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/companies/${company_id}`, // Updated to match the defined route
                    method: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', 'The company has been deleted.', 'success');
                            window.location.href = '/companies'; // Redirect to company list
                        } else {
                            Swal.fire('Error!', 'There was a problem deleting the company.', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'An error occurred while deleting the company.', 'error');
                    }
                });
            } else {
                console.log('Delete action canceled');
            }
        });
    } else {
        Swal.fire('Notice', 'This group has no entities to delete.', 'info');
        return;
    }
}


</script>

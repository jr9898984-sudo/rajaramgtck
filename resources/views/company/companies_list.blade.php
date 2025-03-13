<!-- Wrapper Start -->
<div class="wrapper">
   
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Group of Companies</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Group of Companies</li>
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
                                <h2 class="card-title "> Group of Companies List</h2>

                            </div>
                        </div>
                    <div class = "card-body">
                        <div class="row justify-content-between">
                                
                                <div class="mt-4 mb-2 text-end">
                                    <div ><a class="btn btn-primary btn-block" href="{{ '/companies/create' }}"> Add New Group</a></div>
                                </div>
                            </div>


                            <div class="table-responsive">
                                <table id="companyTable" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Group Name</th>
                                            <th scope="col">Registered Address</th>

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
                                                <td>{{ isset($company['company_name']) ? $company['company_name'] : '-' }}</td>
                                                <td>
                                                    {{ isset($company['company_address']) ? $company['company_address'] : '-' }},
                                                    {{ isset($company['city']['city_name']) ? $company['city']['city_name'] : '-' }},
                                                    {{ isset($company['state']['state_name']) ? $company['state']['state_name'] : '-' }}
                                                    {{ isset($company['pincode']) ? $company['pincode'] : '' }}
                                                </td>
                                                <td>{{ isset($company['prefix']) ? strtoupper($company['prefix']) : '-' }}</td>
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="{{ url('company-entity?company_id=' . (isset($company['company_id']) ? $company['company_id'] : '')) }}">
                                                        <i class="ri-eye-line"></i> {{ isset($company['entities_count']) ? $company['entities_count'] : '0' }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-around">
                                                        <a class="btn btn-primary btn-sm" href="{{ url('/companies/' . (isset($company['company_id']) ? $company['company_id'] : '')) }}" aria-label="Edit Company">
                                                            <i class="ri-pencil-line"></i> Edit Group
                                                        </a>
                                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                            onclick="deleteCompany(
                                                                {{ isset($company['company_id']) ? $company['company_id'] : 'null' }},
                                                                '{{ isset($company['company_name']) ? $company['company_name'] : '' }}',
                                                                {{ isset($company['entities_count']) ? $company['entities_count'] : '0' }}
                                                            )" 
                                                            aria-label="Delete Company">
                                                            Delete
                                                        </button>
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
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

<!-- Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  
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

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('companyTable');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
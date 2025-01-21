<div class="wrapper">
    <div class="container-fluid px-4">
        <!-- Welcome Section -->  
        <h1 class="mt-4">Branch</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard / Branch</li>
        </ol>

        <div class="content-page">
            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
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
                                <h4 class="card-title">Branch List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row justify-content-between">
                            <div class="d-flex justify-content-end w-100 mb-4">
                                <!-- Upload File Button -->
                                <a class="btn btn-primary bg-dark" href="{{ url('upload-branch') }}">Upload File</a>&nbsp;

                                <!-- Add Branch Button -->
                                <a href="{{ url('/branch/create') }}{{ request()->has('company_entity_id') ? '?company_entity_id=' . request()->company_entity_id : '' }}" class="btn btn-primary">
                                    Add Branch
                                </a>
                            </div>


                            <form action="{{ url('/branch') }}" method="get" class="mr-3 position-relative">
                                <div class="row">
                                    <!-- Group Names Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Group Names"
                                            name="companySelect"
                                            :options="$companies"
                                            valueKey="company_id"
                                            displayKey="company_name"
                                            defaultOption="Select Group Name"
                                            colSize="4"
                                            :oldName="old('company_id', isset($companyData) ? $companyData->company_id : '')"  
                                        />
                                    </div>

                                    <!-- Entity Names Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Entity Names"
                                            name="entitySelect"
                                            :options="[]" 
                                            valueKey="company_entity_id"
                                            displayKey="entity_name"
                                            defaultOption="Select Entity Name"
                                            :disabled="true"
                                            :oldName="old('company_entity_id', isset($companyData) ? $companyData->company_entity_id : '')"  
                                        />
                                    </div>

                                    <div class="form-group mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    {!! request()->has('entitySelect') ? '<a href="branch" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                </div>
                                </div>
                            </form>

                            </div>

                        </div>

                        <!-- Branch List Table -->
                        <div class="card-body">
                            <div class="row justify-content-between">
    <!-- DataTable -->
                                <div class="table-responsive">
                                <table id="branchTable" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">    
                                           <thead>
                                            <tr>
                                                <th scope="col">S.No</th>
                                                <th scope="col">Branch Name</th>
                                                <th scope="col">Branch Address</th>
                                                <th scope="col">View</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1; ?>
                                            @forelse($brachentity as $branch)
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $branch['branch_name'] }}</td>
                                                    <td>{{ $branch['branch_address'] }}</td>

                                                    <td>
                                                        <div class="d-flex justify-content-around">
                                                            <a class="btn btn-secondary btn-sm" href="{{ route('view_branches', $branch['branch_entity_id'] ?? '') }}">
                                                                <i class="ri-eye-line"></i> View Branch
                                                            </a>
                                                            <a class="btn btn-primary btn-sm" href="{{ url('branch/' . $branch['branch_entity_id']) }}">
                                                                <i class="ri-pencil-line"></i> Edit Branch
                                                            </a>
                                                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteBranch({{ $branch['branch_entity_id'] }}, '{{ $branch['branch_name'] }}')">
                                                                Delete
                                                            </button>   
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr class="bg-info-light pl-3 pr-3 pt-2 pb-2 rounded">
                                                    <td colspan="4" class="text-center">No Branch records found.</td>
                                                </tr>
                                            @endforelse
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

    <script src="{{ asset('assets/js/company-hierarchy.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#user-list-table').DataTable({
                paging: true,
                ordering: true,
                info: true,
                lengthChange: true,
                pageLength: 10,
            });
        });

        function deleteBranch(branch_entity_id, branch_name) {
            Swal.fire({
                title: 'Are you sure?',
                html: `Do you really want to delete the Branch "<span style="color: red;">${branch_name}</span>"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/delete-branches/' + branch_entity_id,
                        type: 'GET',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function () {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'The branch has been successfully deleted.',
                                icon: 'success'
                            }).then(() => {
                                window.location.href = '/branch'; 
                            });
                        },
                        error: function () {
                            Swal.fire({
                                title: 'Error',
                                text: 'An error occurred while deleting the branch.',
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        }
    </script>
</div>


<!-- Wrapper End -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>



<!-- Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('branchTable');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

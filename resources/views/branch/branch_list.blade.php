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
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity"  class="ps-4" >Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="form-group mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    {!! request()->has('entity') ? '<a href="branch" class="btn btn-dark ms-2">List All</a>' : '' !!}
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
                                                <th scope="col">Group Name</th>
                                                <th scope="col">Entity Name</th>
                                                <th scope="col">Branch Name</th>
                                                <th scope="col">Branch Code</th>
                                                <th scope="col">Branch Address</th>
                                                <th scope="col">View</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1; ?>
                                            @forelse($brachentity as $branch)
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $branch['company_name'] }}</td>
                                                    <td>{{ $branch['entity_name'] }}</td>
                                                    <td>{{ $branch['branch_name'] }}</td>
                                                    <td>{{ $branch['branch_prefix'] }}</td>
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
                                                    <td colspan="7" class="text-center">No Branch records found.</td>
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


    @if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif
 <!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($branchQuery) ? $branchQuery->company_id : ''));
let selectedEntityId = @json(old('entity', isset($branchData) ? $branchData->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($branchData) ? $branchData->branch_entity_id : ''));


</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<script>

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

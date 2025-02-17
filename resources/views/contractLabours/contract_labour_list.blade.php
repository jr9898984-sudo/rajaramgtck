@foreach($modelPopFiles as $file)
    @include($file)
@endforeach
<div class="wrapper">
    <div class="content-page">
    <h1 class="mt-4">Contract Labours </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Contract Labours </li>
            </ol>
            
            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Contract Labours List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                            <a href="{{ route('contract-labour.create') }}" class="btn btn-primary">Add Contract Labours</a>
                            <button class="btn bg-success text-white" id="uploadFileButton" data-toggle="modal" data-target="#uploadContractButton">
                                        Upload File
                                    </button>
                            </div>
                            <form action="{{ url('contract-labour') }}" method="GET">
                            <div class="row">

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
                                        <label for="entity"  class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch"  class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>                  </div>
                           
                            <div class="form-group mb-4">
                                <button class="btn btn-primary" type="submit">Search</button>
                                {!! request()->has('branch') ? '<a href="'.url('contract-labour').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                </div>
                            </form>
                         

                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">State Name</th>
                                            <th scope="col">Branch Code</th>
                                            <th scope="col">Branch Name</th>
                                            <th scope="col">Contracts Name</th>
                                            <th>Address of Contractors</th>
                                           
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                       
      
                                              <?php $i = 1; ?>
                                              @foreach($labour as $contractors)
                                                <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $contractors->state_name ?? 'N/A' }}</td>
                                                <td>{{ $contractors->branch_prefix ?? 'N/A' }}</td>
                                                    <td>
                                                    {{ $contractors->branch_name?? 'No Branch' }}
                                                    </td>
                                                    <td>{{ $contractors->contract_labour_name ?? 'N/A' }}</td>
                                                    <td>{{$contractors->contract_labour_address}}</td>
                                                    <td>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('contract-labour.create', ['contract_labour_id' => $contractors->contract_labour_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteContractLabour({{ $contractors->contract_labour_id}}, '{{ $contractors->branch_name }}')">
                                                        Delete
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

<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($childLabour) ? $childLabour->company_id : ''));
let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));


</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

<script>
    var deleteContractorUrl = "{{ url('/delete-contract-labour')}}";

function deleteContractLabour(contractorId,branchId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
        title: 'Are you sure?',
        html: `Do you really want to deactivate the contract Labour for this Branch "<span style="color:red;">${branchId}</span>"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Correct URL construction using string interpolation
            window.location.href = `${deleteContractorUrl}/${contractorId}`;
        }
    });
}


</script>
        </div>
    </div>
</div>



<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <h1 class="mt-4">Department</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Department</li>
            </ol>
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
                                <h4 class="card-title">{{ isset($edit) ? "Edit Department" : "Add New Department" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ route('departments.store') }}" method="POST">
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}"> 
                                    <input type="hidden" name="department_id" value="{{ isset($department) ? $department->department_id : '0' }}">
                                    <div class="row">
                                        
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="" >Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company" class="ps-4">Group Name<span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="" class="ps-4">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity" class="ps-4">Entity Name<span class="requiredClass">*</span></label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name<span class="requiredClass">*</span></label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                            <div class="form-floating col-md-4 position-relative mb-md-3">
                                                <input type="text" class="form-control @error('department_name') is-invalid @enderror" id="department_name" name="department_name"
                                                    placeholder="Department Name" value="{{ isset($department) ? $department->department_name : old('department_name') }}">
                                                    <label for="department_name" class="ps-4"> Department Name<span class="requiredClass">*</span></label>
                                            </div>
                                        
                                            
                                            <div class="col-md-12 ">
                                                <button type="submit" class="btn btn-primary">{{ isset($edit) ? "Update" : "Save" }}</button>
                                                <button type="button" onclick="window.history.go(-1); return false;" class="btn btn-secondary">Cancel</button>
                                            </div>
                                       
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.requiredClass{
    color: red;
}
</style>

<script src="{{ asset('assets/js/company-hierarchy.js') }}"></script>
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>

<script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($department) ? $department->company_id : '',));
let selectedEntityId = @json(old('entity', isset($department) ? $department->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($department) ? $department->company_branch_id : ''));


</script>
    
    
    @include('company.select_company_details')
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
                                        <x-company_hierarchy_dropdown
                                            label="Group Names"
                                            name="companySelect"
                                            :options="$companies"
                                            valueKey="company_id"
                                            displayKey="company_name"
                                            defaultOption="Select Group Name"
                                            colSize="4"
                                            :oldName="old('company_id', $department->company_id ?? '')" 
                                            :preselect="old('company_id', $_GET['companySelect'] ?? $department->company_id ?? '')"
                                        />
                                    </div>

                                    <!-- Entity Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Entity Names"
                                            name="entitySelect"
                                            :options="[]"  
                                            valueKey="company_entity_id"
                                            displayKey="entity_name"
                                            defaultOption="Select Entity Name"
                                            :disabled="true"
                                            :oldName="old('company_entity_id', $department->company_entity_id ?? '')" 
                                            :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $department->company_entity_id ?? '')"
                                        />
                                    </div>

                                    <!-- Branch Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Branch Names"
                                            name="branchSelect"
                                            :options="[]"  
                                            valueKey="company_branch_id"
                                            displayKey="branch_name"
                                            defaultOption="Select Branch Name"
                                            :disabled="true"
                                            :oldName="old('company_branch_id', $department->company_branch_id ?? '')" 
                                            :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $department->company_branch_id ?? '')"
                                        />
                                    </div>
                                            <div class="form-floating col-md-4 position-relative mb-md-3">
                                                <input type="text" class="form-control @error('department_name') is-invalid @enderror" id="department_name" name="department_name"
                                                    placeholder="Department Name" value="{{ isset($department) ? $department->department_name : old('department_name') }}">
                                                    <label for="department_name"> Department Name</label>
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


<script src="{{ asset('assets/js/company-hierarchy.js') }}"></script>
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>

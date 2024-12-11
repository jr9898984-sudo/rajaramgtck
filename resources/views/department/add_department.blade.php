<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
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
                                        
                                    <x-company_hierarchy_dropdown
                                                        label="Group Names"
                                                        name="companySelect"
                                                        :options="$companies"
                                                        valueKey="company_id"
                                                        displayKey="company_name"
                                                        defaultOption="Select Group Name"
                                                        colSize="4"
                                                        :oldName="old('company_id', isset($department) ? $department->company_id : '')"  
                                                    />

                                                    <x-company_hierarchy_dropdown
                                                        label="Entity Names"
                                                        name="entitySelect"
                                                        :options="[]" 
                                                        valueKey="company_entity_id"
                                                        displayKey="entity_name"
                                                        defaultOption="Select Entity Name"
                                                        :disabled="true"
                                                        :oldName="old('company_entity_id', isset($department) ? $department->company_entity_id : '')"  
                                                    />

                                                    <x-company_hierarchy_dropdown
                                                        label="Branch Names"
                                                        name="branchSelect"
                                                        :options="[]"  
                                                        valueKey="company_branch_id"
                                                        displayKey="branch_name"
                                                        defaultOption="Select Branch Name"
                                                        :disabled="true"
                                                        :oldName="old('company_branch_id', isset($department) ? $department->company_branch_id : '')" 
                                                    />
                                            <div class="form-group col-md-4">
                                                <label for="department_name">Department Name:</label>
                                                <input type="text" class="form-control @error('department_name') is-invalid @enderror" id="department_name" name="department_name"
                                                    placeholder="Department Name" value="{{ isset($department) ? $department->department_name : old('department_name') }}">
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

@if(isset($companies) && !empty($companies))
<script>
    const companyData = @json($companies);
</script>
@endif
<script src="{{ asset('assets/js/company-hierarchy.js') }}"></script>

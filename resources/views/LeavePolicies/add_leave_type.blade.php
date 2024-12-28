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
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Leave Type" : "Add New Leave Type" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leavetypeForm"  action="{{ isset($leavetypes) ? route('leavetypes.storeOrUpdate', $leavetypes->leavetype_id) : route('leavetypes.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                @if(isset($edit))
                                    <input type="hidden" name="leavetype_id" value="{{isset($leavetypes) ? $leavetypes->leavetype_id : '' }}">
                                @endif

                                <div class="row">
                                    <!-- Group Names Dropdown -->
                                    <x-company_hierarchy_dropdown 
                                                    label="Group Names" 
                                                    name="companySelect" 
                                                    :options="$companies" 
                                                    valueKey="company_id" 
                                                    displayKey="company_name" 
                                                    defaultOption="Select Group Name" 
                                                    colSize="4" 
                                                    :oldName="old('company_id', $leavetypes->company_id ?? '')" 
                                                    :preselect="old('company_id', $_GET['companySelect'] ?? $leavetypes->company_id ?? '')" 
                                                />

                                                <x-company_hierarchy_dropdown 
                                                    label="Entity Names" 
                                                    name="entitySelect" 
                                                    :options="[]" 
                                                    valueKey="company_entity_id" 
                                                    displayKey="entity_name" 
                                                    defaultOption="Select Entity Name" 
                                                    :disabled="true" 
                                                    :oldName="old('company_entity_id', $leavetypes->company_entity_id ?? '')" 
                                                    :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $leavetypes->company_entity_id ?? '')" 
                                                />

                                                <x-company_hierarchy_dropdown 
                                                    label="Branch Names" 
                                                    name="branchSelect" 
                                                    :options="[]" 
                                                    valueKey="company_branch_id" 
                                                    displayKey="branch_name" 
                                                    defaultOption="Select Branch Name" 
                                                    :disabled="true" 
                                                    :oldName="old('company_branch_id', $leavetypes->branch_entity_id ?? '')" 
                                                    :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $leavetypes->branch_entity_id ?? '')" 
                                                />


 
                                    <!-- Leave Type -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="leave_type_names">Leave Type<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('leave_type_names') is-invalid @enderror" id="leave_type_names" name="leave_type_names" aria-required="true" required>
                                            <option value="">Select Leave Type</option>
                                            @foreach(['Annual', 'Sick', 'Casual', 'Maternity', 'Paternity', 'Bereavement', 'Privilege', 'Marriage', 'Compensatory'] as $type)
                                            <option value="{{ $type }} Leave" {{ old('leave_type_names', $leavetypes->leave_type_names ?? '') == "$type Leave" ? 'selected' : '' }}>
                                                    {{ $type }} Leave
                                                </option>
                                                
                                            @endforeach
                                        </select>
                                        @error('leave_type_names')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    

                                    
                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>&nbsp;&nbsp;&nbsp;&nbsp;
                                <a href="{{ route('leavetypes.index') }}" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

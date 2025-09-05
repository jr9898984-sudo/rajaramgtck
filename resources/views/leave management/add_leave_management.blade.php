<meta name="csrf-token" content="{{ csrf_token() }}">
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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Leave Management" : "Add New Leave Management" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leaveForm"  action="{{ isset($leavemanagement) ? route('leavemanage.storeOrUpdate', $leavemanagement->leave_id) : route('leavemanage.storeOrUpdate') }}" method="POST" novalidate>

                                @csrf
                                @if(isset($edit))
                                    <input type="hidden" name="leave_id" value="{{isset($leavemanagement) ? $leavemanagement->leave_id : '' }}">
                                @endif

                                <div class="row">
                                 
                                               <x-company_hierarchy_dropdown 
                                                    label="Group Names" 
                                                    name="companySelect" 
                                                    :options="$companies" 
                                                    valueKey="company_id" 
                                                    displayKey="company_name" 
                                                    defaultOption="Select Group Name" 
                                                    colSize="4" 
                                                    :oldName="old('company_id', $leavemanagement->company_id ?? '')" 
                                                    :preselect="old('company_id', $_GET['companySelect'] ?? $leavemanagement->company_id ?? '')" 
                                                />

                                                <x-company_hierarchy_dropdown 
                                                    label="Entity Names" 
                                                    name="entitySelect" 
                                                    :options="[]" 
                                                    valueKey="company_entity_id" 
                                                    displayKey="entity_name" 
                                                    defaultOption="Select Entity Name" 
                                                    :disabled="true" 
                                                    :oldName="old('company_entity_id', $leavemanagement->company_entity_id ?? '')" 
                                                    :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $leavemanagement->company_entity_id ?? '')" 
                                                />

                                                <x-company_hierarchy_dropdown 
                                                    label="Branch Names" 
                                                    name="branchSelect" 
                                                    :options="[]" 
                                                    valueKey="company_branch_id" 
                                                    displayKey="branch_name" 
                                                    defaultOption="Select Branch Name" 
                                                    :disabled="true" 
                                                    :oldName="old('company_branch_id', $leavemanagement->company_branch_id ?? '')" 
                                                    :preselect="old('company_branch_id', $_GET['company_branch_id'] ?? $leavemanagement->branch_entity_id ?? '')" 
                                                />


                                                <!-- Employee ID -->
                                                <div class="form-group col-md-4">
                                        <label for="employee_id">Employee ID:</label>
                                        <select id="employee_id" class="form-control" name="employee_id" >
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($leavemanagement->employee_personal_id) ? $leavemanagement->employee_personal_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($leavemanagement->employee_personal_id) ? $leavemanagement->employee_personal_id : '')) == (isset($leavemanagement->employee_personal_id) ? $leavemanagement->employee_personal_id : '')) ? 'selected' : '' }}>
                                            {{ isset($leavemanagement->employee_id) ? $leavemanagement->employee_id : 'Select Employee' }}
                                        </option>

                                        </select>
                                    </div>

                                        <!-- Leave Type -->
                                        <div class="form-group col-md-4">
                                            <label for="leave_type">Leave Type<span class="requiredClass">*</span>:</label>
                                            <select class="form-control @error('leave_type') is-invalid @enderror" id="leave_type" name="leave_type" required>
                                                <option value="">Select Leave Type</option>
                                                @foreach(['Annual', 'Sick', 'Casual', 'Maternity', 'Paternity', 'Bereavement', 'Privilege', 'Marriage', 'Compensatory'] as $type)
                                                    <option value="{{ $type }}" 
                                                            {{ old('leave_type', $leavemanagement->leave_type ?? '') == $type ? 'selected' : '' }}>{{ $type }}</option>
                                                @endforeach
                                            </select>
                                            @error('leave_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Start Date -->
                                        <div class="form-group col-md-4">
                                            <label for="start_date">Start Date<span class="requiredClass">*</span>:</label>
                                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" 
                                                value="{{ old('start_date', $leavemanagement->start_date ?? '') }}" aria-required="true" required>
                                            @error('start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- End Date -->
                                        <div class="form-group col-md-4">
                                            <label for="end_date">End Date<span class="requiredClass">*</span>:</label>
                                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" 
                                                value="{{ old('end_date', $leavemanagement->end_date ?? '') }}" aria-required="true" required>
                                            @error('end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Approval Status -->
                                        <!-- <div class="form-group col-md-4">
                                            <label for="approval_status">Approval Status<span class="requiredClass">*</span>:</label>
                                            <select class="form-control @error('approval_status') is-invalid @enderror" id="approval_status" name="approval_status" required>
                                                <option value="">Select Approval Status</option>
                                                @foreach(['Pending', 'Approved', 'Rejected'] as $status)
                                                    <option value="{{ $status }}" 
                                                            {{ old('approval_status', $leavemanagement->approval_status ?? '') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                                @endforeach
                                            </select>
                                            @error('approval_status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div> -->

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>&nbsp;&nbsp;&nbsp;&nbsp;
                                <a href="{{ route('leavemanage.index') }}" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('branchSelect').addEventListener('change', function () {
        const branchId = this.value; // Get the branch ID selected in the dropdown
        console.log(branchId);
        
        if (branchId) {
            fetch('/get-employees-by-branch', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ branch_id: branchId })
            })
            .then(response => response.json())
            .then(data => {
                const employeeDropdown = document.getElementById('employee_id');
                employeeDropdown.innerHTML = '<option value="">Select Employee ID</option>';

                if (data.error) {
                    console.error(data.error);  // Log any error message from the API
                    return;
                }

                // Populate the dropdown with the employee data
                data.forEach(employee => {
                    employeeDropdown.innerHTML += '<option value="' + employee.employee_personal_id + '">' + employee.employee_id + '</option>';
                });

                employeeDropdown.disabled = false;  // Enable the dropdown if data is returned
            })
            .catch(error => {
                console.error('Error:', error);
            });
        } else {
            // Clear and disable the employee dropdown if no branch is selected
            document.getElementById('employee_id').innerHTML = '<option value="">Select Employee ID</option>';
            document.getElementById('employee_id').disabled = true;
        }
    });
});

</script>

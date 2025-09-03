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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Attendence" : "Add Attendence" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leaveForm"  action="{{ isset($attendance) ? route('attendence-record.storeOrUpdate', $attendance->emp_attendance_record_id) : route('attendence-record.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                @if(isset($edit))
                                    <input type="hidden" name="emp_attendance_record_id" value="{{isset($attendance) ? $attendance->emp_attendance_record_id : '' }}">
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
                                        :oldName="old('company_id', $attendance->company_id ?? '')" 
                                        :preselect="old('company_id', $_GET['companySelect'] ?? $attendance->company_id ?? '')"   
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Entity Names"
                                        name="entitySelect"
                                        :options="[]" 
                                        valueKey="company_entity_id"
                                        displayKey="entity_name"
                                        defaultOption="Select Entity Name"
                                        :disabled="true"
                                        :oldName="old('company_entity_id', $attendance->company_entity_id ?? '')" 
                                        :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $attendance->company_entity_id ?? '')"  
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Branch Names"
                                        name="branchSelect"
                                        :options="[]"  
                                        valueKey="company_branch_id"
                                        displayKey="branch_name"
                                        defaultOption="Select Branch Name"
                                        :disabled="true"
                                        :oldName="old('company_branch_id', $attendance->company_branch_id ?? '')" 
                                        :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $attendance->company_branch_id ?? '')" 
                                    />
                                    <div class="form-group col-md-4">
                                        <label for="employee_id">Employee ID:</label>
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($attendance->employee_personal_id) ? $attendance->employee_personal_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($attendance->employee_personal_id) ? $attendance->employee_personal_id : '')) == (isset($attendance->employee_personal_id) ? $attendance->employee_personal_idid : '')) ? 'selected' : '' }}>
                                            {{ isset($attendance->employee_id) ? $attendance->employee_id : 'Select Employee' }}
                                        </option>

                                        </select>
                                    </div>



                                    <div class="form-group col-md-4">
                                        <label for="date">Date<span class="requiredClass">*</span>:</label>
                                        <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', $attendance->date ?? '') }}" placeholder="Enter payroll month" required>
                                        @error('payroll_month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                             
                                    <div class="form-group col-md-4">
                                        <label for="check_in">Check In<span class="requiredClass">*</span>:</label>
                                        <input type="time" class="form-control @error('check_in') is-invalid @enderror" id="check_in" name="check_in" value="{{ old('check_in', $attendance->check_in ?? '') }}" required>
                                        @error('check_in')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="check_out">Check Out:</label>
                                        <input type="time" class="form-control @error('check_out') is-invalid @enderror" id="check_out" name="check_out" value="{{ old('check_out', $attendance->check_out ?? '') }}" required>
                                        @error('deductions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="status">Status<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" aria-required="true" required>
                                            <option value="">Select status</option>
                                            @foreach(['Present', 'Absent', 'Late', 'On Leave'] as $status)
                                            <option value="{{ $status }}" {{ old('status', $attendance->status ?? '') == "$status" ? 'selected' : '' }}>
                                                    {{ $status }}
                                                </option>
                                                
                                            @endforeach
                                        </select>
                                        @error('leave_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                <a href="{{ route('attendence-record.index') }}" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/attendence-record.js') }}"></script>
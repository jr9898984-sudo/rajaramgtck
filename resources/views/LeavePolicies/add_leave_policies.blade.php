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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Leave Policy" : "Add New Leave Policy" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="leaveForm"  action="{{ isset($leavePolicy) ? route('leave-policies.storeOrUpdate', $leavePolicy->policy_id) : route('leave-policies.storeOrUpdate') }}" method="POST" novalidate>
                                @csrf
                                @if(isset($edit))
                                    <input type="hidden" name="leave_policy_id" value="{{isset($leavePolicy) ? $leavePolicy->policy_id : '' }}">
                                @endif

                                <div class="row">
                                    <!-- Group Names Dropdown -->
                                    <x-company_hierarchy_dropdown label="Group Names" name="company_id" :options="$companies" valueKey="company_id" displayKey="company_name" defaultOption="Select Group Name" colSize="3" :oldName="old('company_id', isset($leavePolicy) ? $leavePolicy->company_id : '')" />

                                    <!-- Leave Type -->
                                    <div class="form-group col-md-3">
                                        <label class="required" for="leave_type">Leave Type<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('leave_type') is-invalid @enderror" id="leave_type" name="leave_type" aria-required="true" required>
                                            <option value="">Select Leave Type</option>
                                            @foreach(['Annual', 'Sick', 'Casual', 'Maternity', 'Paternity', 'Bereavement', 'Privilege', 'Marriage', 'Compensatory'] as $type)
                                                <option value="{{ $type }} Leave" {{ old('leave_type', $leavePolicy->leave_type ?? '') == $type ? 'selected' : '' }}>
                                                    {{ $type }} Leave
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('leave_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    

                                    <!-- Days Allowed -->
                                    <div class="form-group col-md-3">
                                        <label for="allowed_days_per_year">Days Allowed<span class="requiredClass">*</span>:</label>
                                        <input type="number" class="form-control @error('allowed_days_per_year') is-invalid @enderror" id="allowed_days_per_year" name="allowed_days_per_year" value="{{ old('allowed_days_per_year', $leavePolicy->allowed_days_per_year ?? '') }}" placeholder="Enter days allowed" min="0" aria-required="true">
                                        @error('allowed_days_per_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Carry Over Days -->
                                    <div class="form-group col-md-3">
                                        <label for="carry_over_days">Carry Over Days:</label>
                                        <input type="number" class="form-control @error('carry_over_days') is-invalid @enderror" id="carry_over_days" name="carry_over_days" value="{{ old('carry_over_days', $leavePolicy->carry_over_days ?? '') }}" placeholder="Enter carry over days" min="0">
                                        @error('carry_over_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>&nbsp;&nbsp;&nbsp;&nbsp;
                                <a href="{{ route('leave-policies.index') }}" class="btn btn-danger">Cancel</a>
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

     // Add validation before form submission
     leaveForm.on('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission

        // Flag to track if all required fields are filled
        let isValid = true;

        // Loop through each field to check if it's required and filled
        contactFields.forEach(function(field) {
            const fieldElement = $(`#${field}`);
            const errorElement = $(`#${field}_error`); // Assuming error elements have '_error' suffix

            if (fieldElement.prop('required') && fieldElement.val().trim() === '') {
                // If the field is required and empty, add an error message below the field
                fieldElement.addClass('is-invalid');
                errorElement.text('This field is required').show();
                isValid = false;
            } else {
                // Remove the error class and hide the error message if the field is valid
                fieldElement.removeClass('is-invalid');
                errorElement.hide();
            }
        });

        // If all fields are valid, submit the form
        if (isValid) {
            contactForm.off('submit').submit(); // Remove the event listener and submit the form
        }
    });

</script>
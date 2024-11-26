
<div class="modal fade bd-example-modal-xl show" id="editJobModal" tabindex="-1" role="dialog" aria-labelledby="editJobModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editJobModalLabel">{{ isset($job_data['emp_comapny_job_id']) ? 'Edit Job Details' : 'Add Job Details' }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
             </div>
             <div class="modal-body">
                    <form id="jobForm" method="POST" action="{{ isset($job_data['emp_comapny_job_id']) ? route('storeJobInfo', $job_data['emp_comapny_job_id']) : route('storeJobInfo') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                    <!-- Hidden field for employee personal details -->
                    <input type="hidden" name="employee_personal_id" value="{{ $personal_data['emp_per_id'] ?? '' }}"required>

                    <input type="hidden" name="emp_company_job_id" value="{{ $job_data['emp_company_job_id'] ?? null }}" >

                        <div class="row">
                          
   
                            <!-- Company List -->
                            <div class="form-group col-md-3">
                                <label for="company_id">Group Name <span class="requiredClass">*</span>:</label>
                                <select class="form-control @error('company_id') is-invalid @enderror" id="company_id" name="company_id" required>
                                    <option value="">Select Group Name</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ old('company_id', $company->company_id) }}" {{ (isset($job_data) && $job_data->company_id == $company->company_id) ? 'selected' : '' }}>
                                            {{ $company->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('company_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Entity Name -->
                            <div class="form-group col-md-3">
                                <label for="company_entity_id">Entity Name<span class="requiredClass">*</span>:</label>
                                <select class="form-control @error('company_entity_id') is-invalid @enderror" id="company_entity_id" name="company_entity_id" data-pre-selected="{{ $job_data->company_entity_id ?? '' }}" required disabled>
                                    <option value="">Select entity</option>
                                    @if(isset($entities))
                                        @foreach($entities as $entity)
                                            <option value="{{ old('company_entity_id', $entity->company_entity_id) }}" {{ (isset($job_data) && $job_data->company_entity_id == $entity->company_entity_id) ? 'selected' : '' }}>
                                                {{ $entity->entity_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('company_entity_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Branch Name -->
                            <div class="form-group col-md-3">
                                <label for="company_branch_id">Branch Name<span class="requiredClass">*</span>:</label>
                                <select class="form-control @error('company_branch_id') is-invalid @enderror" id="company_branch_id" name="company_branch_id" data-pre-selected="{{ $job_data->company_branch_id ?? '' }}" required disabled>
                                    <option value="">Select branch</option>
                                    @if(isset($branches))
                                        @foreach($branches as $branch)
                                            <option value="{{ old('company_branch_id', $branch->company_branch_id) }}" {{ (isset($job_data) && $job_data->company_branch_id == $branch->company_branch_id) ? 'selected' : '' }}>
                                                {{ $branch->branch_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('company_branch_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group col-md-3">
                                    <label for="employee_id">Employee ID<span class="requiredClass">*</span>:</label>
                                    <input type="text" class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" value="{{ old('employee_id', $job_data->employee_id ?? '') }}"  placeholder="Enter Employee ID"  required>
                                    @error('employee_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Business Unit -->
                                <div class="form-group col-md-3">
                                    <label for="business_unit">Business Unit:</label>
                                    <input type="text" class="form-control @error('business_unit') is-invalid @enderror" id="business_unit" name="business_unit" value="{{ old('business_unit', $job_data->business_unit ?? '') }}" placeholder="Business Unit">
                                    @error('business_unit')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-3">
                                    <label for="department">Department<span class="requiredClass">*</span>:</label>
                                    <select class="form-control @error('department') is-invalid @enderror" id="department" name="department" required>
                                        <option value="">Select Department</option>
                                        @foreach($department as $dept)
                                            <option value="{{ $dept->department_id }}" 
                                            
                                                {{ old('department', $job_data->department ?? '') == $dept->department_id ? 'selected' : '' }}>
                                                {{ $dept->department_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                    
                                    <div class="form-group col-md-3">
                                        <label for="designation">Designation<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('designation') is-invalid @enderror" id="designation" name="designation" required>
                                            <option value="">Select Designation</option>
                                            @foreach($designations as $designation)
                                                <option value="{{ $designation->designation_id }}" 
                                                    
                                                    {{ old('designation', $job_data->designation ?? '') == $designation->designation_id ? 'selected' : '' }}>
                                                    {{ $designation->designation_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('designation')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    

                                        <!-- Grade -->
                                        <div class="form-group col-md-3">
                                            <label for="grade">Grade<span class="requiredClass">*</span>:</label>
                                            <input type="text" class="form-control @error('grade') is-invalid @enderror" id="grade" name="grade" value="{{ old('grade', $job_data->grade ?? '') }}" placeholder="Grade" required>
                                            @error('grade')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Band -->
                                        <div class="form-group col-md-3">
                                            <label for="band">Band<span class="requiredClass">*</span>:</label>
                                            <input type="text" class="form-control @error('band') is-invalid @enderror" id="band" name="band" value="{{ old('band', $job_data->band ?? '') }}" placeholder="Band" required>
                                            @error('band')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>


                                        <!-- Reporting Manager Name -->
                                        <div class="form-group col-md-3">
                                        <label for="reporting_manager_name">Reporting Manager Name<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('reporting_manager_name') is-invalid @enderror" id="reporting_manager_name" name="reporting_manager_name" value="{{ old('reporting_manager_name', $job_data->reporting_manager_name ?? '') }}" placeholder="Reporting Manager Name" required>
                                        @error('reporting_manager_name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Employment Type -->
                                            <div class="form-group col-md-3">
                                                <label for="employment_type">Employment Type:</label>
                                                <select class="form-control @error('employment_type') is-invalid @enderror" id="employment_type" name="employment_type" required>
                                                    <option value="">Select Employment Type</option>
                                                    <option value="full_time" {{ (old('employment_type', $job_data->employment_type ?? '') == 'full_time') ? 'selected' : '' }}>Full Time</option>
                                                    <option value="contract" {{ (old('employment_type', $job_data->employment_type ?? '') == 'contract') ? 'selected' : '' }}>Contract</option>
                                                    <option value="part_time" {{ (old('employment_type', $job_data->employment_type ?? '') == 'part_time') ? 'selected' : '' }}>Part Time</option>
                                                    <option value="internship" {{ (old('employment_type', $job_data->employment_type ?? '') == 'internship') ? 'selected' : '' }}>Internship</option>
                                                </select>
                                                @error('employment_type')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-3" id="entity_date_of_joining_field" style="display: none;">
                                                <label for="entity_date_of_joining">Entity Date of Joining:</label>
                                                <input type="date" class="form-control @error('entity_date_of_joining') is-invalid @enderror" id="entity_date_of_joining" name="entity_date_of_joining" value="{{ old('entity_date_of_joining', $job_data->entity_date_of_joining ?? '') }}" onchange="syncGroupDate()">
                                                @error('entity_date_of_joining')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-3" id="group_date_of_joining_field" style="display: none;">
                                                <label for="group_date_of_joining">Group Date of Joining:</label>
                                                <input type="date" class="form-control @error('group_date_of_joining') is-invalid @enderror" id="group_date_of_joining" name="group_date_of_joining" value="{{ old('group_date_of_joining', $job_data->group_date_of_joining ?? '') }}">
                                                @error('group_date_of_joining')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <!-- Start Date and End Date (Visible for Contract, Part Time, Internship) -->
                                            <div class="form-group col-md-3" id="position_start_date_field" style="display: none;">
                                                <label for="position_start_date">Start Date:</label>
                                                <input type="date" class="form-control @error('position_start_date') is-invalid @enderror" id="position_start_date" name="position_start_date" value="{{ old('position_start_date', $job_data->position_start_date ?? '') }}">
                                                @error('position_start_date')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-3" id="position_end_date_field" style="display: none;">
                                                <label for="position_end_date">End Date:</label>
                                                <input type="date" class="form-control @error('position_end_date') is-invalid @enderror" id="position_end_date" name="position_end_date" value="{{ old('position_end_date', $job_data->position_end_date ?? '') }}">
                                                @error('position_end_date')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                
                                        <div class="form-group col-md-3">
                                            <label for="working_location_code">Working Location Code<span class="requiredClass">*</span>:</label>
                                            <input type="text" 
                                                class="form-control @error('working_location_code') is-invalid @enderror"
                                                id="working_location_code" 
                                                name="working_location_code"
                                                placeholder="Enter Work Location Code" value="{{ old('working_location_code', $job_data->working_location_code ?? '') }}" required>
                                            @error('working_location_code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>



                                            <!-- Working Location Name -->
                                            <div class="form-group col-md-3">
                                                <label for="working_location_name">Working Location Name<span class="requiredClass">*</span>:</label>
                                                <input type="text" class="form-control @error('working_location_name') is-invalid @enderror" id="working_location_name" name="working_location_name" value="{{ old('working_location_name', $job_data->working_location_name ?? '') }}" placeholder="Working Location Name" required>
                                                @error('working_location_name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Working State Dropdown -->
                                                <div class="form-group col-md-3">
                                                    <label for="working_state">Working State<span class="requiredClass">*</span>:</label>
                                                    <select class="form-control @error('working_state') is-invalid @enderror" id="working_state" name="working_state"  data-pre-selected="{{ $job_data->working_state ?? '' }}" required>
                                                        <option value="">Select State</option>
                                                        @foreach ($states as $state)
                                                            <option value="{{ $state->id }}" {{ old('working_state', $job_data->working_state ?? '') == $state->id ? 'selected' : '' }}>
                                                                {{ $state->state_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('working_state')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <!-- Working City Dropdown -->
                                                <div class="form-group col-md-3">
                                                    <label for="working_city">Working City<span class="requiredClass">*</span>:</label>
                                                    <select class="form-control @error('working_city') is-invalid @enderror" id="working_city" data-pre-selected="{{ $job_data->working_city ?? '' }}" name="working_city" disabled required>
                                                        <option value="">Select City</option>
                                                    </select>
                                                
                                                    @error('working_city')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <!-- Working Zone Dropdown -->
                                                <div class="form-group col-md-3">
                                                    <label for="working_zone">Working Zone<span class="requiredClass">*</span>:</label>
                                                    <select class="form-control @error('working_zone') is-invalid @enderror" id="working_zone" data-pre-selected="{{ $job_data->working_zone ?? '' }}" name="working_zone" required disabled>
                                                        <option value="">Select Zone</option>
                                                    </select>
                                                    @error('working_zone')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>


                                                <div class="form-group col-md-3">
                                                    <label for="statutory_location_code">Statutory Location Code<span class="requiredClass">*</span>:</label>
                                                    <input type="text" 
                                                        class="form-control @error('statutory_location_code') is-invalid @enderror"
                                                        id="statutory_location_code" 
                                                        name="statutory_location_code"
                                                        placeholder="Enter Statutory Location Code"

                                                        value="{{ old('statutory_location_code', $job_data->statutory_location_code ?? '') }}" required>
                                                    @error('statutory_location_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>



                                                <!-- Statutory Location Name -->
                                                <div class="form-group col-md-3">
                                                    <label for="statutory_location_name">Statutory Location Name<span class="requiredClass">*</span>:</label>
                                                    <input type="text" class="form-control @error('statutory_location_name') is-invalid @enderror" id="statutory_location_name" name="statutory_location_name" value="{{ old('statutory_location_name', $job_data->statutory_location_name ?? '') }}" placeholder="Statutory Location Name" required>
                                                    @error('statutory_location_name')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                  <!-- Statutory State Dropdown -->
                                                    <div class="form-group col-md-3">
                                                        <label for="statutory_state">Statutory State<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control @error('statutory_state') is-invalid @enderror" 
                                                                id="statutory_state" 
                                                                name="statutory_state" 
                                                                data-pre-selected="{{ old('statutory_state', $job_data->statutory_state ?? '') }}" 
                                                                required>
                                                            <option value="">Select State</option>
                                                            @foreach ($states as $state)
                                                                <option value="{{ $state->id }}" 
                                                                        {{ old('statutory_state', $job_data->statutory_state ?? '') == $state->id ? 'selected' : '' }}>
                                                                    {{ $state->state_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('statutory_state')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Statutory City Dropdown -->
                                                    <div class="form-group col-md-3">
                                                        <label for="statutory_city">Statutory City<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control @error('statutory_city') is-invalid @enderror" 
                                                                id="statutory_city" 
                                                                name="statutory_city" 
                                                                data-pre-selected="{{ old('statutory_city', $job_data->statutory_city ?? '') }}" 
                                                                required 
                                                                disabled>
                                                            <option value="">Select City</option>
                                                        </select>
                                                        @error('statutory_city')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Statutory Zone Dropdown -->
                                                    <div class="form-group col-md-3">
                                                        <label for="statutory_zone">Statutory Zone<span class="requiredClass">*</span>:</label>
                                                        <select class="form-control @error('statutory_zone') is-invalid @enderror" 
                                                                id="statutory_zone" 
                                                                name="statutory_zone" 
                                                                data-pre-selected="{{ old('statutory_zone', $job_data->statutory_zone ?? '') }}" 
                                                                required 
                                                                disabled>
                                                            <option value="">Select Zone</option>
                                                        </select>
                                                        @error('statutory_zone')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>


                                                </div>

                                                <!-- Submit Button -->
                                                <div class="modal-footer">
                                                    <button type="submit" id = "submitformJoBBtn" class="btn btn-primary">{{ isset($job_data['job_id']) ? 'Update Job' : 'Add Job' }}</button>
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    const employmentType = document.getElementById('employment_type');
    const entityDateOfJoiningField = document.getElementById('entity_date_of_joining_field');
    const groupDateOfJoiningField = document.getElementById('group_date_of_joining_field');
    const startDateField = document.getElementById('position_start_date_field');
    const endDateField = document.getElementById('position_end_date_field');

    // Function to toggle visibility based on selected Employment Type
    function toggleEmploymentFields() {
        const selectedType = employmentType.value;

        if (selectedType === 'full_time') { 
            // Show entity and group date of joining
            entityDateOfJoiningField.style.display = 'block';
            groupDateOfJoiningField.style.display = 'block';

            // Hide start and end date fields
            startDateField.style.display = 'none';
            endDateField.style.display = 'none';

            // Set required attributes for entity and group dates
            entityDateOfJoiningField.querySelector('input').setAttribute('required', 'required');
            groupDateOfJoiningField.querySelector('input').setAttribute('required', 'required');

            // Remove required attributes from start and end dates
            startDateField.querySelector('input').removeAttribute('required');
            endDateField.querySelector('input').removeAttribute('required');
        } else if (['contract', 'part_time', 'internship'].includes(selectedType)) {
            // Show start and end date fields
            startDateField.style.display = 'block';
            endDateField.style.display = 'block';

            // Hide entity and group date of joining fields
            entityDateOfJoiningField.style.display = 'none';
            groupDateOfJoiningField.style.display = 'none';

            // Set required attributes for start and end dates
            startDateField.querySelector('input').setAttribute('required', 'required');
            endDateField.querySelector('input').setAttribute('required', 'required');

            // Remove required attributes from entity and group dates
            entityDateOfJoiningField.querySelector('input').removeAttribute('required');
            groupDateOfJoiningField.querySelector('input').removeAttribute('required');
        } else {
            // Hide all fields if no employment type is selected
            entityDateOfJoiningField.style.display = 'none';
            groupDateOfJoiningField.style.display = 'none';
            startDateField.style.display = 'none';
            endDateField.style.display = 'none';
        }
    }

    // Initial toggle on page load
    toggleEmploymentFields();

    // Event listener to toggle fields when employment type changes
    employmentType.addEventListener('change', toggleEmploymentFields);

    // Sync group date with entity date on change
    function syncGroupDate() {
        const entityDate = document.getElementById('entity_date_of_joining').value;
        const groupDate = document.getElementById('group_date_of_joining');

        // Ensure the Group Date of Joining is not empty and sync the value
        if (entityDate) {
            groupDate.value = entityDate;
        }
    }

    // Add event listener to sync group date when entity date changes
    document.getElementById('entity_date_of_joining').addEventListener('change', syncGroupDate);

    // Form validation on submit
    const form = document.getElementById('jobForm'); // Replace 'jobForm' with your form's ID.

    form.addEventListener('submit', function(event) {
        let isValid = true;

        // Find all required inputs and selects
        const requiredFields = form.querySelectorAll('[required]');

        requiredFields.forEach(function(field) {
            // Reset previous validation messages
            field.classList.remove('is-invalid');

            // Check if the field is empty
            if (!field.value.trim()) {
                isValid = false;

                // Add a validation class for styling
                field.classList.add('is-invalid');

                // Display custom error message (if applicable)
                let errorSpan = field.nextElementSibling;
                if (!errorSpan || !errorSpan.classList.contains('invalid-feedback')) {
                    errorSpan = document.createElement('span');
                    errorSpan.classList.add('invalid-feedback');
                    field.parentNode.appendChild(errorSpan);
                }
                errorSpan.textContent = `${field.name} is required.`;
            }
        });

        // Prevent form submission if validation fails
        if (!isValid) {
            event.preventDefault();
        }
    });
});
</script>

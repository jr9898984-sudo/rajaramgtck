
<div class="modal fade bd-example-modal-xl show" id="editJobModal" tabindex="-1" role="dialog" aria-labelledby="editJobModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editJobModalLabel">{{ isset($job_data['employee_personal_id']) ? 'Edit Job Details' : 'Add Job Details' }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
             </div>
             <div class="modal-body">
                    <form id="jobForm" method="POST" action="{{ isset($job_data['employee_personal_id']) ? route('storeJobInfo', $job_data['employee_personal_id']) : route('storeJobInfo') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                    <!-- Hidden field for employee personal details -->
                    <input type="hidden" name="employee_personal_id" value="{{ $personal_data['emp_per_id'] ?? '' }}"required>

                    <input type="hidden" name="emp_company_job_id" value="{{ $job_data['emp_company_job_id'] ?? null }}" >

                        <div class="row">
                                     <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="" >Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company" class="ps-4">Group Name <span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="" class="ps-4">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity" class="ps-4">Entity Name <span class="requiredClass">*</span></label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name <span class="requiredClass">*</span></label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch_code" name="branch_code" class="form-control @error('branch_code') is-invalid @enderror">

                                            <option value="">Select Branch Code</option>
                                            <option value="{{ old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($job_data->branch_code) ? $job_data->branch_code : '')) }}"
                                            {{ (old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($job_data->branch_code) ? $job_data->branch_code : '')) == (isset($job_data->branch_code) ? $job_data->branch_code : '')) ? 'selected' : '' }}>
                                            {{ isset($job_data->branch_code) ? $job_data->branch_code : 'Select Branch Code' }}
                                        </option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch_code" class="ps-4">Branch Code<span class="requiredClass">*</span></label>
                                        @error('branch_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>   
                                        <div class="form-floating col-md-4 mb-3">
                                                <input type="text" class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" value="{{ old('employee_id', $job_data->employee_id ?? '') }}"  placeholder="Enter Employee ID"  required>
                                                <label for="employee_id" class="ps-4">Employee ID : <span class="requiredClass">*</span></label>
                                                @error('employee_id')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Business Unit -->
                                            <div class="form-floating col-md-4 mb-3">
                                                <input type="text" class="form-control @error('business_unit') is-invalid @enderror" id="business_unit" name="business_unit" value="{{ old('business_unit', $job_data->business_unit ?? '') }}" placeholder="Business Unit">
                                                <label for="business_unit" class="ps-4">Business Unit: <span class="requiredClass">*</span></label>
                                                @error('business_unit')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <div class="form-floating col-md-4 mb-3">
                                                <select class="form-control @error('department') is-invalid @enderror" id="department" name="department" required>
                                                    <option value="">Select Department</option>
                                                    @foreach($department as $dept)
                                                        <option value="{{ $dept->department_id }}"

                                                            {{ old('department', $job_data->department ?? '') == $dept->department_id ? 'selected' : '' }}>
                                                            {{ $dept->department_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="department" class="ps-4">Department<span class="requiredClass">*</span></label>
                                                @error('department')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>


                                                <div class="form-floating col-md-4 mb-3">
                                                    <select class="form-control @error('designation') is-invalid @enderror" id="designation" name="designation" required>
                                                        <option value="">Select Designation</option>
                                                        @foreach($designations as $designation)
                                                            <option value="{{ $designation->designation_id }}"

                                                                {{ old('designation', $job_data->designation ?? '') == $designation->designation_id ? 'selected' : '' }}>
                                                                {{ $designation->designation_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <label for="designation" class="ps-4">Designation<span class="requiredClass">*</span></label>
                                                    @error('designation')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>


                                                    <!-- Grade -->
                                                    <div class="form-floating col-md-4 mb-3">
                                                        <input type="text" class="form-control @error('grade') is-invalid @enderror" id="grade" name="grade" value="{{ old('grade', $job_data->grade ?? '') }}" placeholder="Grade" required>
                                                        <label for="grade" class="ps-4">Grade:<span class="requiredClass"></span></label>
                                                        @error('grade')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Band -->
                                                    <div class="form-floating col-md-4 mb-3">
                                                        <input type="text" class="form-control @error('band') is-invalid @enderror" id="band" name="band" value="{{ old('band', $job_data->band ?? '') }}" placeholder="Band" required>
                                                        <label for="band" class="ps-4">Band:<span class="requiredClass"></span></label>
                                                        @error('band')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>


                                                    <!-- Reporting Manager Name -->
                                                    <div class="form-floating col-md-4 mb-3">
                                                    <input type="text" class="form-control @error('reporting_manager_name') is-invalid @enderror" id="reporting_manager_name" name="reporting_manager_name" value="{{ old('reporting_manager_name', $job_data->reporting_manager_name ?? '') }}" placeholder="Reporting Manager Name" required>
                                                    <label for="reporting_manager_name" class="ps-4">Reporting Manager Name:<span class="requiredClass"></span></label>
                                                    @error('reporting_manager_name')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="form-floating col-md-4 mb-3" id="entity_date_of_joining_field">
                                                            <input type="date" class="form-control @error('entity_date_of_joining') is-invalid @enderror" id="entity_date_of_joining" name="entity_date_of_joining" value="{{ old('entity_date_of_joining', $job_data->entity_date_of_joining ?? '') }}" onchange="syncGroupDate()" required>
                                                            <label for="entity_date_of_joining" class="ps-4">Entity Date of Joining:<span class="requiredClass">*</span></label>
                                                            @error('entity_date_of_joining')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>

                                                        <div class="form-floating col-md-4 mb-3" id="group_date_of_joining_field">
                                                            <input type="date" class="form-control @error('group_date_of_joining') is-invalid @enderror" id="group_date_of_joining" name="group_date_of_joining" value="{{ old('group_date_of_joining', $job_data->group_date_of_joining ?? '') }}" required>
                                                            <label for="group_date_of_joining" class="ps-4">Group Date of Joining: <span class="requiredClass">*</span></label>
                                                            @error('group_date_of_joining')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>

                                                <!-- Employment Type -->
                                                        <div class="form-floating col-md-4 mb-3">
                                                            <select class="form-control @error('employment_type') is-invalid @enderror" id="employment_type" name="employment_type" required>
                                                                <option value="">Select Employment Type</option>
                                                                <option value="full_time" {{ (old('employment_type', $job_data->employment_type ?? '') == 'full_time') ? 'selected' : '' }}>Full Time</option>
                                                                <option value="contract" {{ (old('employment_type', $job_data->employment_type ?? '') == 'contract') ? 'selected' : '' }}>Contract</option>
                                                                <option value="part_time" {{ (old('employment_type', $job_data->employment_type ?? '') == 'part_time') ? 'selected' : '' }}>Part Time</option>
                                                                <option value="internship" {{ (old('employment_type', $job_data->employment_type ?? '') == 'internship') ? 'selected' : '' }}>Internship</option>
                                                                <option value="badli" {{ (old('employment_type', $job_data->employment_type ?? '') == 'badli') ? 'selected' : '' }}>Badli</option>
                                                                <option value="temporary" {{ (old('employment_type', $job_data->employment_type ?? '') == 'temporary') ? 'selected' : '' }}>Temporary</option>
                                                                <option value="casual" {{ (old('employment_type', $job_data->employment_type ?? '') == 'casual') ? 'selected' : '' }}>Casual</option>
                                                                <option value="apprentice" {{ (old('employment_type', $job_data->employment_type ?? '') == 'apprentice') ? 'selected' : '' }}>Apprentice</option>
                                                            </select>
                                                            <label for="employment_type" class="ps-4">Employment Type:<span class="requiredClass">*</span></label>
                                                            @error('employment_type')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>



                                                        <!-- Start Date and End Date (Visible for Contract, Part Time, Internship) -->
                                                        <div class="form-floating col-md-4 mb-3" id="position_start_date_field" style="display: none;">
                                                            <input type="date" class="form-control @error('position_start_date') is-invalid @enderror" id="position_start_date" name="position_start_date" value="{{ old('position_start_date', $job_data->position_start_date ?? '') }}">
                                                            <label for="position_start_date" class="ps-4"> Position Start Date <span class="requiredClass">*</span></label>
                                                            @error('position_start_date')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>

                                                        <div class="form-floating col-md-4 mb-3" id="position_end_date_field" style="display: none;">
                                                            <input type="date" class="form-control @error('position_end_date') is-invalid @enderror" id="position_end_date" name="position_end_date" value="{{ old('position_end_date', $job_data->position_end_date ?? '') }}">
                                                            <label for="position_end_date" class="ps-4">Position End Date <span class="requiredClass">*</span></label>
                                                            @error('position_end_date')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>

                                                        <div class="form-floating col-md-4 mb-3">
                                                        <input type="text"
                                                            class="form-control @error('pf_no') is-invalid @enderror"
                                                            id="pf_no"
                                                            name="pf_no"
                                                            placeholder="Enter PF Number" value="{{ old('pf_no', $job_data->pf_no ?? '') }}" required>
                                                        <label for="pf_no" class="ps-4">PF Number:</label>
                                                        @error('pf_no')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <input type="text"
                                                            class="form-control @error('esi_no') is-invalid @enderror"
                                                            id="esi_no"
                                                            name="esi_no"
                                                            placeholder="Enter PF Number" value="{{ old('esi_no', $job_data->esi_no ?? '') }}" required>
                                                        <label for="esi_no" class="ps-4">ESI Number :</label>
                                                        @error('esi_no')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <input type="text"
                                                            class="form-control @error('working_location_code') is-invalid @enderror"
                                                            id="working_location_code"
                                                            name="working_location_code"
                                                            placeholder="Enter Work Location Code" value="{{ old('working_location_code', $job_data->working_location_code ?? '') }}" required>
                                                        <label for="working_location_code" class="ps-4">Working Location Code :<span class="requiredClass">*</span></label>
                                                        @error('working_location_code')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <input type="text"
                                                            class="form-control @error('working_location_code') is-invalid @enderror"
                                                            id="working_location_code"
                                                            name="working_location_code"
                                                            placeholder="Enter Work Location Code" value="{{ old('working_location_code', $job_data->working_location_code ?? '') }}" required>
                                                        <label for="working_location_code" class="ps-4">Working Location Code :<span class="requiredClass">*</span></label>
                                                        @error('working_location_code')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>



                                                        <!-- Working Location Name -->
                                                        <div class="form-floating col-md-4 mb-3">
                                                            <input type="text" class="form-control @error('working_location_name') is-invalid @enderror" id="working_location_name" name="working_location_name" value="{{ old('working_location_name', $job_data->working_location_name ?? '') }}" placeholder="Working Location Name" required>
                                                            <label for="working_location_name" class="ps-4">Working Location Name :<span class="requiredClass">*</span></label>
                                                            @error('working_location_name')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>


                                                        <div class="form-floating col-md-4 mb-3">
                                                            <select id="workingZoneSelect" name="workingZoneSelect" class="form-control @error('workingZoneSelect') is-invalid @enderror" onchange="updateStateDropdown()">
                                                                <option value="" >Working Select Zone</option>
                                                                <!-- Company options will be populated by JavaScript -->
                                                            </select>
                                                            <label for="workingZoneSelect" class="ps-4">Working Zone Name</label>
                                                            @error('workingZoneSelect')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>

                                                        <div class="form-floating col-md-4 mb-3">
                                                            <select id="workingStateSelect" name="workingStateSelect" class="form-control @error('workingStateSelect') is-invalid @enderror" onchange="updateCityDropdown()">
                                                                <option value="" class="ps-4">Working Select State</option>
                                                                <!-- Entity options will be populated based on selected company -->
                                                            </select>
                                                            <label for="workingStateSelect" class="ps-4">State Name</label>
                                                            @error('workingStateSelect')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>

                                                        <div class="form-floating col-md-4 mb-3">
                                                            <select id="workingCitySelect" name="workingCitySelect" class="form-control @error('workingCitySelect') is-invalid @enderror">
                                                                <option value="">Working Select City</option>
                                                                <!-- Branch options will be populated based on selected entity -->
                                                            </select>
                                                            <label for="workingCitySelect" class="ps-4">City Nmae</label>
                                                            @error('workingCitySelect')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>      
                                                       

                                                        <div class="form-floating col-md-4 mb-3">
                                                            <input type="text"
                                                                class="form-control @error('statutory_location_code') is-invalid @enderror"
                                                                id="statutory_location_code"
                                                                name="statutory_location_code"
                                                                placeholder="Enter Statutory Location Code"

                                                                value="{{ old('statutory_location_code', $job_data->statutory_location_code ?? '') }}" required>
                                                                <label for="statutory_location_code" class="ps-4">Statutory Location Code:<span class="requiredClass">*</span></label>
                                                            @error('statutory_location_code')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>



                                                        <!-- Statutory Location Name -->
                                                        <div class="form-floating col-md-4 mb-3">
                                                            <input type="text" class="form-control @error('statutory_location_name') is-invalid @enderror" id="statutory_location_name" name="statutory_location_name" value="{{ old('statutory_location_name', $job_data->statutory_location_name ?? '') }}" placeholder="Statutory Location Name" required>
                                                            <label for="statutory_location_name" class="ps-4">Statutory Location Name :<span class="requiredClass">*</span></label>
                                                            @error('statutory_location_name')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <div class="form-floating col-md-4 mb-3">
                                                        

                                                        <select id="StatutoryZoneSelect" name="StatutoryZoneSelect" class="form-control @error('StatutoryZoneSelect') is-invalid @enderror" onchange="updateStatutoryStateDropdown()">
                                                            <option value="" >Statutory Select Zone</option>
                                                            <!-- Company options will be populated by JavaScript -->
                                                        </select>
                                                        <label for="StatutoryZoneSelect" class="ps-4">Statutory Zone Name</label>
                                                        @error('StatutoryZoneSelect')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <select id="StatutoryStateSelect" name="StatutoryStateSelect" class="form-control @error('StatutoryStateSelect') is-invalid @enderror" onchange="updateStatutoryCityDropdown()">
                                                            <option value="" class="ps-4">Statutory Select State</option>
                                                            <!-- Entity options will be populated based on selected company -->
                                                        </select>
                                                        <label for="StatutoryStateSelect" class="ps-4">Statutory State Name</label>
                                                        @error('workingStateSelect')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-floating col-md-4 mb-3">
                                                        <select id="StatutoryCitySelect" name="StatutoryCitySelect" class="form-control @error('StatutoryCitySelect') is-invalid @enderror">
                                                            <option value="">Statutory Select City</option>
                                                            <!-- Branch options will be populated based on selected entity -->
                                                        </select>
                                                        <label for="StatutoryCitySelect" class="ps-4">City Nmae</label>
                                                        @error('workingCitySelect')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div> 
                                                    <div class="form-floating col-md-4 mb-3">
                                                        <input type="time"
                                                            class="form-control @error('shift_start_time') is-invalid @enderror"
                                                            id="shift_start_time"
                                                            name="shift_start_time"
                                                            placeholder="Enter Work Location Code" value="{{ old('shift_start_time', $job_data->shift_start_time ?? '') }}" required>
                                                        <label for="shift_start_time" class="ps-4">Shift Start Time :<span class="requiredClass">*</span></label>
                                                        @error('shift_start_time')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-floating col-md-4 mb-3">
                                                        <input type="time"
                                                            class="form-control @error('shift_end_time') is-invalid @enderror"
                                                            id="shift_end_time"
                                                            name="shift_end_time"
                                                            placeholder="Enter Work Location Code" value="{{ old('shift_end_time', $job_data->shift_end_time ?? '') }}" required>
                                                        <label for="shift_end_time" class="ps-4">Shift Start Time :<span class="requiredClass">*</span></label>
                                                        @error('shift_end_time')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-floating col-md-4 mb-3">
                                                        <input type="text"
                                                            class="form-control @error('shtotal_break_hoursift_end_time') is-invalid @enderror"
                                                            id="total_break_hours"
                                                            name="total_break_hours"
                                                            placeholder="Enter Work Location Code" value="{{ old('total_break_hours', $job_data->total_break_hours ?? '') }}" required>
                                                        <label for="total_break_hours" class="ps-4">Total Break Hours :<span class="requiredClass">*</span></label>
                                                        @error('total_break_hours')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                            </div>

                                                            <!-- Submit Button -->
                                                            <div class="modal-footer">
                                                                <button type="submit" id = "submitformJoBBtn" class="btn btn-primary">{{ isset($job_data['employee_personal_id']) ? 'Update Job' : 'Add Job' }}</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>

<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
<script src="{{ asset('assets/js/payroll.js') }}"></script>
<script src="{{ asset('assets/js/branch-code.js') }}"></script>



<script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($job_data) ? $job_data->company_id : '',));
let selectedEntityId = @json(old('entity', isset($job_data) ? $job_data->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($job_data) ? $job_data->company_branch_id : ''));


</script>
    
    
    @include('company.select_company_details')
<!-- Link to the custom JS for the maternity date picker -->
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

if (['contract', 'part_time', 'internship','badli','temporary','casual','apprentice'].includes(selectedType)) {
            // Show start and end date fields
            startDateField.style.display = 'block';
            endDateField.style.display = 'block';



            // Set required attributes for start and end dates
            startDateField.querySelector('input').setAttribute('required', 'required');

            // Remove required attributes from entity and group dates
            groupDateOfJoiningField.querySelector('input').removeAttribute('required');
        } else {
            // Hide all fields if no employment type is selected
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
<!-- <script>
    // Assuming $statesandcitiesandzones is an array in PHP
    const statesandcitiesandzones = @json($statesandcitiesandzones);
    console.log(statesandcitiesandzones); // Verify the structure
</script>


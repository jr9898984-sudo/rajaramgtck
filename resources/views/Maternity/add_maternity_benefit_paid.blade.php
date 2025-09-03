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
    <div class="card shadow-lg border-0 rounded-lg mt-5">
        <!-- Card Header -->
        <div class="card-header d-flex justify-content-between">
            <h4 class="card-title">
                {{ isset($maternity) ? 'Edit Maternity Benefit Paid' : 'Add Maternity Benefit Paid' }}
            </h4>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <div class="new-user-info">
                <form id="leaveForm" action="{{ isset($maternity) ? route('maternity-form.storepaidorupdate', $maternity->maternity_id) : route('maternity-form.storepaidorupdate') }}" method="POST" novalidate>
                    @csrf
                    <meta name="csrf-token" content="{{ csrf_token() }}">

                    @if(isset($maternity))
                        <input type="hidden" name="maternity_id" value="{{ $maternity->maternity_id }}">
                    @endif

                    <!-- Your form fields for maternity go here -->

               


                            <div class="row">
                            <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="" >Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company" class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="" class="ps-4">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity" class="ps-4" >Entity Name <span class="requiredClass">*</span></label>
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
                                <div class="form-floating col-md-4 mt-3">
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->employee_personal_id) ? $maternity->employee_personal_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->employee_personal_id) ? $maternity->employee_personal_id : '')) == (isset($maternity->employee_personal_id) ? $maternity->employee_personal_id : '')) ? 'selected' : '' }}>
                                            {{ isset($maternity->employee_id) ? $maternity->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                 <label for="employee_id" class="ps-4">Employee Id: <span class="requiredClass">*</span></label>
                                    </div>
                                  
                                                                                                        
                                <!-- Confinement Taken -->
                                <div class="form-floating col-md-4 mt-3">
                                    <select class="form-control" id="confinement_taken" name="confinement_taken" required>
                                        <option value="">Select</option>
                                        <option value="yes" {{ old('confinement_taken', $maternity->confinement_taken ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('confinement_taken', $maternity->confinement_taken ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    <label for="confinement_taken"  class="ps-4">Did Take Confinement?<span class="requiredClass">*</span></label>
                                </div>

                                <!-- Confinement Date Fields -->
                                <div class="form-floating col-md-4 mt-3" id="confinement_dates">
                                    <input type="text" class="form-control flatpickr-input @error('confinement_start_date') is-invalid @enderror" 
                                        id="confinement_start_date" name="confinement_start_date" placeholder="Select Confinement Start Date"
                                        value="{{ old('confinement_start_date', $maternity->confinement_start_date ?? '') }}">
                                    <label for="confinement_start_date" class="ps-4">Confinement Start Date:<span class="requiredClass">*</span></label>
                                </div>

                                <div class="form-floating col-md-4 mt-3" id="confinement_end_dates" style="display: none;">
                                    <input type="text" class="form-control flatpickr-input @error('confinement_end_date') is-invalid @enderror" 
                                        id="confinement_end_date" name="confinement_end_date" placeholder="Confinement End Date"
                                        value="{{ old('confinement_end_date', $maternity->confinement_end_date ?? '') }}" readonly>
                                    <label for="confinement_end_date" class="ps-4">Confinement End Date:<span class="requiredClass">*</span></label>
                                </div>
                                <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                    <input type="date" class="form-control @error('confinement_leave_sanctioned_date') is-invalid @enderror" 
                                        id="confinement_leave_sanctioned_date" name="confinement_leave_sanctioned_date" 
                                        value="{{ old('confinement_leave_sanctioned_date', $maternity->confinement_leave_sanctioned_date ?? '') }}">
                                    <label for="confinement_leave_sanctioned_date" class="ps-4">Confinement Leave Sanctioned Date</label>
                                    @error('confinement_leave_sanctioned_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Confinement Leave Rejected Date -->
                                <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                    <input type="date" class="form-control @error('confinement_leave_rejected_date') is-invalid @enderror" 
                                        id="confinement_leave_rejected_date" name="confinement_leave_rejected_date" 
                                        value="{{ old('confinement_leave_rejected_date', $maternity->confinement_leave_rejected_date ?? '') }}">
                                    <label for="confinement_leave_rejected_date" class="ps-4">Confinement Leave Rejected Date</label>
                                    @error('confinement_leave_rejected_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Confinement Leave Compensation Paid -->
                                <div class="form-floating col-md-4 mt-3">
                                    <input type="text" class="form-control @error('confinement_leave_compensation_paid') is-invalid @enderror" 
                                        id="confinement_leave_compensation_paid" name="confinement_leave_compensation_paid" 
                                        value="{{ old('confinement_leave_compensation_paid', $maternity->confinement_leave_compensation_paid ?? '') }}" placeholder=" " required>
                                    <label for="confinement_leave_compensation_paid" class="ps-4">Confinement Leave Compensation Paid</label>
                                    @error('confinement_leave_compensation_paid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>


                                <!-- Miscarriage Taken -->
                                <div class="form-floating col-md-4 mt-3">
                                    <select class="form-control" id="miscarriage_taken" name="miscarriage_taken" required>
                                        <option value="">Select</option>
                                        <option value="yes" {{ old('miscarriage_taken', $maternity->miscarriage_taken ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('miscarriage_taken', $maternity->miscarriage_taken ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    <label for="miscarriage_taken"  class="ps-4">Did Take Miscarriage?<span class="requiredClass">*</span></label>
                                </div>


                                <!-- Miscarriage Date Fields -->
                                <div class="form-floating col-md-4 mt-3" id="miscarriage_dates">
                                    <input type="text" class="form-control flatpickr-input @error('miscarriage_start_date') is-invalid @enderror" 
                                        id="miscarriage_start_date" name="miscarriage_start_date" placeholder="Select Miscarriage Start Date"
                                        value="{{ old('miscarriage_start_date', $maternity->miscarriage_start_date ?? '') }}">
                                    <label for="miscarriage_start_date" class="ps-4">Miscarriage Start Date:<span class="requiredClass">*</span></label>
                                </div>

                                <div class="form-floating col-md-4 mt-3" id="miscarriage_end_dates" style="display: none;">
                                    <input type="text" class="form-control flatpickr-input @error('miscarriage_end_date') is-invalid @enderror" 
                                        id="miscarriage_end_date" name="miscarriage_end_date" placeholder="Miscarriage End Date"
                                        value="{{ old('miscarriage_end_date', $maternity->miscarriage_end_date ?? '') }}" readonly>
                                    <label for="miscarriage_end_date" class="ps-4">Miscarriage End Date:<span class="requiredClass">*</span></label>
                                </div>
                                <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                    <input type="date" class="form-control @error('miscarriage_leave_sanctioned_date') is-invalid @enderror" 
                                        id="miscarriage_leave_sanctioned_date" name="miscarriage_leave_sanctioned_date" 
                                        value="{{ old('miscarriage_leave_sanctioned_date', $maternity->miscarriage_leave_sanctioned_date ?? '') }}">
                                    <label for="miscarriage_leave_sanctioned_date" class="ps-4">Miscarriage Leave Sanctioned Date</label>
                                    @error('miscarriage_leave_sanctioned_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Miscarriage Leave Rejected Date -->
                                <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                    <input type="date" class="form-control @error('miscarriage_leave_rejected_date') is-invalid @enderror" 
                                        id="miscarriage_leave_rejected_date" name="miscarriage_leave_rejected_date" 
                                        value="{{ old('miscarriage_leave_rejected_date', $maternity->miscarriage_leave_rejected_date ?? '') }}">
                                    <label for="miscarriage_leave_rejected_date" class="ps-4">Miscarriage Leave Rejected Date</label>
                                    @error('miscarriage_leave_rejected_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Miscarriage Leave Compensation Paid -->
                                <div class="form-floating col-md-4 mt-3">
                                    <input type="text" class="form-control @error('miscarriage_leave_compensation_paid') is-invalid @enderror" 
                                        id="miscarriage_leave_compensation_paid" name="miscarriage_leave_compensation_paid" 
                                        value="{{ old('miscarriage_leave_compensation_paid', $maternity->miscarriage_leave_compensation_paid ?? '') }}" placeholder=" " required>
                                    <label for="miscarriage_leave_compensation_paid" class="ps-4">Miscarriage Leave Compensation Paid</label>
                                    @error('miscarriage_leave_compensation_paid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Illness Taken -->
                                <div class="form-floating col-md-4 mt-3">
                                    <select class="form-control" id="illness_taken" name="illness_taken" required>
                                        <option value="">Select</option>
                                        <option value="yes" {{ old('illness_taken', $maternity->illness_taken ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('illness_taken', $maternity->illness_taken ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    <label for="illness_taken"  class="ps-4">Did Take Illness?<span class="requiredClass">*</span></label>
                                </div>

                                <!-- Illness Date Fields -->
                                <div class="form-floating col-md-4 mt-3" id="illness_dates">
                                    <input type="text" class="form-control flatpickr-input @error('illness_start_date') is-invalid @enderror" 
                                        id="illness_start_date" name="illness_start_date" placeholder="Select Illness Start Date"
                                        value="{{ old('illness_start_date', $maternity->illness_start_date ?? '') }}">
                                    <label for="illness_start_date" class="ps-4">Illness Start Date:<span class="requiredClass">*</span></label>
                                </div>

                                <div class="form-floating col-md-4 mt-3" id="illness_end_dates" style="display: none;">
                                    <input type="text" class="form-control flatpickr-input @error('illness_end_date') is-invalid @enderror" 
                                        id="illness_end_date" name="illness_end_date" placeholder="Illness End Date"
                                        value="{{ old('illness_end_date', $maternity->illness_end_date ?? '') }}" readonly>
                                    <label for="illness_end_date" class="ps-4">Illness End Date:<span class="requiredClass">*</span></label>
                                </div>
                                <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                    <input type="date" class="form-control @error('illness_leave_sanctioned_date') is-invalid @enderror" 
                                        id="illness_leave_sanctioned_date" name="illness_leave_sanctioned_date" 
                                        value="{{ old('illness_leave_sanctioned_date', $maternity->illness_leave_sanctioned_date ?? '') }}">
                                    <label for="illness_leave_sanctioned_date" class="ps-4">Illness Leave Sanctioned Date</label>
                                    @error('illness_leave_sanctioned_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Illness Leave Rejected Date -->
                                <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                    <input type="date" class="form-control @error('illness_leave_rejected_date') is-invalid @enderror" 
                                        id="illness_leave_rejected_date" name="illness_leave_rejected_date" 
                                        value="{{ old('illness_leave_rejected_date', $maternity->illness_leave_rejected_date ?? '') }}">
                                    <label for="illness_leave_rejected_date" class="ps-4">Illness Leave Rejected Date</label>
                                    @error('illness_leave_rejected_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Miscarriage Leave Compensation Paid -->

                                <!-- Illness Leave Compensation Paid -->
                                <div class="form-floating col-md-4 mt-3">
                                    <input type="text" class="form-control @error('illness_leave_compensation_paid') is-invalid @enderror" 
                                        id="illness_leave_compensation_paid" name="illness_leave_compensation_paid" 
                                        value="{{ old('illness_leave_compensation_paid', $maternity->illness_leave_compensation_paid ?? '') }}" placeholder=" " required>
                                    <label for="illness_leave_compensation_paid" class="ps-4">Illness Leave Compensation Paid</label>
                                    @error('illness_leave_compensation_paid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <!-- Leave Sanctioned Date -->

                                <!-- Miscarriage Leave Sanctioned Date -->
                               

                              

                                <!-- Confinement Leave Compensation Paid -->
                              

                                

                                <br>
                                <br>
                                <br>
                                <br>
                                <!-- Submit and Cancel buttons -->
                                <div class="form-group col-md-12 text-center">
                                    <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                    <a href="{{ route('maternity-form.index') }}" class="btn btn-danger mx-2">Cancel</a>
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
<style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>
<script src="{{ asset('assets/js/maternity.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Other HTML code -->
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
<script src="{{ asset('assets/js/payroll.js') }}"></script>


<script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($maternity) ? $maternity->company_id : '',));
let selectedEntityId = @json(old('entity', isset($maternity) ? $maternity->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($maternity) ? $maternity->branch_entity_id : ''));


</script>
    
    
    @include('company.select_company_details')

<!-- Link to the custom JS for the maternity date picker -->
<script src="../assets/js/maternity_datepicker.js"></script>

<!-- Include Flatpickr JS -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Flatpickr for all input fields with the class 'flatpickr-input'
        document.querySelectorAll('.flatpickr-input').forEach(function (element) {
            flatpickr(element, {
                dateFormat: "Y-m-d", // Display format: day/month/year
                allowInput: true,   // Allow manual input
                disableMobile: true // Disable mobile-specific Flatpickr UI
            });
        });
    });
    
</script>
<!-- <script>
document.addEventListener("DOMContentLoaded", function() {
    function toggleFields(select, fields, endDateFields) {
        // Hide the date fields initially if no option is selected
        if (select.value === '') {
            fields.style.display = 'none';
            endDateFields.style.display = 'none';
            fields.querySelectorAll('input').forEach(input => input.removeAttribute('required'));
            endDateFields.querySelectorAll('input').forEach(input => input.removeAttribute('required'));
        } else if (select.value === 'yes') {
            fields.style.display = 'block';
            endDateFields.style.display = 'block';
            fields.querySelectorAll('input').forEach(input => input.setAttribute('required', 'required'));
            endDateFields.querySelectorAll('input').forEach(input => input.setAttribute('required', 'required'));
        } else {
            fields.style.display = 'none';
            endDateFields.style.display = 'none';
            fields.querySelectorAll('input').forEach(input => input.removeAttribute('required'));
            endDateFields.querySelectorAll('input').forEach(input => input.removeAttribute('required'));
        }
    }

    let confinementSelect = document.getElementById('confinement_taken');
    let confinementDates = document.getElementById('confinement_dates');
    let confinementEndDates = document.getElementById('confinement_end_dates');

    let miscarriageSelect = document.getElementById('miscarriage_taken');
    let miscarriageDates = document.getElementById('miscarriage_dates');
    let miscarriageEndDates = document.getElementById('miscarriage_end_dates');

    let illnessSelect = document.getElementById('illness_taken');
    let illnessDates = document.getElementById('illness_dates');
    let illnessEndDates = document.getElementById('illness_end_dates');

    // Run on page load to check pre-selected values
    toggleFields(confinementSelect, confinementDates, confinementEndDates);
    toggleFields(miscarriageSelect, miscarriageDates, miscarriageEndDates);
    toggleFields(illnessSelect, illnessDates, illnessEndDates);

    // Listen for changes to toggle the visibility of start and end date fields
    confinementSelect.addEventListener('change', function() {
        toggleFields(confinementSelect, confinementDates, confinementEndDates);
    });

    miscarriageSelect.addEventListener('change', function() {
        toggleFields(miscarriageSelect, miscarriageDates, miscarriageEndDates);
    });

    illnessSelect.addEventListener('change', function() {
        toggleFields(illnessSelect, illnessDates, illnessEndDates);
    });
});


<script> -->

    <script>
        document.addEventListener("DOMContentLoaded", function() {
    function toggleFields(select, fieldGroups) {
        if (select.value === 'yes') {
            fieldGroups.forEach(field => {
                field.style.display = 'block';
                field.querySelectorAll('input').forEach(input => input.setAttribute('required', 'required'));
            });
        } else {
            fieldGroups.forEach(field => {
                field.style.display = 'none';
                field.querySelectorAll('input').forEach(input => input.removeAttribute('required'));
            });
        }
    }

    let confinementSelect = document.getElementById('confinement_taken');
    let confinementFields = [
        document.getElementById('confinement_dates'),
        document.getElementById('confinement_end_dates'),
        document.getElementById('confinement_leave_sanctioned_date').closest('.form-floating'),
        document.getElementById('confinement_leave_rejected_date').closest('.form-floating'),
        document.getElementById('confinement_leave_compensation_paid').closest('.form-floating')
    ];

    // Run on page load
    toggleFields(confinementSelect, confinementFields);

    // Listen for changes
    confinementSelect.addEventListener('change', function() {
        toggleFields(confinementSelect, confinementFields);
    });
});
document.addEventListener("DOMContentLoaded", function() {
    function toggleFields(select, fieldGroups) {
        if (select.value === 'yes') {
            fieldGroups.forEach(field => {
                field.style.display = 'block';
                field.querySelectorAll('input').forEach(input => input.setAttribute('required', 'required'));
            });
        } else {
            fieldGroups.forEach(field => {
                field.style.display = 'none';
                field.querySelectorAll('input').forEach(input => input.removeAttribute('required'));
            });
        }
    }

    // **Confinement Taken**
    let confinementSelect = document.getElementById('confinement_taken');
    let confinementFields = [
        document.getElementById('confinement_dates'),
        document.getElementById('confinement_end_dates'),
        document.getElementById('confinement_leave_sanctioned_date').closest('.form-floating'),
        document.getElementById('confinement_leave_rejected_date').closest('.form-floating'),
        document.getElementById('confinement_leave_compensation_paid').closest('.form-floating')
    ];

    // **Miscarriage Taken**
    let miscarriageSelect = document.getElementById('miscarriage_taken');
    let miscarriageFields = [
        document.getElementById('miscarriage_dates'),
        document.getElementById('miscarriage_end_dates'),
        document.getElementById('miscarriage_leave_sanctioned_date').closest('.form-floating'),
        document.getElementById('miscarriage_leave_rejected_date').closest('.form-floating'),
        document.getElementById('miscarriage_leave_compensation_paid').closest('.form-floating')
    ];

    // **Illness Taken**
    let illnessSelect = document.getElementById('illness_taken');
    let illnessFields = [
        document.getElementById('illness_dates'),
        document.getElementById('illness_end_dates'),
        document.getElementById('illness_leave_sanctioned_date').closest('.form-floating'),
        document.getElementById('illness_leave_rejected_date').closest('.form-floating'),
        document.getElementById('illness_leave_compensation_paid').closest('.form-floating')
    ];

    // **Run on page load to check pre-selected values**
    toggleFields(confinementSelect, confinementFields);
    toggleFields(miscarriageSelect, miscarriageFields);
    toggleFields(illnessSelect, illnessFields);

    // **Listen for changes**
    confinementSelect.addEventListener('change', function() {
        toggleFields(confinementSelect, confinementFields);
    });

    miscarriageSelect.addEventListener('change', function() {
        toggleFields(miscarriageSelect, miscarriageFields);
    });

    illnessSelect.addEventListener('change', function() {
        toggleFields(illnessSelect, illnessFields);
    });
});

    // Initialize Flatpickr on the date fields
   
      // Initialize Flatpickr on the date fields
      flatpickr("#miscarriage_leave_sanctioned_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });

    flatpickr("#miscarriage_leave_rejected_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });
    flatpickr("#confinement_leave_sanctioned_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });

    flatpickr("#confinement_leave_rejected_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });
    flatpickr("#illness_leave_sanctioned_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });

    flatpickr("#illness_leave_rejected_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });
</script>
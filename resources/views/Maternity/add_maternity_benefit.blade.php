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
                {{ isset($maternity) ? 'Edit Maternity' : 'Add Maternity' }}
            </h4>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <div class="new-user-info">
                <form id="leaveForm" action="{{ isset($maternity) ? route('maternity-form.storeOrUpdate', $maternity->maternity_id) : route('maternity-form.storeOrUpdate') }}" method="POST" novalidate>
                    @csrf
                    <meta name="csrf-token" content="{{ csrf_token() }}">

                    @if(isset($maternity))
                        <input type="hidden" name="id" value="{{ $maternity->maternity_id }}">
                    @endif

                    <!-- Your form fields for maternity go here -->

               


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
                                    <div class="form-floating col-md-4 mt-3">
                                        <select id="branch_code" name="branch_code" class="form-control @error('branch_code') is-invalid @enderror">
                                            <option value="">Select Branch Code</option>
                                            <option value="{{ old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($maternity->branch_code) ? $maternity->branch_code : '')) }}"
                                            {{ (old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($maternity->branch_code) ? $maternity->branch_code : '')) == (isset($maternity->branch_code) ? $maternity->branch_code : '')) ? 'selected' : '' }}>
                                            {{ isset($maternity->branch_code) ? $maternity->branch_code : 'Select Branch Code' }}
                                        </option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch_code" class="ps-4">Branch Code<span class="requiredClass">*</span></label>
                                        @error('branch_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                            <select id="employee_id" class="form-control" name="employee_id">
                                            <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->employee_personal_id) ? $maternity->employee_personal_idid : '')) }}"
                                                {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->employee_personal_id) ? $maternity->employee_personal_id : '')) == (isset($maternity->employee_personal_id) ? $maternity->employee_personal_id : '')) ? 'selected' : '' }}>
                                                {{ isset($maternity->employee_id) ? $maternity->employee_id : 'Select Employee' }}
                                            </option>
                                            </select>
                                    <label for="employee_id" class="ps-4">Employee ID<span class="requiredClass">*</span></label>
                                        </div>
                                        <!-- Maternity Start Date -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control flatpickr-input @error('maternity_start_date') is-invalid @enderror" 
                                                id="maternity_start_date" name="maternity_start_date" placeholder="Select Maternity Start Date" 
                                                value="{{ old('maternity_start_date', $maternity->maternity_start_date ?? '') }}" required>
                                            <label for="maternity_start_date" class="ps-4">Maternity Start Date<span class="requiredClass">*</span></label>
                                            @error('maternity_start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Maternity End Date -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control flatpickr-input @error('maternity_end_date') is-invalid @enderror" 
                                                id="maternity_end_date" name="maternity_end_date" placeholder="Maternity End Date" 
                                                value="{{ old('maternity_end_date', $maternity->maternity_end_date ?? '') }}" readonly required>
                                            <label for="maternity_end_date" class="ps-4">Maternity End Date<span class="requiredClass">*</span></label>
                                            @error('maternity_end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                                            <!-- Pre-Natal Confinement Date -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('pre_natal_confinement_date') is-invalid @enderror" 
                                                id="pre_natal_confinement_date" name="pre_natal_confinement_date" 
                                                value="{{ old('pre_natal_confinement_date', $maternity->pre_natal_confinement_date ?? '') }}">
                                            <label for="pre_natal_confinement_date" class="ps-4">Pre-Natal Confinement Date</label>
                                            @error('pre_natal_confinement_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Post-Natal Confinement Date -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('post_natal_confinement_date') is-invalid @enderror" 
                                                id="post_natal_confinement_date" name="post_natal_confinement_date" 
                                                value="{{ old('post_natal_confinement_date', $maternity->post_natal_confinement_date ?? '') }}">
                                            <label for="post_natal_confinement_date" class="ps-4">Post-Natal Confinement Date</label>
                                            @error('post_natal_confinement_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        



                                        @php
                                            $fields = [
                                                'discharge_date' => ' Hospital Discharge Date',
                                                'women_notice_date' => 'Women Gives Notice Date',
                                                'child_birth_date' => 'Child Birth Date',
                                                'proof_of_delivery_date' => 'Proof of Delivery Date',
                                                'proof_illness_date' => 'Proof of Illness Date',
                                                'maternity_benefit_paid_date' => 'Maternity Benefit Paid Date',
                                                'subsequent_payment_date' => 'Subsequent Payment Date',
                                                'bonus_date' => 'Bonus Date',
                                                'wages_paid_date' => 'Wages Paid Date',
                                                'leave_granted_date' => 'Wages Paid Leave Date',
                                                'pregnancy_proof_date' => 'Pregnancy Proof Date',
                                                'date_of_leave_granted' => 'Date of Leave Granted',
                                            ];
                                        @endphp

                                        @foreach ($fields as $field => $label)
                                            <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                                <input type="text" class="form-control flatpickr-input @error($field) is-invalid @enderror" 
                                                    id="{{ $field }}" name="{{ $field }}" placeholder="Select {{ $label }}" 
                                                    value="{{ old($field, $maternity->$field ?? '') }}" required>
                                                <label for="{{ $field }}" class="ps-4">{{ $label }}<span class="requiredClass"></span></label>
                                                @error($field)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endforeach

                                        <!-- Nominated Person Name -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('nominated_person_name') is-invalid @enderror" 
                                                id="nominated_person_name" name="nominated_person_name" placeholder="Enter Nominated Person Name"
                                                value="{{ old('nominated_person_name', $maternity->nominated_person_name ?? '') }}">
                                            <label for="nominated_person_name" class="ps-4">Nominated Person Name</label>
                                            @error('nominated_person_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('benefit_amount_paid') is-invalid @enderror"
                                                id="benefit_amount_paid" name="benefit_amount_paid" placeholder="Enter Benefit Amount Paid"
                                                value="{{ old('benefit_amount_paid', $maternity->benefit_amount_paid ?? '') }}">
                                            <label for="benefit_amount_paid" class="ps-4">Benefit Amount Paid</label>
                                            @error('benefit_amount_paid')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('subsequent_amount_paid') is-invalid @enderror"
                                                id="subsequent_amount_paid" name="subsequent_amount_paid" placeholder="Enter Subsequent Amount Paid"
                                                value="{{ old('subsequent_amount_paid', $maternity->subsequent_amount_paid ?? '') }}">
                                            <label for="subsequent_amount_paid" class="ps-4">Subsequent Amount Paid</label>
                                            @error('subsequent_amount_paid')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('bonus_paid') is-invalid @enderror"
                                                id="bonus_paid" name="bonus_paid" placeholder="Enter Bonus Paid"
                                                value="{{ old('bonus_paid', $maternity->bonus_paid ?? '') }}">
                                            <label for="bonus_paid" class="ps-4">Bonus Paid</label>
                                            @error('bonus_paid')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('wages_paid_sec_9') is-invalid @enderror"
                                                id="wages_paid_sec_9" name="wages_paid_sec_9" placeholder="Enter Wages Paid Sec 9"
                                                value="{{ old('wages_paid_sec_9', $maternity->wages_paid_sec_9 ?? '') }}">
                                            <label for="wages_paid_sec_9" class="ps-4">Wages Paid Sec 9</label>
                                            @error('wages_paid_sec_9')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('wages_paid_sec_10') is-invalid @enderror"
                                                id="wages_paid_sec_10" name="wages_paid_sec_10" placeholder="Enter Wages Paid Sec 10"
                                                value="{{ old('wages_paid_sec_10', $maternity->wages_paid_sec_10 ?? '') }}">
                                            <label for="wages_paid_sec_10" class="ps-4">Wages Paid Sec 10</label>
                                            @error('wages_paid_sec_10')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Is Women Died During Pregnancy? (Select Dropdown) -->
                                        <div class="form-floating col-md-4 mt-3">
                                            <select class="form-control" id="women_died" name="women_died" required>
                                                <option value="" disabled {{ !isset($maternity) && old('women_died') === null ? 'selected' : '' }}>Select</option>
                                                <option value="yes" {{ (isset($maternity) && $maternity->women_died === 'yes') || old('women_died') === 'yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="no" {{ old('women_died', isset($maternity) && $maternity->women_died === 'no' ? 'no' : null) === 'no' ? 'selected' : '' }}>No</option>
                                            </select>
                                            <label for="women_died" class="ps-4">Is Women Died During Pregnancy? <span class="requiredClass">*</span></label>
                                        </div>


                                       
                

                                        <!-- Join Benefit One Name -->
                                        <div class="form-floating col-md-4 mt-3 maternity-fields" style="margin-bottom: 15px; display: none;">
                                            <input type="text" class="form-control @error('join_benefit_one_name') is-invalid @enderror" 
                                                id="join_benefit_one_name" name="join_benefit_one_name" placeholder="Enter Join Benefit One Name"
                                                value="{{ old('join_benefit_one_name', $maternity->join_benefit_one_name ?? '') }}">
                                            <label for="join_benefit_one_name" class="ps-4">If Women Dies, Maternity Benefit Paid To</label>
                                            @error('join_benefit_one_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Join Benefit Two Name -->
                                        <div class="form-floating col-md-4 mt-3 maternity-fields" style="margin-bottom: 15px; display: none;">
                                            <input type="text" class="form-control @error('join_benefit_two_name') is-invalid @enderror" 
                                                id="join_benefit_two_name" name="join_benefit_two_name" placeholder="Enter Join Benefit Two Name"
                                                value="{{ old('join_benefit_two_name', $maternity->join_benefit_two_name ?? '') }}">
                                            <label for="join_benefit_two_name" class="ps-4">If Women Dies, Child Survives, Maternity Benefit Paid To</label>
                                            @error('join_benefit_two_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!-- Women Died Date -->
                                        <div class="form-floating col-md-4 mt-3 maternity-fields" style="margin-bottom: 15px; display: none;">
                                            <input type="date" class="form-control @error('women_died_date') is-invalid @enderror" 
                                                id="women_died_date" name="women_died_date" 
                                                value="{{ old('women_died_date', $maternity->women_died_date ?? '') }}" max="{{ date('Y-m-d') }}">
                                            <label for="women_died_date" class="ps-4">Women Died Date</label>
                                            @error('women_died_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>


                                        

                                        <!-- Maternity Remarks -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('maternity_remarks') is-invalid @enderror" 
                                                id="maternity_remarks" name="maternity_remarks" placeholder="Enter Maternity Remarks"
                                                value="{{ old('maternity_remarks', $maternity->maternity_remarks ?? '') }}">
                                            <label for="maternity_remarks" class="ps-4">Maternity Remarks</label>
                                            @error('maternity_remarks')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        

                                       
                                    </div>


                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="form-group col-md-12 text-center">
                                    <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                    <a href="{{ route('maternity-form.index') }}" class="btn btn-danger mx-2">Cancel</a>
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
.requiredClass{
    color: red;
}
</style>
<script src="{{ asset('assets/js/maternity.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<!-- jQuery & jQuery UI -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<!-- jQuery UI CSS -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Other HTML code -->
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
<script src="{{ asset('assets/js/payroll.js') }}"></script>
<script src="{{ asset('assets/js/branch-code.js') }}"></script>


<script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($maternity) ? $maternity->company_id : '',));
let selectedEntityId = @json(old('entity', isset($maternity) ? $maternity->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($maternity) ? $maternity->branch_entity_id : ''));


</script>
    
    
    @include('company.select_company_details')

<!-- Link to the custom JS for the maternity date picker -->
<!-- <script src="../assets/js/maternity_datepicker.js"></script> -->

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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Flatpickr for all input fields except maternity-specific fields
        document.querySelectorAll('.flatpickr-input:not(#maternity_start_date):not(#maternity_end_date)').forEach(function (element) {
            flatpickr(element, {
                dateFormat: "Y-m-d", // Display format: day/month/year
                allowInput: true,   // Allow manual input
                disableMobile: true // Disable mobile-specific Flatpickr UI
            });
        });

        // Initialize Flatpickr for maternity start and end dates with specific logic
        const startDatePicker = flatpickr("#maternity_start_date", {
            dateFormat: "Y-m-d", // Internal format
            altInput: true,      // Display alternative input
            altFormat: "F j, Y", // User-friendly display format
            allowInput: true,    // Allow manual input
            disableMobile: true, // Disable mobile-specific view
            minDate: "1900-01-01",
            onChange: function (selectedDates) {
                if (selectedDates.length === 1) {
                    const startDate = selectedDates[0];
                    const endDate = new Date(startDate);
                    endDate.setDate(endDate.getDate() + 182); // 26 weeks = 182 days

                    endDatePicker.setDate(endDate, true);
                    endDatePicker.set("maxDate", endDate);
                }
            }
        });

        const endDatePicker = flatpickr("#maternity_end_date", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "F j, Y",
            allowInput: true,
            disableMobile: true,
            minDate: "1900-01-01",
            maxDate: null
        });

        // Add event listeners for calendar icons
        document.getElementById("start-date-icon").addEventListener("click", function () {
            startDatePicker.open();
        });
        document.getElementById("end-date-icon").addEventListener("click", function () {
            endDatePicker.open();
        });
    });
    document.addEventListener('DOMContentLoaded', function () {
    const womenDiedSelect = document.getElementById('women_died');

    function toggleMaternityFields() {
        const showFields = womenDiedSelect.value === 'yes';
        document.querySelectorAll('.maternity-fields').forEach(field => {
            field.style.display = showFields ? 'block' : 'none';
        });
    }

    // Run the function on page load (for edit mode)
    toggleMaternityFields();

    // Add event listener to select dropdown
    womenDiedSelect.addEventListener('change', toggleMaternityFields);
});



</script>
<script>
    // Initialize Flatpickr on the date fields
    flatpickr("#pre_natal_confinement_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });

    flatpickr("#post_natal_confinement_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });
      // Initialize Flatpickr on the date fields
      flatpickr("#leave_sanctioned_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });

    flatpickr("#leave_rejected_date", {
        dateFormat: "Y-m-d", // Format for the date
        maxDate: "today", // Limit to today's date
    });
</script>

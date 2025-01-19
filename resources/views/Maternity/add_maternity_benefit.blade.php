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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Maternity" : "Add Maternity" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                        <form id="leaveForm" 
                            action="{{ isset($maternity) ? route('maternity-form.storeOrUpdate', $maternity->maternity_id) : route('maternity-form.storeOrUpdate') }}" 
                            method="POST" 
                            novalidate>
                            @csrf
                            <meta name="csrf-token" content="{{ csrf_token() }}">

                            @if(isset($maternity))
                                <input type="hidden" name="maternity_id" value="{{ $maternity->maternity_id }}">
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
                                    :oldName="old('company_id', $maternity->company_id ?? '')" 
                                    :preselect="old('company_id', $_GET['companySelect'] ?? $maternity->company_id ?? '')"   
                                />

                                <x-company_hierarchy_dropdown
                                    label="Entity Names"
                                    name="entitySelect"
                                    :options="[]" 
                                    valueKey="company_entity_id"
                                    displayKey="entity_name"
                                    defaultOption="Select Entity Name"
                                    :disabled="true"
                                    :oldName="old('company_entity_id', $maternity->company_entity_id ?? '')" 
                                    :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $maternity->company_entity_id ?? '')"  
                                />

                                <x-company_hierarchy_dropdown
                                    label="Branch Names"
                                    name="branchSelect"
                                    :options="[]"  
                                    valueKey="company_branch_id"
                                    displayKey="branch_name"
                                    defaultOption="Select Branch Name"
                                    :disabled="true"
                                    :oldName="old('company_branch_id', $maternity->company_branch_id ?? '')" 
                                    :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $maternity->company_branch_id ?? '')" 
                                />

                                <div class="form-group col-md-4">
                                        <label for="employee_id">Employee ID:</label>
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) == (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) ? 'selected' : '' }}>
                                            {{ isset($maternity->employee_id) ? $maternity->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                    </div>


                                                                            <div class="form-group col-md-4">
                                            <label for="maternity_start_date">Maternity Start Date <span class="requiredClass">*</span>:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-right-0" id="start-date-icon">
                                                        <i class="fas fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <input 
                                                    type="text" 
                                                    class="form-control flatpickr-input @error('maternity_start_date') is-invalid @enderror" 
                                                    id="maternity_start_date" 
                                                    name="maternity_start_date" 
                                                    placeholder="Select Maternity Start Date" 
                                                    value="{{ old('maternity_start_date', $maternity->maternity_start_date ?? '') }}" 
                                                    required>
                                            </div>

                                            @error('maternity_start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="maternity_end_date">Maternity End Date <span class="requiredClass">*</span>:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-right-0" id="end-date-icon">
                                                        <i class="fas fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <input 
                                                    type="text" 
                                                    class="form-control flatpickr-input @error('maternity_end_date') is-invalid @enderror" 
                                                    id="maternity_end_date" 
                                                    name="maternity_end_date" 
                                                    placeholder="Maternity End Date" 
                                                    value="{{ old('maternity_end_date', $maternity->maternity_end_date ?? '') }}" 
                                                    readonly 
                                                    required>
                                            </div>

                                            @error('maternity_end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>




                                                                                @php
                                            // Define fields for the form
                                            $fields = [
                                                'discharge_date' => 'Discharge Date',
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
                                            <div class="form-group col-md-4">
                                                <label for="{{ $field }}">{{ $label }} <span class="requiredClass">*</span>:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-white border-right-0" id="{{ $field }}-icon">
                                                            <i class="fas fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                    <input 
                                                        type="text" 
                                                        class="form-control flatpickr-input @error($field) is-invalid @enderror" 
                                                        id="{{ $field }}" 
                                                        name="{{ $field }}" 
                                                        placeholder="Select {{ $label }}" 
                                                        value="{{ old($field, $maternity->$field ?? '') }}" 
                                                        required>
                                                </div>

                                                @error($field)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endforeach


                                                                                                                        <!-- Nominated Person Name -->
                                                 <div class="form-group col-md-4">
                                            <label for="nominated_person_name">Nominated Person Name <:</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('nominated_person_name') is-invalid @enderror" 
                                                id="nominated_person_name" 
                                                name="nominated_person_name" 
                                                placeholder="Enter Nominated Person Name"
                                                value="{{ old('nominated_person_name', $maternity->nominated_person_name ?? '') }}">
                                            @error('nominated_person_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Join Benefit One Name -->
                                        <div class="form-group col-md-4">
                                            <label for="join_benefit_one_name"> If women Dies Maternity Benefit Paid To :</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('join_benefit_one_name') is-invalid @enderror" 
                                                id="join_benefit_one_name" 
                                                name="join_benefit_one_name" 
                                                placeholder="Enter Join Benefit One Name"
                                                value="{{ old('join_benefit_one_name', $maternity->join_benefit_one_name ?? '') }}">
                                            @error('join_benefit_one_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Maternity Remarks -->
                                        <div class="form-group col-md-4">
                                            <label for="maternity_remarks">Maternity Remarks :</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('maternity_remarks') is-invalid @enderror" 
                                                id="maternity_remarks" 
                                                name="maternity_remarks" 
                                                placeholder="Enter Maternity Remarks"
                                                value="{{ old('maternity_remarks', $maternity->maternity_remarks ?? '') }}">
                                            @error('maternity_remarks')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Join Benefit Two Name -->
                                        <div class="form-group col-md-4">
                                            <label for="join_benefit_two_name">If Child Survies Maternity Benefit Paid To:</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('join_benefit_two_name') is-invalid @enderror" 
                                                id="join_benefit_two_name" 
                                                name="join_benefit_two_name" 
                                                placeholder="Enter Join Benefit Two Name"
                                                value="{{ old('join_benefit_two_name', $maternity->join_benefit_two_name ?? '') }}">
                                            @error('join_benefit_two_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!-- Days of Not Employed -->
                                      

                                            
                                                                        
                                    

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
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
<script src="{{ asset('assets/js/maternity.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Other HTML code -->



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
</script>

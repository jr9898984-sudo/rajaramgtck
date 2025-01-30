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
                <form id="leaveForm" action="{{ isset($maternity) ? route('maternity-form.storeOrUpdate', $maternity->maternity_id) : route('maternity-form.storeOrUpdate') }}" method="POST" novalidate>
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
                                        <label for="entity" class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                <div class="form-floating col-md-4 mt-3">
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) == (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) ? 'selected' : '' }}>
                                            {{ isset($maternity->employee_id) ? $maternity->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                 <label for="employee_id" class="ps-4">Employee Id:</label>
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <select class="form-control @error('maternity_benefit_paid') is-invalid @enderror" id="maternity_benefit_paid" name="maternity_benefit_paid" required>
                                            <option value="">Select Maternity Paid</option>
                                            <option value="confinemnt" {{ (old('maternity_benefit_paid', $maternity->maternity_benefit_paid ?? '') == 'Confinement') ? 'selected' : '' }}>Confinement</option>
                                            <option value="miscarriage" {{ (old('maternity_benefit_paid', $maternity->maternity_benefit_paid ?? '') == 'Miscarriage') ? 'selected' : '' }}>Contract</option>
                                            <option value="illness" {{ (old('maternity_benefit_paid', $maternity->maternity_benefit_paid ?? '') == 'Illness') ? 'selected' : '' }}>Illness</option>
                                        </select>
                                        <label for="maternity_benefit_paid" class="ps-4"></label>
                                        @error('maternity_benefit_paid')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                        <!-- Maternity Start Date -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control flatpickr-input @error('maternity_paid_start_date') is-invalid @enderror" 
                                                id="maternity_paid_start_date" name="maternity_paid_start_date" placeholder="Select Maternity Start Date" 
                                                value="{{ old('maternity_paid_start_date', $maternity->maternity_paid_start_date ?? '') }}" required>
                                            <label for="maternity_paid_start_date" class="ps-4">Maternity paid Start Date<span class="requiredClass"></span></label>
                                            @error('maternity_paid_start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Maternity End Date -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control flatpickr-input @error('maternity_paid_end_date') is-invalid @enderror" 
                                                id="maternity_paid_end_date" name="maternity_paid_end_date" placeholder="Maternity End Date" 
                                                value="{{ old('maternity_paid_end_date', $maternity->maternity_paid_end_date ?? '') }}" readonly required>
                                            <label for="maternity_paid_end_date" class="ps-4">Maternity  Paid End Date<span class="requiredClass"></span></label>
                                            @error('maternity_paid_end_date')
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

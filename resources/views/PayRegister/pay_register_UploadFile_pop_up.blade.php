<!-- Modal for File Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Pay Register Upload File</h5>
                <button type="button" class="btn btn-dark" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- File upload form -->
                <form action="{{ url('pay-register') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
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
                            :oldName="old('company_id', $attendance->company_id ?? '')" 
                            :preselect="old('company_id', $_GET['companySelect'] ?? $attendance->company_id ?? '')"
                        />

                        <!-- Entity Names Dropdown -->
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

                        <!-- Branch Names Dropdown -->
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

                        <!-- Date Range Input -->
                        <div class="form-group col-md-6">
                            <label for="date_range">Select Date Range <span class="requiredClass">*</span>:</label>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control flatpickr-input @error('date_range') is-invalid @enderror" 
                                       id="date_range" 
                                       name="date_range" 
                                       placeholder="Select Date Range" 
                                       value="{{ old('date_range', $attendance->date_range ?? '') }}" 
                                       required>
                                <button class="input-group-text bg-white border-left-0" id="date-icon" type="button">
                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                </button>
                            </div>
                            @error('date_range')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Input -->
                        <div class="form-group col-md-6">
                            <label for="fileInput">Upload File:</label>
                            <input type="file" 
                                   name="file" 
                                   class="form-control @error('file') is-invalid @enderror" 
                                   id="fileInput" 
                                   required>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit and Download Buttons -->
                    <button type="submit" class="btn btn-primary mt-3">Upload</button>
                    <a href="{{ url('download-payreg-sample') }}" class="btn btn-danger mt-3" target="_blank">
                        Download Sample
                    </a>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script>
    // Initialize Flatpickr
    const flatpickrInstance = flatpickr("#date_range", {
        mode: "range", // Enable range selection
        dateFormat: "Y-m-d", // Set date format
        altInput: true, // Display alternative input
        locale: {
            firstDayOfWeek: 1 // Start week on Monday
        },
        allowInput: true, // Allow manual input
        disableMobile: true, // Disable mobile-specific view
        onChange: function(selectedDates) {
            // Check if two dates are selected
            if (selectedDates.length === 2) {
                const startDate = selectedDates[0];
                const endDate = selectedDates[1];
                const dayDifference = (endDate - startDate) / (1000 * 60 * 60 * 24);

                // If the range is less than 30 days
                if (dayDifference < 30) {
                    alert("The date range is too short. Please select a range of at least 30 days.");
                    flatpickrInstance.clear(); // Clear the invalid selection
                }

                // If the range exceeds 31 days
                else if (dayDifference > 31) {
                    alert("The date range cannot exceed 31 days. Please select a valid range.");
                    flatpickrInstance.clear(); // Clear the invalid selection
                }
            }
        }
    });

    // Open Flatpickr when clicking the calendar icon
    document.getElementById('date-icon').addEventListener('click', function() {
        flatpickrInstance.open();
    });

    // Form validation for file upload and date range
    document.getElementById("uploadForm").addEventListener("submit", function(event) {
        const dateRange = document.getElementById("date_range").value;
        const fileInput = document.getElementById("fileInput");
        const file = fileInput.files[0];

        // Validate if the date range is selected
        if (!dateRange || dateRange.split(' to ').length !== 2) {
            event.preventDefault();
            alert("Please select a valid date range.");
            return;
        }

        // Validate if a file is selected
        if (!file) {
            event.preventDefault();
            alert("Please upload a file.");
            fileInput.classList.add("is-invalid");
            return;
        }

        // Clear any previous validation errors
        fileInput.classList.remove("is-invalid");
    });
</script>

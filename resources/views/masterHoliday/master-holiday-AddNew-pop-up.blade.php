<!-- Modal for adding/editing holiday information -->
<div class="modal fade" id="addNewModal" tabindex="-1" aria-labelledby="addNewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNewModalLabel">Master Holidays Add New</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Add New Form -->
                <form id="addNewForm" action="{{ route('storeHolidays') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" id="holiday_id" name="holiday_id" value="">

                    <!-- State Selection and Holiday Name in the Same Row -->
                    <div class="form-row">
                        <!-- State Selection -->
                        <div class="form-floating col-md-6 mb-md-3">
                            <select class="form-control @error('state_id') is-invalid @enderror" id="state_id" name="state_id" required>
                                <option value="">Select State</option>
                                @foreach ($stateData as $state)
                                    <option value="{{ $state->id }}" 
                                        {{ old('state_id') == $state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            <label class="required" for="state_id">State<span class="requiredClass">*</span>:</label>
                            @error('state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Holiday Name -->
                        <div class="form-floating col-md-6 mb-md-3">
                            <input type="text" class="form-control @error('holiday_name') is-invalid @enderror"
                                   id="holiday_name" name="holiday_name" placeholder="Holiday Name" value="{{ old('holiday_name') }}" required>
                                   <label for="holiday_name">Holiday Name<span class="requiredClass">*</span>:</label>
                            @error('holiday_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-floating col-md-6 mb-md-3">
                            <input type="date" class="form-control @error('date') is-invalid @enderror"
                                   id="date" name="date" value="{{ old('date') }}" required>
                                   <label for="date">Holiday Date<span class="requiredClass">*</span>:</label>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    

                    <!-- Holiday Type and Date in the Same Row -->
                    
                        <!-- Holiday Type -->
                        <div class="form-floating col-md-6 mb-md-3">
                            <select class="form-control @error('holiday_type') is-invalid @enderror" id="holiday_type" name="holiday_type" required>
                                <option value="">Select Holiday Type</option>
                                <option value="National" {{ old('holiday_type') == 'National' ? 'selected' : '' }}>National</option>
                                <option value="Regional" {{ old('holiday_type') == 'Regional' ? 'selected' : '' }}>Regional</option>
                                <option value="Optional" {{ old('holiday_type') == 'Optional' ? 'selected' : '' }}>Optional</option>
                            </select>
                            <label for="holiday_type">Holiday Type<span class="requiredClass">*</span>:</label>

                            @error('holiday_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-floating col-md-6 mb-md-3" id="nfh_date_field" style="display: none;">
                            <input type="date" class="form-control" id="nfh_approved_date" name="nfh_approved_date" value="{{ old('nfh_approved_date') }}">
                            <label for="nfh_approved_date">NFH Approved Date:</label>
                        </div>
                        <!-- Date -->
                        
                    </div>

                  

                    <!-- Submit Button -->
                    <button type="submit" id = "saveButton" class="btn btn-primary">Save</button>
                </form>
            </div>

            <!-- Modal Footer with Cancel Button -->
            <div class="modal-footer">
            <a href="{{ url('master-holidays') }}">
                <button type="button" class="btn btn-danger">Cancel</button>
            </a>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('assets/js/block-code.js') }}"></script>

<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    // Simple form validation to ensure fields are validated before submission
    document.getElementById('addNewForm').addEventListener('submit', function(event) {
        var form = this;
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            form.classList.add('was-validated');
        }
    });

     document.addEventListener("DOMContentLoaded", function() {
        let holidayType = document.getElementById("holiday_type");
        let nfhDateField = document.getElementById("nfh_date_field");

        function toggleNfhDateField() {
            if (holidayType.value === "National") {
                nfhDateField.style.display = "block";
            } else {
                nfhDateField.style.display = "none";
            }
        }

        // Run on page load (in case of form repopulation)
        toggleNfhDateField();

        // Listen for dropdown changes
        holidayType.addEventListener("change", toggleNfhDateField);
    });
</script>

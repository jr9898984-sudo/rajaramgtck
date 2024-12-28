<!-- Modal for adding/editing holiday information -->
<div class="modal fade" id="addNewModal" tabindex="-1" role="dialog" aria-labelledby="addNewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNewModalLabel">Master Holidays Add New</h5>
                <button type="button" class="btn btn-dark" data-dismiss="modal">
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
                        <div class="form-group col-md-6">
                            <label class="required" for="state_id">State<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('state_id') is-invalid @enderror" id="state_id" name="state_id" required>
                                <option value="">Select State</option>
                                @foreach ($stateData as $state)
                                    <option value="{{ $state->id }}" 
                                        {{ old('state_id') == $state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Holiday Name -->
                        <div class="form-group col-md-6">
                            <label for="holiday_name">Holiday Name<span class="requiredClass">*</span>:</label>
                            <input type="text" class="form-control @error('holiday_name') is-invalid @enderror"
                                   id="holiday_name" name="holiday_name" placeholder="Holiday Name" value="{{ old('holiday_name') }}" required>
                            @error('holiday_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Holiday Type and Date in the Same Row -->
                    <div class="form-row">
                        <!-- Holiday Type -->
                        <div class="form-group col-md-6">
                            <label for="holiday_type">Holiday Type<span class="requiredClass">*</span>:</label>
                            <select class="form-control @error('holiday_type') is-invalid @enderror" id="holiday_type" name="holiday_type" required>
                                <option value="">Select Holiday Type</option>
                                <option value="National" {{ old('holiday_type') == 'National' ? 'selected' : '' }}>National</option>
                                <option value="Regional" {{ old('holiday_type') == 'Regional' ? 'selected' : '' }}>Regional</option>
                                <option value="Optional" {{ old('holiday_type') == 'Optional' ? 'selected' : '' }}>Optional</option>
                            </select>
                            @error('holiday_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Date -->
                        <div class="form-group col-md-6">
                            <label for="date">Date<span class="requiredClass">*</span>:</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror"
                                   id="date" name="date" value="{{ old('date') }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                  

                    <!-- Submit Button -->
                    <button type="submit" id = "saveButton" class="btn btn-primary">Save</button>
                </form>
            </div>

            <!-- Modal Footer with Cancel Button -->
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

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
</script>

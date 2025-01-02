<!-- Modal for Adding/Editing Address -->
<div class="modal fade" id="editAddressModal" tabindex="-1" role="dialog" aria-labelledby="editAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title modal-lg" id="editAddressModalLabel">{{ isset($address_data['address_id']) ? 'Edit Address' : 'Add Address' }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addressForm" method="POST" action="{{ isset($address_data['address_id']) ? route('storeAddress', $address_data['address_id']) : route('storeAddress') }}" novalidate>
                @csrf
                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                <input type="hidden" name="emp_personal_details_id" value="{{ isset($personal_data['emp_per_id']) ? $personal_data['emp_per_id'] : '' }}">

                <div class="modal-body">
                    <!-- Present Address -->
                    <h5>Current Address</h5>
                    <div class="form-row">
                        <!-- Street Address -->
                        <div class="form-group col-md-6">
                            <label for="current_address_line1">Street Address<span class="requiredClass">*</span></label>
                            <input 
                                type="text" 
                                class="form-control @error('current_address.line1') is-invalid @enderror" 
                                id="current_address_line1" 
                                name="current_address_line1" 
                                placeholder="Enter Street Address" 
                                value="{{ old('current_address.line1', $address_data->current_address_line1 ?? '') }}" 
                                required
                            />
                            @error('current_address.line1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country -->
                        <div class="form-group col-md-6">
                            <label for="current_country">Country<span class="requiredClass">*</span></label>
                            <select class="form-control @error('current_address.country') is-invalid @enderror" id="current_country" name="current_country" required>
                                <option value="">Select Country</option>
                                @foreach ($nationalities as $nationality)
                                    <option value="{{ $nationality->nationality_name }}"
                                        {{ old('current_address.country', $address_data->current_country ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                        {{ $nationality->nationality_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('current_address.country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pincode -->
                        <div class="form-group col-md-4">
                            <label class="required" for="current_zip_code">Postal Code<span class="requiredClass">*</span>:</label>
                            <input
                                type="text"
                                class="form-control @error('current_zip_code') is-invalid @enderror"
                                id="current_zip_code"
                                name="current_zip_code"
                                value="{{ old('current_zip_code', $address_data->current_zip_code ?? '') }}"
                                maxlength="6"
                                placeholder="Enter 6-digit Pincode">
                            @error('current_zip_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                      
                        <x-company_hierarchy_dropdown
                            label="State"
                            name="StatutoryStateSelectCurrent"
                            :options="[]"
                            valueKey="current_state"
                            displayKey="state_name"
                            defaultOption="Select State Name"
                            colSize="4"
                            :disabled="true"
                            :oldName="old('current_state', isset($address_data) ? $address_data->current_state : '')"
                        />

                      
                        <x-company_hierarchy_dropdown
                            label="City"
                            name="StatutoryCitySelectCurrent"
                            :options="[]"
                            valueKey="current_city"
                            displayKey="city_name"
                            defaultOption="Select City Name"
                            colSize="4"
                            :disabled="true"
                            :oldName="old('current_city', isset($address_data) ? $address_data->current_city : '')"
                        />

                    </div>

                    <!-- Checkbox for Same Address -->
                    <div class="form-group">
                        <input type="checkbox" id="copyAddress" name="copyAddress">
                        <label for="copyAddress">Same as Current Address</label>
                    </div>

                    <!-- Permanent Address -->
                    <h5 class="mt-4">Permanent Address</h5>
                    <div class="form-row">
                        <!-- Street Address -->
                        <div class="form-group col-md-6">
                            <label for="permanent_address_line1">Street Address<span class="requiredClass">*</span></label>
                            <input 
                                type="text" 
                                class="form-control @error('permanent_address.line1') is-invalid @enderror" 
                                id="permanent_address_line1" 
                                name="permanent_address_line1" 
                                placeholder="Enter Street Address" 
                                value="{{ old('permanent_address.line1', $address_data->permanent_address_line1 ?? '') }}" 
                                required 
                            />
                            @error('permanent_address.line1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country -->
                        <div class="form-group col-md-6">
                            <label for="permanent_country">Permanent Country<span class="requiredClass">*</span></label>
                            <select class="form-control @error('permanent_address.country') is-invalid @enderror" id="permanent_country" name="permanent_country" required>
                                <option value="">Select Country</option>
                                @foreach ($nationalities as $nationality)
                                    <option value="{{ $nationality->nationality_name }}"
                                        {{ old('permanent_address.country', $address_data->permanent_country ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                        {{ $nationality->nationality_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanent_address.country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pincode -->
                        <div class="form-group col-md-4">
                            <label class="required" for="permanent_zip_code">Postal Code<span class="requiredClass">*</span>:</label>
                            <input
                                type="text"
                                class="form-control @error('permanent_zip_code') is-invalid @enderror"
                                id="permanent_zip_code"
                                name="permanent_zip_code"
                                value="{{ old('permanent_zip_code', $address_data->permanent_zip_code ?? '') }}"
                                maxlength="6"
                                placeholder="Enter 6-digit Pincode">
                            @error('permanent_zip_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- State -->
                        <x-company_hierarchy_dropdown
                            label="State"
                            name="StatutoryStateSelectPermanent"
                            :options="[]"
                            valueKey="permanent_state"
                            displayKey="permanent_state"
                            defaultOption="Select State Name"
                            colSize="4"
                            :disabled="true"
                            :oldName="old('permanent_state', isset($address_data) ? $address_data->permanent_state : '')"
                        />

                        <!-- City -->
                        <x-company_hierarchy_dropdown
                            label="City"
                            name="StatutoryCitySelectPermanent"
                            :options="[]"
                            valueKey="permanent_city"
                            displayKey="permanent_city"
                            defaultOption="Select City Name"
                            colSize="4"
                            :disabled="true"
                            :oldName="old('permanent_city', isset($address_data) ? $address_data->permanent_city : '')"
                        />

                    </div>
                 </div>

                <div class="form-group text-center">
                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitBtn">{{ isset($address_data['address_id']) ? 'Update Address' : 'Add Address' }}</button>
                    <button type="button" class="btn btn-danger mt-2" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
// For Current Address
$("#current_zip_code").on('input', function () {
    var pincode = $(this).val().trim();
    console.log(pincode);

    // Clear previous errors and reset dropdowns for current address
    $('#errorContainer').html('');
    resetDropdowns('current');

    if (pincode.length === 6 && !isNaN(pincode)) {
        $.ajax({
            url: `https://api.postalpincode.in/pincode/${pincode}`,
            type: "GET",
            success: function (data) {
                if (data[0].Status === "Success") {
                    var postOffices = data[0].PostOffice;

                    if (postOffices.length > 0) {
                        var state = postOffices[0].State;
                        var city = postOffices[0].District;

                        // Set state dropdown for current address if not already selected
                        if (!$("select[name='StatutoryStateSelectCurrent']").val()) {
                            $("select[name='StatutoryStateSelectCurrent']")
                                .append(`<option value="${state}" selected>${state}</option>`)
                                .prop('disabled', false);
                        }

                        // Set city dropdown for current address if not already selected
                        if (!$("select[name='StatutoryCitySelectCurrent']").val()) {
                            $("select[name='StatutoryCitySelectCurrent']")
                                .append(`<option value="${city}" selected>${city}</option>`)
                                .prop('disabled', false);
                        }
                    }
                } else {
                    showError("Invalid Pincode. Please try again.");
                }
            },
            error: function () {
                showError("Error retrieving data. Please try again.");
            }
        });
    } else {
        showError("Please enter a valid 6-digit Pincode.");
    }
});

// For Permanent Address
$("#permanent_zip_code").on('input', function () {
    var pincode = $(this).val().trim();
    console.log(pincode);

    // Clear previous errors and reset dropdowns for permanent address
    $('#errorContainer').html('');
    resetDropdowns('permanent');

    if (pincode.length === 6 && !isNaN(pincode)) {
        $.ajax({
            url: `https://api.postalpincode.in/pincode/${pincode}`,
            type: "GET",
            success: function (data) {
                if (data[0].Status === "Success") {
                    var postOffices = data[0].PostOffice;

                    if (postOffices.length > 0) {
                        var state = postOffices[0].State;
                        var city = postOffices[0].District;

                        // Set the state dropdown for permanent address if not already selected
                        var stateSelect = $("select[name='StatutoryStateSelectPermanent']");
                                               // Set state dropdown for permanent address if not already selected
                                               if (!stateSelect.val()) {
                            stateSelect
                                .append(`<option value="${state}" selected>${state}</option>`)
                                .prop('disabled', false);
                        }

                        // Set city dropdown for permanent address if not already selected
                        var citySelect = $("select[name='StatutoryCitySelectPermanent']");
                        if (!citySelect.val()) {
                            citySelect
                                .append(`<option value="${city}" selected>${city}</option>`)
                                .prop('disabled', false);
                        }
                    }
                } else {
                    showError("Invalid Pincode. Please try again.");
                }
            },
            error: function () {
                showError("Error retrieving data. Please try again.");
            }
        });
    } else {
        showError("Please enter a valid 6-digit Pincode.");
    }
});

// Function to reset dropdowns
function resetDropdowns(prefix) {
    $(`select[name='StatutoryStateSelect${prefix.charAt(0).toUpperCase() + prefix.slice(1)}']`).empty().prop('disabled', true);
    $(`select[name='StatutoryCitySelect${prefix.charAt(0).toUpperCase() + prefix.slice(1)}']`).empty().prop('disabled', true);
}

// Function to show errors
function showError(message) {
    $('#errorContainer').html(`<div class="alert alert-danger">${message}</div>`);
}

// Function to copy address from current to permanent when checkbox is checked
$("#copyAddress").change(function () {
    const isChecked = $(this).is(":checked");

    // Set or clear permanent address fields based on checkbox state
    const fields = [
        "country",
        "state",
        "city",
        "zip_code",
        "address_line1"
    ];

    fields.forEach(field => {
        const currentField = $("#current_" + field);
        const permanentField = $("#permanent_" + field);

        if (isChecked) {
            permanentField.val(currentField.val()).change(); // Trigger change to load dependent data if necessary
        } else {
            permanentField.val('').change(); // Clear and trigger change
        }
    });

    // Specifically handle state and city for the permanent address
    if (isChecked) {
        // Copy state and city from current to permanent address
        const currentState = $("select[name='StatutoryStateSelectCurrent']").val();
        const currentCity = $("select[name='StatutoryCitySelectCurrent']").val();

        $("select[name='StatutoryStateSelectPermanent']").val(currentState).change();
        $("select[name='StatutoryCitySelectPermanent']").val(currentCity).change();
    } else {
        // Reset state and city for permanent address when unchecking
        $("select[name='StatutoryStateSelectPermanent']").val('').change();
        $("select[name='StatutoryCitySelectPermanent']").val('').change();
    }
});
$(document).ready(function () {
    // Prefill current state and city
    if ("{{ isset($address_data->current_state) }}") {
        $("select[name='StatutoryStateSelectCurrent']")
            .append(`<option value="{{ $address_data->current_state }}" selected>{{ $address_data->current_state }}</option>`)
            .prop('disabled', false);
    }
    if ("{{ isset($address_data->current_city) }}") {
        $("select[name='StatutoryCitySelectCurrent']")
            .append(`<option value="{{ $address_data->current_city }}" selected>{{ $address_data->current_city }}</option>`)
            .prop('disabled', false);
    }

    // Prefill permanent state and city
    if ("{{ isset($address_data->permanent_state) }}") {
        $("select[name='StatutoryStateSelectPermanent']")
            .append(`<option value="{{ $address_data->permanent_state }}" selected>{{ $address_data->permanent_state }}</option>`)
            .prop('disabled', false);
    }
    if ("{{ isset($address_data->permanent_city) }}") {
        $("select[name='StatutoryCitySelectPermanent']")
            .append(`<option value="{{ $address_data->permanent_city }}" selected>{{ $address_data->permanent_city }}</option>`)
            .prop('disabled', false);
    }
});

</script>
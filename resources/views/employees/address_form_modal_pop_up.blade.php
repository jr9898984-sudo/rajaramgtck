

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
                            <textarea type="text" class="form-control @error('current_address.line1') is-invalid @enderror" id="current_address_line1" name="current_address_line1" placeholder="Enter Street Address" required>{{ old('current_address.line1', $address_data->current_address_line1 ?? '') }}
                            </textarea>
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
                                          <div class="form-group col-md-4">
                        <label class="required" for="pincode">Pin Code<span class="requiredClass">*</span>:</label>
                        <input
                            type="text"
                            class="form-control @error('pincode') is-invalid @enderror"
                            id="current_zip_code"
                            name="current_zip_code"
                            value="{{ old('pincode') ?? ($companyData->pincode ?? '') }}"
                            maxlength="6"
                            placeholder="Enter 6-digit Pincode"  
                            data-pre-selected="{{ old('current_zip_code') }}">
                        @error('pincode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-company_hierarchy_dropdown
                        label="State"
                        name="StatutoryStateSelect"
                        :options="[]"
                        valueKey="current_state"
                        displayKey="state_name"
                        defaultOption="Select State Name"
                        colSize="4"
                        :disabled="true"
                        :oldName="old('StatutoryStateSelect', isset($companyData) ? $companyData->current_state : '')"
                    />

                    <x-company_hierarchy_dropdown
                        label="City"
                        name="StatutoryCitySelect"
                        :options="[]"
                        valueKey="current_city"
                        displayKey="city_name"
                        defaultOption="Select City Name"
                        colSize="4"
                        :disabled="true"
                        :oldName="old('StatutoryCitySelect', isset($companyData) ? $companyData->current_city : '')"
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
                            <textarea type="text" class="form-control @error('permanent_address.line1') is-invalid @enderror" id="permanent_address_line1" name="permanent_address_line1" placeholder="Enter Street Address" rows="2" required>{{ old('permanent_address.line1', $address_data->permanent_address_line1 ?? '') }}
                            </textarea>
                            @error('permanent_address.line1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    
                        <!-- Country -->
                        <div class="form-group col-md-6">
                            <label for="permanent_country">Country<span class="requiredClass">*</span></label>
                            <select class="form-control @error('permanent_address.country') is-invalid @enderror" id="permanent_country" name="permanent_country" required>
                                <option value="">Select Country</option>
                                @foreach ($nationalities as $nationality)
                                    <option value="{{ $nationality->nationality_name }}"
                                        {{ old('permanent_country', $address_data->permanent_country ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                        {{ $nationality->nationality_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanent_address.country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> 
                        <div class="form-group col-md-4">
                        <label class="required" for="pincode">Pin Code<span class="requiredClass">*</span>:</label>
                        <input
                            type="text"
                            class="form-control @error('pincode') is-invalid @enderror"
                            id="permanent_zip_code"
                            name="permanent_zip_code"
                            value="{{ old('pincode') ?? ($companyData->pincode ?? '') }}"
                            maxlength="6"
                            placeholder="Enter 6-digit Pincode"  data-pre-selected="{{ old('permanent_zip_code') }}">
                        @error('current_zip_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-company_hierarchy_dropdown
                        label="State"
                        name="StatutoryStateSelect"
                        :options="[]"
                        valueKey="permanent_state"
                        displayKey="permanent_state"
                        defaultOption="Select State Name"
                        colSize="4"
                        :disabled="true"
                        :oldName="old('StatutoryStateSelect', isset($companyData) ? $companyData->permanent_state : '')"
                    />

                    <x-company_hierarchy_dropdown
                        label="City"
                        name="StatutoryCitySelect"
                        :options="[]"
                        valueKey="permanent_city"
                        displayKey="permanent_city"
                        defaultOption="Select City Name"
                        colSize="4"
                        :disabled="true"
                        :oldName="old('StatutoryCitySelect', isset($companyData) ? $companyData->permanent_city : '')"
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

<div id="errorContainer"></div>

<script>
  $("#current_zip_code").on('blur', function () {
    var pincode = $(this).val().trim();
    console.log(pincode);

    // Clear previous errors and reset dropdowns
    $('#errorContainer').html('');
    resetDropdowns();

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

                        // Set state dropdown if not already selected
                        if (!$("select[name='StatutoryStateSelect']").val()) {
                            $("select[name='StatutoryStateSelect']")
                                .append(`<option value="${state}" selected>${state}</option>`)
                                .prop('disabled', false);
                        }

                        // Set city dropdown if not already selected
                        if (!$("select[name='StatutoryCitySelect']").val()) {
                            $("select[name='StatutoryCitySelect']")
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

// Function to reset state and city dropdowns
function resetDropdowns() {
    $("select[name='StatutoryStateSelect']").empty().append('<option value="">Select State Name</option>').prop('disabled', true);
    $("select[name='StatutoryCitySelect']").empty().append('<option value="">Select City Name</option>').prop('disabled', true);
}

// Function to display errors
function showError(message) {
    $('#errorContainer').html(`<div class="error-message">${message}</div>`);
}

// Copy address logic for the checkbox
$('#copyAddress').on('change', function () {
    if ($(this).is(':checked')) {
        // Copy the current address values to permanent address
        $('#permanent_address_line1').val($('#current_address_line1').val());
        $('#permanent_country').val($('#current_country').val());
        $('#permanent_zip_code').val($('#current_zip_code').val());
        // Add any other fields as needed
    } else {
        // Clear the permanent address fields
        $('#permanent_address_line1').val('');
        $('#permanent_country').val('');
        $('#permanent_zip_code').val('');
    }
});
</script>





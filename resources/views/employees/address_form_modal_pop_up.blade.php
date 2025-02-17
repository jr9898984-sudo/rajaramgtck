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
                                                
                        <div class="form-row">
                            <!-- City Dropdown -->
                        

                            <!-- Street Address -->
                            <div class="form-floating col-md-6 mb-3">
                                <input 
                                    type="text" 
                                    class="form-control @error('current_address.line1') is-invalid @enderror" 
                                    id="current_address_line1" 
                                    name="current_address_line1" 
                                    placeholder="Enter Street Address" 
                                    value="{{ old('current_address.line1', $address_data->current_address_line1 ?? '') }}" 
                                    required
                                />
                                <label for="current_address_line1" class="ps-4">Street Address<span class="requiredClass">*</span>:</label>
                                @error('current_address.line1')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>



                            <!-- Country Dropdown -->
                            <div class="form-floating col-md-6 mb-3">
                                <select 
                                    class="form-control @error('current_address.country') is-invalid @enderror" 
                                    id="current_country" 
                                    name="current_country" 
                                    required
                                >
                                    <option value="">Select Country</option>
                                    @foreach ($nationalities as $nationality)
                                        <option value="{{ $nationality->nationality_name }} "
                                            {{ old('current_address.country', $address_data->current_country ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                            {{ $nationality->nationality_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="current_country" class="ps-4">Country<span class="requiredClass">*</span>:</label>
                                @error('current_address.country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            </div>
                            <!-- Placeholder for another field -->
                            <div class="form-floating col-md-6 mb-3">
                                @include('pincode.pincode')
                            </div>
                        </div>

                        <script src="../assets/js/pincode-apicall.js"></script>


                        <!-- Checkbox for Same Address -->
                        <div class="form-group">
                            <input type="checkbox" id="copyAddress" name="copyAddress">
                            <label for="copyAddress">Same as Current Address</label>
                        </div>

                        <!-- Permanent Address -->
                        <h5 class="mt-4">Permanent Address</h5>
                        <div class="form-row">
                            <!-- Permanent Street Address -->
                            <div class="form-row">
                            <!-- Permanent Street Address -->
                            <div class="form-floating col-md-6 mb-3">
                                <input 
                                    type="text" 
                                    class="form-control @error('permanent_address.line1') is-invalid @enderror" 
                                    id="permanent_address_line1" 
                                    name="permanent_address_line1" 
                                    placeholder="Enter Street Address" 
                                    value="{{ old('permanent_address.line1', $address_data->permanent_address_line1 ?? '') }}" 
                                    required 
                                />
                                <label for="permanent_address_line1" class="ps-4">Street Address<span class="requiredClass">*</span>:</label>
                                @error('permanent_address.line1')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Permanent Country -->
                            <div class="form-floating col-md-6 mb-3">
                                <select 
                                    class="form-control @error('permanent_address.country') is-invalid @enderror" 
                                    id="permanent_country" 
                                    name="permanent_country" 
                                    required
                                >
                                    <option value="">Select Country</option>
                                    @foreach ($nationalities as $nationality)
                                        <option value="{{ $nationality->nationality_name }} "
                                            {{ old('permanent_address.country', $address_data->permanent_country ?? '') == $nationality->nationality_name ? 'selected' : '' }}>
                                            {{ $nationality->nationality_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="permanent_country" class="ps-4">Permanent Country<span class="requiredClass">*</span>:</label>
                                @error('permanent_address.country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                            <!-- Pincode -->
                            <div class="form-floating col-md-6 mb-3">
                                @include('pincode.second_pincode')
                            </div>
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
</div>
<style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>
<!-- Trigger Modal Button -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<script>
    
document.addEventListener('DOMContentLoaded', function () {
    const copyAddressCheckbox = document.getElementById('copyAddress');
    const currentPincode = document.getElementById('pincode');
    const permanentPincode = document.getElementById('Secondpincode');
    const currentStateSelect = document.getElementById('StateSelect');
    const permanentStateSelect = document.getElementById('SecondStateSelect');
    const currentCitySelect = document.getElementById('CitySelect');
    const permanentCitySelect = document.getElementById('SecondCitySelect');
    const currentStreetAddress = document.getElementById('current_address_line1');
    const permanentStreetAddress = document.getElementById('permanent_address_line1');
    const currentCountrySelect = document.getElementById('current_country');
    const permanentCountrySelect = document.getElementById('permanent_country');

    // Function to copy address details from current to permanent address
    function copyAddressDetails() {
        // Copying street address and country
        permanentStreetAddress.value = currentStreetAddress.value;
        permanentCountrySelect.value = currentCountrySelect.value;
        
        permanentPincode.value = currentPincode.value;
        
        // Call AJAX to get state and city based on pincode
        $.ajax({
            url: `https://api.postalpincode.in/pincode/${currentPincode.value}`,
            type: "GET",
            success: function (data) {
                if (data[0].Status === "Success") {
                    var postOffices = data[0].PostOffice;

                    if (postOffices.length > 0) {
                        var state = postOffices[0].State;
                        var city = postOffices[0].District;

                        // Set state and city values for the permanent address
                        permanentStateSelect.value = state;
                        permanentCitySelect.value = city;
                    }
                } else {
                    // If pincode is invalid or no data, clear the fields
                    permanentStateSelect.value = '';
                    permanentCitySelect.value = '';
                }
            },
            error: function () {
                alert("Error fetching data. Please try again later.");
            }
        });
    }

    // Function to enable or disable the permanent address fields
    function togglePermanentAddressFields(enable) {
        permanentStateSelect.disabled = !enable;
        permanentCitySelect.disabled = !enable;
        permanentPincode.disabled = !enable;
        permanentStreetAddress.disabled = !enable;
        permanentCountrySelect.disabled = !enable;
    }

    // Event listener for checkbox to copy or reset permanent address fields
    copyAddressCheckbox.addEventListener('change', function () {
        if (this.checked) {
            copyAddressDetails(); // Copy current address details to permanent
            togglePermanentAddressFields(true); // Enable the fields
        } else {
            // Clear permanent address fields and disable them
            permanentPincode.value = '';
            permanentStateSelect.value = '';
            permanentCitySelect.value = '';
            permanentStreetAddress.value = '';
            permanentCountrySelect.value = '';
            togglePermanentAddressFields(false); // Disable the fields
        }
    });

    currentPincode.addEventListener('input', function () {
        if (copyAddressCheckbox.checked) {
            permanentPincode.value = this.value;
            copyAddressDetails(); // Call the function to update state and city based on pincode
        }
    });
});

</script>

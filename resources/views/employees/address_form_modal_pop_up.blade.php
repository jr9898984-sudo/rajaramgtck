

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

                        <!-- State -->
                        <div class="form-group col-md-6">
                            <label for="current_state">State<span class="requiredClass">*</span></label>
                            <select class="form-control @error('current_address.state') is-invalid @enderror" id="current_state" name="current_state" required>
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}"
                                        {{ old('current_address.state', $address_data->current_state ?? '') == $state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('current_address.state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- City -->
                        <div class="form-group col-md-6">
                            <label for="current_city">City<span class="requiredClass">*</span></label>
                            <select class="form-control @error('current_city') is-invalid @enderror" id="current_city" name="current_city" required>
                                <option value="">Select City</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}"
                                        {{ old('current_city', $address_data->current_city ?? '') == $city->id ? 'selected' : '' }}>
                                        {{ $city->city_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('current_city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <!-- Postal Code -->
                        <div class="form-group col-md-6">
                            <label for="current_zip_code">Postal Code<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control @error('current_address.zip_code') is-invalid @enderror" id="current_zip_code" name="current_zip_code" placeholder="Enter Postal Code" maxlength="6" minlength="6" pattern="[0-9]{6}" value="{{ old('current_address.zip_code', $address_data->current_zip_code?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            @error('current_address.zip_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Street Address -->
                        <div class="form-group col-md-6">
                            <label for="current_address_line1">Street Address<span class="requiredClass">*</span></label>
                            <textarea type="text" class="form-control @error('current_address.line1') is-invalid @enderror" id="current_address_line1" name="current_address_line1" placeholder="Enter Street Address" required>{{ old('current_address.line1', $address_data->current_address_line1 ?? '') }}
                            </textarea>
                            @error('current_address.line1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <!-- Checkbox for Same Address -->
                    <div class="form-group">
                        <input type="checkbox" id="copyAddress" name="copyAddress">
                        <label for="copyAddress">Same as Current Address</label>
                    </div>

                    <!-- Permanent Address -->
                    <h5 class="mt-4">Permanent Address</h5>
                    <div class="form-row">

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

                        <!-- State -->
                        <div class="form-group col-md-6">
                            <label for="permanent_state">State<span class="requiredClass">*</span></label>
                            <select class="form-control @error('permanent_address.state') is-invalid @enderror" id="permanent_state" name="permanent_state" required>
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}"
                                        {{ old('permanent_address.state', $address_data->permanent_state ?? '') == $state->state_name ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanent_address.state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- City -->
                        <div class="form-group col-md-6">
                            <label for="permanent_city">City<span class="requiredClass">*</span></label>
                            <select class="form-control @error('permanent_address.city') is-invalid @enderror" id="permanent_city" name="permanent_city" required>
                                <option value="">Select City</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}"
                                        {{ old('permanent_address.city', $address_data->permanent_city ?? '') == $city->city_name ? 'selected' : '' }}>
                                        {{ $city->city_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanent_address.city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Postal Code -->
                        <div class="form-group col-md-6">
                            <label for="permanent_zip_code">Postal Code<span class="requiredClass">*</span></label>
                            <input type="text" class="form-control @error('permanent_address.zip_code') is-invalid @enderror" id="permanent_zip_code" name="permanent_zip_code" placeholder="Enter Postal Code" maxlength="6" minlength="6" pattern="[0-9]{6}" value="{{ old('permanent_address.zip_code', $address_data->permanent_zip_code ?? '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            @error('permanent_address.zip_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Street Address -->
                        <div class="form-group col-md-6">
                            <label for="permanent_address_line1">Street Address<span class="requiredClass">*</span></label>
                            <textarea type="text" class="form-control @error('permanent_address.line1') is-invalid @enderror" id="permanent_address_line1" name="permanent_address_line1" placeholder="Enter Street Address" rows="2" required>{{ old('permanent_address.line1', $address_data->permanent_address_line1 ?? '') }}
                            </textarea>
                            @error('permanent_address.line1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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





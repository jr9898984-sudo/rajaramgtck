<div class="form-floating col-md-4 mb-3">
            <input
                type="text"
                class="form-control @error('Secondpincode') is-invalid @enderror"
                id="Secondpincode"
                name="Secondpincode"
                value="{{ old('Secondpincode') ?? ($companyData->Secondpincode ?? $address_data->permanent_zip_code ?? '') }}"
                maxlength="6"
                placeholder="Enter 6-digit Pincode"
                data-pre-selected="{{ old('Secondpincode') ?? ($companyData->Secondpincode ?? $address_data->permanent_zip_code ?? '') }}">
                <label class="required ps-4" for="Secondpincode">Pin Code<span class="requiredClass">*</span>:</label>
            @error('Secondpincode')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-floating col-md-4 mb-3">
        <select
            name="SecondStateSelect"
            id="SecondStateSelect"
            class="form-control"
            disabled>
            <option value="">Select State Name</option>
            @if(old('SecondStateSelect', isset($companyData) ? $companyData->entity_state_id : ''))
                <option value="{{ old('SecondStateSelect', $companyData->entity_state_id ?? '') }}" selected>
                    {{ old('SecondStateSelect', $companyData->state_name ?? '') }}
                </option>
            @endif
        </select>
        <label for="SecondStateSelect" class="required ps-4">State <span class="requiredClass">*</span></label>

    </div>

    <div class="form-floating col-md-4 mb-3">
        <select
            name="SecondCitySelect"
            id="SecondCitySelect"
            class="form-control"
            disabled>
            <option value="">Select City Name</option>
            @if(old('SecondCitySelect', isset($companyData) ? $companyData->entity_city_id : ''))
                <option value="{{ old('SecondCitySelect', $companyData->entity_city_id ?? '') }}" selected>
                    {{ old('SecondCitySelect', $companyData->city_name ?? '') }}
                </option>
            @endif
        </select>
        <label for="SecondCitySelect" class="required ps-4">City <span class="requiredClass">*</span></label>

    </div>


    <script src="../assets/js/pincode-apicall.js"></script>
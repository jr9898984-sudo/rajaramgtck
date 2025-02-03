    <div class="form-floating col-md-4 mb-3">
            <input
                type="text"
                class="form-control @error('pincode') is-invalid @enderror"
                id="pincode"
                name="pincode"
                value="{{ old('pincode') ?? ($companyData->pincode ?? $address_data->current_zip_code ?? '') }}"
                maxlength="6"
                placeholder="Enter 6-digit Pincode"
                data-pre-selected="{{ old('pincode') ?? ($companyData->pincode ?? $address_data->current_zip_code ?? '') }}">
                <label class="required ps-4" for="pincode">Pin Code<span class="requiredClass">*</span> :</label>
            @error('pincode')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

            <div class="form-floating col-md-4 mb-3">
        <select
            name="StateSelect"
            id="StateSelect"
            class="form-control"
            disabled>
            <option value="">Select State Name</option>
            @if(old('StateSelect', isset($companyData) ? $companyData->entity_state_id : ''))
                <option value="{{ old('StateSelect', $companyData->entity_state_id ?? '') }}" selected>
                    {{ old('StateName', $companyData->state_name ?? '') }}
                </option>
            @endif
        </select>
        <label for="StateSelect" class="required ps-4">State <span class="requiredClass">*</span></label>

    </div>

 <div class="form-floating col-md-4 mb-3">
        <select
            name="CitySelect"
            id="CitySelect"
            class="form-control"
            disabled>
            <option value="">Select City Name</option>
            @if(old('CitySelect', isset($companyData) ? $companyData->entity_city_id : ''))
                <option value="{{ old('CitySelect', $companyData->entity_city_id ?? '') }}" selected>
                    {{ old('CityName', $companyData->city_name ?? '') }}
                </option>
            @endif
        </select>
        <label for="CitySelect" class="required ps-4">City <span class="requiredClass">*</span></label>

    </div>


    <script src="../assets/js/pincode-apicall.js"></script>
    <style>
.requiredClass {
    color: red;
    font-weight: bold;
}
</style>
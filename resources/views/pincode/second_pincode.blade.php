<div class="form-floating col-md-4 mb-3">
<label class="required" for="Secondpincode">Pin Code<span class="requiredClass">*</span>:</label>
    <input
        type="text"
        class="form-control @error('Secondpincode') is-invalid @enderror"
        id="Secondpincode"
        name="Secondpincode"
        value="{{ old('Secondpincode') ?? $companyData->Secondpincode ?? $address_data->permanent_zip_code ?? '' }}"
        maxlength="6"
        placeholder="Enter 6-digit Pincode"
        data-pre-selected="{{ old('Secondpincode') ?? $companyData->Secondpincode ?? $address_data->permanent_zip_code ?? '' }}">
    @error('Secondpincode')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>



<div class="form-floating col-md-4 mb-3">

    <x-company_hierarchy_dropdown
        label="State"
        name="SecondStateSelect"
        :options="[]"
        valueKey="state_id"
        displayKey="state_name"
        defaultOption="Select State Name"
        :disabled="true"
        :oldName="old('SecondStateSelect', isset($companyData) ? $companyData->entity_state_id : '')"
    />
</div>
<div class="form-floating col-md-4 mb-3">

    <x-company_hierarchy_dropdown
        label="City"
        name="SecondCitySelect"
        :options="[]"
        valueKey="city_id"
        displayKey="city_name"
        defaultOption="Select City Name"
        colSize="4"
        :disabled="true"
        :oldName="old('SecondCitySelect', isset($companyData) ? $companyData->entity_city_id : '')"
    />
</div>
    <script src="../assets/js/pincode-apicall.js"></script>

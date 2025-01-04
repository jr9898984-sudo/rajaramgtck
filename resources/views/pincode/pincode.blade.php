<div class="form-group col-md-4">
    <label class="required" for="pincode">Pin Code<span class="requiredClass">*</span>:</label>
    <input
        type="text"
        class="form-control @error('pincode') is-invalid @enderror"
        id="pincode"
        name="pincode"
        value="{{ old('pincode') ?? ($companyData->pincode ?? $address_data->current_zip_code ?? '') }}"
        maxlength="6"
        placeholder="Enter 6-digit Pincode"
        data-pre-selected="{{ old('pincode') ?? ($companyData->pincode ?? $address_data->current_zip_code ?? '') }}">
    @error('pincode')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>



<!-- 
    <x-company_hierarchy_dropdown
        label="State"
        name="StateSelect"
        :options="[]"
        valueKey="state_id"
        displayKey="state_name"
        defaultOption="Select State Name"
        colSize="4"
        :disabled="true"
        :oldName="old('StateSelect', isset($companyData) ? $companyData->entity_state_id : '')"
         <x-slot:label>
        State <span class='requiredClass'>*</span>
    </x-slot:label>
    />
    <x-company_hierarchy_dropdown
        label="City"
        name="CitySelect"
        :options="[]"
        valueKey="city_id"
        displayKey="city_name"
        defaultOption="Select City Name"
        colSize="4"
        :disabled="true"
        :oldName="old('CitySelect', isset($companyData) ? $companyData->entity_city_id : '')"
    /> -->
            <x-company_hierarchy_dropdown
            name="StateSelect"
            :options="[]"
            valueKey="state_id"
            displayKey="state_name"
            defaultOption="Select State Name"
            colSize="4"
            :disabled="true"
            :oldName="old('StateSelect', isset($companyData) ? $companyData->entity_state_id : '')">
            <x-slot:label>
                State <span class='requiredClass'>*</span>
            </x-slot:label>
        </x-company_hierarchy_dropdown>

        <x-company_hierarchy_dropdown
            name="CitySelect"
            :options="[]"
            valueKey="city_id"
            displayKey="city_name"
            defaultOption="Select City Name"
            colSize="4"
            :disabled="true"
            :oldName="old('CitySelect', isset($companyData) ? $companyData->entity_city_id : '')">
            <x-slot:label>
                City <span class='requiredClass'>*</span>
            </x-slot:label>
        </x-company_hierarchy_dropdown>



    <script src="../assets/js/pincode-apicall.js"></script>

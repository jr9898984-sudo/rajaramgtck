<div class="form-floating col-md-4 mb-3">
    <input
        type="text"
        class="form-control @error('exppincode') is-invalid @enderror"
        id="exppincode"
        name="exppincode"
        maxlength="6"
        placeholder="Enter 6-digit Pincode"
        data-pre-selected="{{ old('exppincode') ?? ($companyData->exppincode ?? $exp_data['pincode'] ?? '') }}">
    <label class="required ps-4" for="exppincode">Pin Code<span class="requiredClass">*</span>:</label>
    @error('exppincode')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-floating col-md-4 mb-3">
    <select
        name="ExpStateSelect"
        id="ExpStateSelect"
        class="form-control"
        disabled>
        <option value="">Select State Name</option>
        @if(old('ExpStateSelect', isset($exp_data['state_id']) ? $exp_data['state_id'] : ''))
            <option value="{{ old('ExpStateSelect', $exp_data['state_id'] ?? '') }}" selected>
                {{ old('ExpStateSelect', $exp_data['state_name'] ?? '') }}
            </option>
        @endif
    </select>
    <label for="ExpStateSelect" class="required ps-4">State <span class="requiredClass">*</span></label>
</div>

<div class="form-floating col-md-4 mb-3">
    <select
        name="ExpCitySelect"
        id="ExpCitySelect"
        class="form-control"
        disabled>
        <option value="">Select City Name</option>
        @if(old('ExpCitySelect', isset($exp_data['city_id']) ? $exp_data['city_id'] : ''))
            <option value="{{ old('ExpCitySelect', $exp_data['city_id'] ?? '') }}" selected>
                {{ old('ExpCitySelect', $exp_data['city_name'] ?? '') }}
            </option>
        @endif
    </select>
    <label for="ExpCitySelect" class="required ps-4">City <span class="requiredClass">*</span></label>
</div>


    <script src="../assets/js/pincode-apicall.js"></script>

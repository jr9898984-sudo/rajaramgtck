<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-sm-12">
                <div class="card bg-secondary">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title text-white">{{isset($edit) ? "Edit Branch" : "Add New Branch"}}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{'/branch'}}" method="post">
                                <!-- CSRF Token -->
                                @csrf
                                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                                @if(isset($edit))
                                    <input type="hidden" name="branch_entity_id" value="{{ isset($branchData) ? $branchData->branch_entity_id : '' }}">
                                @endif

                                <div class="row">
                                    <!-- Company List -->
                                    <x-company_hierarchy_dropdown
                                        label="Group Names"
                                        name="companySelect"
                                        :options="$companies"
                                        valueKey="company_id"
                                        displayKey="company_name"
                                        defaultOption="Select Group Name"
                                        colSize="4"
                                        :oldName="old('company_id', isset($branchData) ? $branchData->company_id : '')"  
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Entity Names"
                                        name="entitySelect"
                                        :options="[]" 
                                        valueKey="company_entity_id"
                                        displayKey="entity_name"
                                        defaultOption="Select Entity Name"
                                        :disabled="true"
                                        :oldName="old('company_entity_id', isset($branchData) ? $branchData->company_entity_id : '')"  
                                    />

                                    <div class="form-group col-md-4">
                                        <label class="" for="location_code">Location Code<span class="requiredClass">*</span>:</label>
                                        <input type="text"
                                            class="form-control @error('location_code') is-invalid @enderror"
                                            id="location_code" name="location_code"
                                            value="{{ isset($branchData) ? $branchData->location_code : old('location_code')}}"
                                            placeholder="Location Code" maxlength="6" minlength="6" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        @error('location_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_name">Branch Name<span class="requiredClass">*</span>:</label>
                                        <input type="text"
                                            class="form-control @error('branch_name') is-invalid @enderror"
                                            id="branch_name" name="branch_name" placeholder="Branch Name"
                                            value="{{ isset($branchData) ? $branchData->branch_name : old('branch_name')}}">
                                            @error('branch_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_state_id">Branch State<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('branch_state_id') is-invalid @enderror"
                                            id="branch_state_id" name="branch_state_id">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state_id }}"
                                                    {{ (isset($branchData) && $branchData->branch_state_id == $state->state_id) || old('branch_state_id') == $state->state_id ? 'selected' : '' }}>
                                                    {{ $state->state_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('branch_state_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_city_id">Branch City<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('branch_city_id') is-invalid @enderror" id="branch_city_id" name="branch_city_id">
                                            <option value="">Select City</option>
                                            @foreach ($cities as $city)
                                            <option value="{{ $city->id }}" 
                                                    {{ isset($branchData) && $city->id == $branchData->branch_city_id ? 'selected' : '' }}>
                                                {{ $city->city_name }}
                                            </option>
                                        @endforeach
                                        </select>
                                        @error('branch_city_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Branch Address -->
                                    <div class="form-group col-md-4">
                                        <label class="" for="branch_address">Branch Address<span class="requiredClass">*</span>:</label>
                                        <input type="text"
                                            class="form-control @error('branch_address') is-invalid @enderror"
                                            id="branch_address" name="branch_address" placeholder="Branch Address"
                                            value="{{ isset($branchData) ? $branchData->branch_address : old('branch_address')}}">
                                            @error('branch_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="branch_category_id">Branch Category<span class="requiredClass">*</span>:</label>
                                        <select class="form-control @error('branch_category_id') is-invalid @enderror" id="branch_category_id" name="branch_category_id">
                                            <option value="">Select branch category</option>
                                            @foreach ($servicetype as $service_type)
                                                <option value="{{ $service_type->service_type_id }}"
                                                    {{ (old('branch_category_id', $branchData->branch_category_id ?? '') == $service_type->service_type_id ? 'selected' : '') }}>
                                                    {{ $service_type->service_type_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('branch_category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Commencement Date -->
                                    <div class="form-group col-md-4">
                                        <label for="commencement_date">Commencement Date<span class="requiredClass">*</span>:</label>
                                        <input type="date"
                                            class="form-control @error('commencement_date') is-invalid @enderror"
                                            id="commencement_date" name="commencement_date" placeholder="Commencement Date"
                                            value="{{ isset($branchData) ? $branchData->commencement_date : old('commencement_date')}}">
                                            @error('commencement_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Employee Name -->
                                   <!-- Employee Name -->
                                <div class="form-group col-md-4">
                                    <label class="required" for="emp_name"> Name of the Employer<span class="requiredClass">*</span>:</label>
                                    <input type="text" class="form-control @error('emp_name') is-invalid @enderror" id="emp_name" name="emp_name" placeholder="Employee Name" required value="{{ old('emp_name', isset($branchData) ? $branchData->emp_name : '') }}" />
                                    @error('emp_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Registration Number -->
                                <div class="form-group col-md-4">
                                    <label class="required" for="reg_no">Registration No<span class="requiredClass">*</span>:</label>
                                    <input type="text" class="form-control @error('reg_no') is-invalid @enderror" id="reg_no" name="reg_no" placeholder="Registration Number" required value="{{ old('reg_no', isset($branchData) ? $branchData->reg_no : '') }}" />
                                    @error('reg_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Mobile Number -->
                                <div class="form-group col-md-4">
                                    <label class="required" for="mobile_number"> Employer Mobile Number<span class="requiredClass">*</span>:</label>
                                    <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" minlength="10" maxlength="10" pattern="[0-9]{10}" required value="{{ old('mobile_number', isset($branchData) ? $branchData->mobile_number : '') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                    <div class="invalid-feedback">Please provide a valid 10-digit mobile number.</div>
                                </div>

                                <!-- Official Email ID -->
                                <div class="form-group col-md-4">
                                    <label class="required" for="Emp_mail">Employer Email <span class="requiredClass">*</span>:</label>
                                    <input type="email" class="form-control @error('Emp_mail') is-invalid @enderror" id="Emp_mail" name="Emp_mail" placeholder="Enter Official Email ID" required value="{{ old('Emp_mail', isset($branchData) ? $branchData->Emp_mail : '') }}" />
                                    <div class="invalid-feedback">Please provide a valid official email address.</div>
                                </div>

                                </div>

                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-dark" type="submit">{{ isset($edit) ? "Update" : "Save" }}</button>
                                    <a href="/branch"> <button type="button" class="btn btn-danger">Cancel</button></a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {

        @if (!isset($edit))
            $('#company_id').change();
            $('#branch_state').change();
        @endif

    });

    // Mobile Number Restriction
    document.getElementById("mobile_number").addEventListener("input", function(event) {
        const mobileNumber = event.target.value;

        // Allow only numeric input and ensure it's a 10-digit number
        if (mobileNumber.length > 10) {
            event.target.setCustomValidity("Mobile number should be exactly 10 digits");
        } else {
            event.target.setCustomValidity("");
        }
    });

    // Email Validation
    document.getElementById("Emp_mail").addEventListener("input", function(event) {
        const email = event.target.value;
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        // Check if the email matches the pattern
        if (!emailPattern.test(email)) {
            event.target.setCustomValidity("Please enter a valid email address");
        } else {
            event.target.setCustomValidity("");
        }
    });

</script>

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Card Container -->
            <div class="row justify-content-center">
                <div class="col-sm-12">
                    <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">
                                {{ isset($edit) ? 'Edit Group Details' : 'Add New Group Details' }}
                            </h4>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ route('companies.store') }}" method="post">
                                    @csrf

                                    <!-- Hidden Fields -->
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">
                                    <input type="hidden" id="company_id" name="company_id" value="{{ isset($companyData) ? $companyData->company_id : '0' }}">

                                    <!-- Row 1 -->
                                    <div class="row">
                                        <!-- Group Name -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text"
                                                class="form-control @error('company') is-invalid @enderror"
                                                id="company"
                                                name="company"
                                                placeholder="Group Name"
                                                value="{{ old('company', $companyData->company_name ?? '') }}">
                                            <label for="company" class="ps-4">Group Name <span class="requiredClass"></span></label>
                                            @error('company')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Group Short Name -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text"
                                                class="form-control @error('prefix') is-invalid @enderror"
                                                id="prefix"
                                                name="prefix"
                                                placeholder="WXYZ"
                                                minlength="4"
                                                maxlength="4"
                                                value="{{ old('prefix', isset($companyData) ? strtoupper($companyData->prefix) : '') }}"
                                                {{ isset($companyData) ? 'readonly' : '' }}>
                                            <label for="prefix" class="ps-4">Group Short Name : (WXYZ) <span class="requiredClass"></span></label>
                                            @error('prefix')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Registered Address -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="text"
                                                class="form-control @error('company_address') is-invalid @enderror"
                                                id="company_address"
                                                name="company_address"
                                                placeholder="Registered Address"
                                                value="{{ old('company_address', $companyData->company_address ?? '') }}">
                                            <label for="company_address" class="ps-4">Group Registered Address</label>
                                            @error('company_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                   <!-- Row 2 -->
                                   <div class="row">
                                <!-- Pin Code -->
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text"
                                        class="form-control @error('pincode') is-invalid @enderror"
                                        id="pincode"
                                        name="pincode"
                                        maxlength="6"
                                        placeholder="Enter 6-digit Pincode"
                                        value="{{ old('pincode', $companyData->pincode ?? '') }}"
                                        :preselect="old('pincode', $_GET['pincode'] ?? $companyData->pincode ?? '')">
                                    <label for="pincode" class="ps-4">Pincode</label>

                                    @error('pincode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- State Dropdown -->
                                <div class="form-floating col-md-4 mb-3">
                                    <x-company_hierarchy_dropdown
                                        name="StateSelect"
                                        :options="[]"
                                        valueKey="state_id"
                                        displayKey="state_name"
                                        defaultOption="Select State Name"
                                        :disabled="true"
                                        :oldName="old('StateSelect', $companyData->state_id ?? '')"
                                        :preselect="old('state_id', $_GET['state_id'] ?? $companyData->state_id ?? '')">
                                        <x-slot:label>
                                            State <span class="requiredClass">*</span>
                                        </x-slot:label>
                                    </x-company_hierarchy_dropdown>
                                </div>

                                <!-- City Dropdown -->
                                <div class="form-floating col-md-4 mb-3">
                                    <x-company_hierarchy_dropdown
                                        name="CitySelect"
                                        :options="[]"
                                        valueKey="city_id"
                                        displayKey="city_name"
                                        defaultOption="Select City Name"
                                        :disabled="false"
                                        :oldName="old('CitySelect', $companyData->city_id ?? '')"
                                        :preselect="old('city_id', $_GET['city_id'] ?? $companyData->city_id ?? '')">
                                        <x-slot:label>
                                            City <span class="requiredClass">*</span>
                                        </x-slot:label>
                                    </x-company_hierarchy_dropdown>
                                </div>
                            </div>


                                    <!-- Buttons -->
                                    <div class="form-group col-md-12 text-center">
                                        <button class="btn btn-primary bg-dark" type="submit">
                                            {{ isset($edit) ? 'Update' : 'Save' }}
                                        </button>
                                        <a href="{{ route('companies.index') }}" class="btn btn-danger">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- End Card Body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
 
<script src="{{ asset('assets/js/pincode-apicall.js') }}"></script>

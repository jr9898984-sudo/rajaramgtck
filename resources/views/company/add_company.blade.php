<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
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
                                <h4 class="card-title">
                                    {{ isset($edit) ? "Edit Group Deatils" : "Add New Group Deatils" }}
                                </h4>
                            </div>
                        </div>

                        <div class="card-body bg-primary">
                            <div class="new-user-info">
                                <form action="{{ '/companies' }}" method="post">
                                    <div class="row">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" name="user_id"
                                            value="{{ isset($userDetails) ? $userDetails->id : '0' }}">
                                        <input type="hidden" id="company_id" name="company_id"
                                            value="{{ isset($companyData) ? $companyData->company_id : '0' }}">

                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="form-group col-md-4 position-relative">
                                                    <label for="company">Group Name<span
                                                            class="requiredClass">*</span>:</label>
                                                    <input type="text"
                                                        class="form-control @error('company') is-invalid @enderror"
                                                        id="company" name="company" placeholder="Group Name"
                                                        value="{{ isset($companyData) ? $companyData->company_name : old('company') }}">
                                                    @error('company')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-group col-md-4 position-relative">
                                                    <label for="prefix">Group Short Name(Identifier)<span
                                                            class="requiredClass">*</span>:</label>
                                                    <input type="text" {{ isset($companyData) ? "readonly" : "" }}
                                                        minlength="4" maxlength="4"
                                                        class="form-control @error('prefix') is-invalid @enderror"
                                                        id="prefix" name="prefix" placeholder="WXYZ"
                                                        value="{{ isset($companyData) ? strtoupper($companyData->prefix) : strtoupper(old('prefix')) }}">
                                                    @error('prefix')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-group col-md-4 position-relative">
                                                    <label for="company_address">Group registered Address
                                                        <span class="requiredClass">*</span>:</label>
                                                    <input type="text"
                                                        class="form-control @error('company_address') is-invalid @enderror"
                                                        id="company_address" name="company_address"
                                                        placeholder="Registered Address"
                                                        value="{{ isset($companyData) ? $companyData->company_address : old('company_address') }}">
                                                    @error('company_address')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="required" for="pincode">Pin Code<span class="requiredClass">*</span>:</label>
                                                    <input
                                                        type="text"
                                                        class="form-control @error('pincode') is-invalid @enderror"
                                                        id="entity_pincode"
                                                        name="pincode"
                                                        value="{{ old('pincode') ?? ($companyData->pincode ?? '') }}"
                                                        maxlength="6"
                                                        placeholder="Enter 6-digit Pincode"  data-pre-selected="{{ old('pincode') }}">
                                                    @error('pincode')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>


                                               
                                                            <x-company_hierarchy_dropdown
                                                                label="State"
                                                                name="StatutoryStateSelect"
                                                                :options="[]"
                                                                valueKey="state_id"
                                                                displayKey="state_name"
                                                                defaultOption="Select State Name"
                                                                colSize="4"
                                                                :disabled="true"
                                                                :oldName="old('StatutoryStateSelect', isset($companyData) ? $companyData->entity_state_id : '')"
                                                            />
                                                            <x-company_hierarchy_dropdown
                                                                label="City"
                                                                name="StatutoryCitySelect"
                                                                :options="[]"
                                                                valueKey="city_id"
                                                                displayKey="city_name"
                                                                defaultOption="Select City Name"
                                                                colSize="4"
                                                                :disabled="true"
                                                                :oldName="old('StatutoryCitySelect', isset($companyData) ? $companyData->entity_city_id : '')"
                                                            />



                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 text-center">
                                        <button type="submit"
                                            class="btn btn-dark mt-2">{{ isset($edit) ? "Update" : "Save" }}</button>
                                        <a href="/companies"> <button type="button"
                                                class="btn btn-danger">Cancel</button></a>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Additional JavaScript can be added here if needed
</script>

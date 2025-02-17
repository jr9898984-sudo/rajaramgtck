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
                                {{ isset($branchData) ? 'Edit Branch ' : 'Add Branch' }}
                            </h4>
                        </div>
                    <div class="card-body ">
                        <div class="new-user-info">
                            <form action="{{ '/branch' }}" method="post">
                                <!-- CSRF Token -->
                                @csrf
                                <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">
                                @if(isset($edit))
                                    <input type="hidden" name="branch_entity_id" value="{{ isset($branchData) ? $branchData->branch_entity_id : '' }}">
                                @endif

                                <div class="row">
                                    <!-- Group Names Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4" >Group Name <span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity"  class="ps-4" >Entity Name<span class="requiredClass">*</span></label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Location Code -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control @error('location_code') is-invalid @enderror"
                                            id="location_code" name="location_code"
                                            value="{{ isset($branchData) ? $branchData->location_code : old('location_code') }}"
                                            placeholder="Location Code" maxlength="6" minlength="6" 
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        <label for="location_code"  class="ps-4">Location Code<span class="requiredClass">*</span></label>
                                        @error('location_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control @error('branch_name') is-invalid @enderror"
                                            id="branch_name" name="branch_name" placeholder="Branch Name"
                                            value="{{ isset($branchData) ? $branchData->branch_name : old('branch_name') }}">
                                        <label for="branch_name"  class="ps-4">Branch Name<span class="requiredClass">*</span></label>
                                        @error('branch_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                            <input type="text"
                                                class="form-control @error('branch_prefix') is-invalid @enderror"
                                                id="branch_prefix"
                                                name="branch_prefix"
                                                placeholder="WXYZ"
                                                minlength="4"
                                                maxlength="4"
                                                value="{{ old('prefix', isset($branchData) ? strtoupper($branchData->branch_prefix) : '') }}"
                                                {{ isset($branchData) ? 'readonly' : '' }}>
                                            <label for="branch_prefix" class="ps-4">Branch Short Name : (WXYZ) <span class="requiredClass">*</span></label>
                                            @error('branch_prefix')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('branch_manager') is-invalid @enderror" id="branch_manager" name="branch_manager" placeholder="Branch Manager" value="{{ old('branch_manager', isset($branchData) ? $branchData->branch_manager : '') }}">
                                        <label for="branch_manager"  class="ps-4">Name of Branch Manager <span class="requiredClass">*</span></label>
                                        @error('branch_manager')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Branch State -->
                                    <div class="form-floating col-md-4 mb-3 ">
                                        <select class="form-control @error('branch_state_id') is-invalid @enderror"
                                            id="branch_state_id" name="branch_state_id">
                                            <option value=""></option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state_id }}"
                                                    {{ (isset($branchData) && $branchData->branch_state_id == $state->state_id) || old('branch_state_id') == $state->state_id ? 'selected' : '' }}>
                                                    {{ $state->state_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="branch_state_id"   class="ps-4">Select Branch State <span class="requiredClass">*</span></label>
                                        @error('branch_state_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Branch City -->
                                    <div class="form-floating col-md-4 mb-3 ">
                                        <select class="form-control @error('branch_city_id') is-invalid @enderror" id="branch_city_id" name="branch_city_id">
                                            <option value="">Select Branch City</option>
                                            @foreach ($cities as $city)
                                                <option value="{{ $city->id }}" 
                                                    {{ isset($branchData) && $city->id == $branchData->branch_city_id ? 'selected' : '' }}>
                                                    {{ $city->city_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="branch_state_id"   class="ps-4">Select Branch City <span class="requiredClass">*</span></label>

                                        @error('branch_city_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Branch Address -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text"
                                            class="form-control @error('branch_address') is-invalid @enderror"
                                            id="branch_address" name="branch_address" placeholder="Branch Address"
                                            value="{{ isset($branchData) ? $branchData->branch_address : old('branch_address') }}">
                                        <label for="branch_address"  class="ps-4">Branch Address<span class="requiredClass">*</span></label>
                                        @error('branch_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Branch Category -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <select class="form-control @error('branch_category_id') is-invalid @enderror" id="branch_category_id" name="branch_category_id">
                                            <option value=""></option>
                                            @foreach ($servicetype as $service_type)
                                                <option value="{{ $service_type->service_type_id }}"
                                                    {{ old('branch_category_id', $branchData->branch_category_id ?? '') == $service_type->service_type_id ? 'selected' : '' }}>
                                                    {{ $service_type->service_type_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label  class="ps-4"></label>
                                        <label for="branch_category_id"   class="ps-4">Select Branch Category <span class="requiredClass">*</span></label>

                                        @error('branch_category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Commencement Date -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date"
                                            class="form-control @error('commencement_date') is-invalid @enderror"
                                            id="commencement_date" name="commencement_date"
                                            value="{{ isset($branchData) ? $branchData->commencement_date : old('commencement_date') }}">
                                        <label for="commencement_date"  class="ps-4">Commencement Date <span class="requiredClass">*</span></label>
                                        @error('commencement_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Employer Name -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('emp_name') is-invalid @enderror" id="emp_name" name="emp_name" placeholder="Employee Name" value="{{ old('emp_name', isset($branchData) ? $branchData->emp_name : '') }}">
                                        <label for="emp_name"  class="ps-4">Name of the Employer <span class="requiredClass">*</span></label>
                                        @error('emp_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Registration Number -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('reg_no') is-invalid @enderror" id="reg_no" name="reg_no" placeholder="Registration Number" value="{{ old('reg_no', isset($branchData) ? $branchData->reg_no : '') }}">
                                        <label for="reg_no"  class="ps-4">Registration No <span class="requiredClass">*</span></label>
                                        @error('reg_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('registration_date') is-invalid @enderror" id="registration_date" name="registration_date" placeholder="Registration Number" value="{{ old('registration_date', isset($branchData) ? $branchData->registration_date : '') }}">
                                        <label for="registration_date"  class="ps-4">Registration Date <span class="requiredClass">*</span></label>
                                        @error('registration_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Mobile Number -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" minlength="10" maxlength="10" pattern="[0-9]{10}" value="{{ old('mobile_number', isset($branchData) ? $branchData->mobile_number : '') }}">
                                        <label for="mobile_number"  class="ps-4">Mobile Number <span class="requiredClass">*</span></label>
                                        @error('mobile_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="email" class="form-control @error('Emp_mail') is-invalid @enderror" id="Emp_mail" name="Emp_mail" placeholder="Enter Email" value="{{ old('Emp_mail', isset($branchData) ? $branchData->Emp_mail : '') }}">
                                        <label for="Emp_mail"  class="ps-4">Email Address</label>
                                        @error('Emp_mail')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group col-md-12 text-center">
                                        <button class="btn btn-primary bg-dark" type="submit">
                                            {{ isset($edit) ? 'Update' : 'Save' }}
                                        </button>
                                        <a href="/branch" class="btn btn-danger">Cancel</a>
                                    </div>
                              

                            </form>
                        </div>
                    </div>
                </div>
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
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif
 <!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($branchData) ? $branchData->company_id : ''));
let selectedEntityId = @json(old('entity', isset($branchData) ? $branchData->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($branchData) ? $branchData->branch_entity_id : ''));


</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>
<script src="{{ asset('assets/js/block-code.js') }}"></script>

<script>
    // Example of populating entity dropdown based on group selected
    $(document).ready(function() {
        $('select[name="companySelect"]').on('change', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: '/get-company-entities/' + companyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        var entitySelect = $('select[name="entitySelect"]');
                        entitySelect.empty();
                        entitySelect.prop('disabled', false);
                        entitySelect.append('<option value="">Select Entity</option>');
                        $.each(data, function(key, value) {
                            entitySelect.append('<option value="' + value.company_entity_id + '">' + value.entity_name + '</option>');
                        });
                    }
                });
            } else {
                $('select[name="entitySelect"]').empty().prop('disabled', true);
            }
        });
    });
</script>

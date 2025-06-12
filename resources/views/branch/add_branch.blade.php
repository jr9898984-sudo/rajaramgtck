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
                            <form action="{{ '/branch' }}" method="post" enctype="multipart/form-data">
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

                                     <!-- Shops & Establishments (S&E) -->
                                     <div class="form-floating col-md-4 mb-3">
                                        <select class="form-control" id="se_registered" name="se_registered">
                                            <option value="">Select</option>
                                            <option value="Yes" {{ (isset($branchData) && $branchData->reg_no) || old('reg_no') ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ old('se_registered', isset($branchData) && !$branchData->reg_no ? 'No' : null) === 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                        <label for="se_registered" class="ps-4">Are you registered under S&E? <span class="requiredClass">*</span></label>
                                    </div>

                                    <!-- S&E Registration Number Field -->
                                    <div class="form-floating col-md-4 mb-3" id="se_number_field" style="display: none;">
                                        <input type="text" class="form-control @error('reg_no') is-invalid @enderror" id="reg_no" name="reg_no" placeholder="S&E Registration Number" value="{{ old('reg_no', isset($branchData) ? $branchData->reg_no : '') }}">
                                        <label for="reg_no" class="ps-4">S&E Registration Number <span class="requiredClass">*</span></label>
                                        @error('reg_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3" id="reg_date_field" style="display: none;">
                                        <input type="date" class="form-control @error('registration_date') is-invalid @enderror" id="registration_date" name="registration_date" placeholder="Registration Number" value="{{ old('registration_date', isset($branchData) ? $branchData->registration_date : '') }}">
                                        <label for="registration_date"  class="ps-4">S&E Registration Date <span class="requiredClass">*</span></label>
                                        @error('registration_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- S&E File Upload Field -->
                                    <div class="form-floating col-md-4 mb-3" id="se_file_field" style="display: {{ isset($branchData) && $branchData->se_registered === 'Yes' ? 'block' : (old('se_registered') === 'Yes' ? 'block' : 'none') }};">
                                        <input type="file" class="form-control @error('se_document') is-invalid @enderror" id="se_document" name="se_document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <div class="invalid-feedback">Please upload the document. <span class="requiredClass">*</span></div>
                                        @error('se_document')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    @if(isset($branchData) && !empty($branchData['reg_no']))
                                        <div class="form-floating col-md-4 mb-3" id="update_se_document_field">
                                            @if(!empty($branchData['se_doc_path']))
                                                <a href="{{ route('downloadBranchSe', ['registration_date' => $branchData['registration_date']]) }}" target="_blank">
                                                    <img class="form-control-image" src="{{ $se_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" 
                                                        alt="S&E Document" style="width: 80px; height: auto;">
                                                    <h6 class="mt-2">{{ 'S&E_' . $branchData['reg_no'] }}</h6>
                                                </a>
                                            @else
                                                <img class="form-control-image" src="{{ asset('assets/images/layouts/page-7/nofiles.png') }}" 
                                                    alt="No Document" style="width: 80px; height: auto;">
                                                <h6 class="mt-2">No Document</h6>
                                            @endif
                                        </div>
                                    @endif
                                   

                                    <!-- Labour Welfare Fund (LWF) -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <select class="form-control" id="lwf_registered" name="lwf_registered">
                                            <option value="">Select</option>
                                            <option value="Yes" {{ (isset($branchData) && $branchData->lwf_number) || old('lwf_number') ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ old('lwf_registered', isset($branchData) && !$branchData->lwf_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No </option>
                                        </select>
                                        <label for="lwf_registered" class="ps-4">Are you registered under LWF? <span class="requiredClass">*</span></label>
                                    </div>

                                    <!-- LWF Registration Number Field -->
                                    <div class="form-floating col-md-4 mb-3" id="lwf_number_field" style="display: none;">
                                        <input type="text" class="form-control" id="lwf_number" name="lwf_number" placeholder="LWF Registration Number" value="{{ isset($branchData) ? $branchData->lwf_number : old('lwf_number') }}">
                                        <label for="lwf_number" class="ps-4">LWF Registration Number</label>
                                    </div>

                                    <!-- LWF File Upload Field -->
                                    <div class="form-floating col-md-4 mb-3" id="lwf_file_field" style="display: {{ isset($branchData) && $branchData->lwf_registered === 'Yes' ? 'block' : (old('lwf_registered') === 'Yes' ? 'block' : 'none') }};">
                                        <input type="file" class="form-control @error('lwf_document') is-invalid @enderror" id="lwf_document" name="lwf_document">
                                        <div class="invalid-feedback">Please upload the document. <span class="requiredClass">*</span></div>
                                        @error('lwf_document')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    @if(isset($branchData) && !empty($branchData['lwf_number']))
                                        <div class="form-floating col-md-4 mb-3" id="update_lwf_document_field">
                                            @if(!empty($branchData['lwf_doc_path']))
                                                <a href="{{ route('downloadBranchLwf', ['lwf_number' => $branchData['lwf_number']]) }}" target="_blank">
                                                    <img class="form-control-image" src="{{ $lwf_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" 
                                                        alt="LWF Document" style="width: 80px; height: auto;">
                                                    <h6 class="mt-2">{{ 'LWF_' . $branchData['lwf_number'] }}</h6>
                                                </a>
                                            @else
                                                <img class="form-control-image" src="{{ asset('assets/images/layouts/page-7/nofiles.png') }}" 
                                                    alt="No Document" style="width: 80px; height: auto;">
                                                <h6 class="mt-2">No Document</h6>
                                            @endif
                                        </div>
                                    @endif
                                    

                                    <!-- Professional Tax (PT) -->
                                    <div class="form-floating col-md-4 mb-3">
                                    <select class="form-control" id="pt_registered" name="pt_registered">
                                        <option value="">Select</option>
                                        <option value="Yes" {{ (isset($branchData) && $branchData->pt_number) || old('pt_number') ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ old('pt_registered', isset($branchData) && !$branchData->pt_number ? 'No' : null) === 'No' ? 'selected' : '' }}>No </option>
                                    </select>
                                    <label for="pt_registered" class="ps-4">Are you registered under PT? <span class="requiredClass">*</span></label>
                                    </div>

                                    <!-- PT Registration Number Field -->
                                    <div class="form-floating col-md-4 mb-3" id="pt_number_field" style="display: none;">
                                    <input type="text" class="form-control" id="pt_number" name="pt_number" placeholder="PT Registration Number" value="{{ isset($branchData) ? $branchData->pt_number : old('pt_number') }}">
                                    <label for="pt_number" class="ps-4">PT Registration Number</label>
                                    </div>

                                    <!-- PT File Upload Field -->
                                    
                                    <div class="form-floating col-md-4 mb-3" id="pt_file_field" style="display: {{ isset($branchData) && $branchData->pt_registered === 'Yes' ? 'block' : (old('pt_registered') === 'Yes' ? 'block' : 'none') }};">
                                        <input type="file" class="form-control @error('pt_document') is-invalid @enderror" id="pt_document" name="pt_document">
                                        <div class="invalid-feedback">Please upload the document . <span class="requiredClass">*</span></div>
                                            @error('pt_document')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                    </div>
                                    @if(isset($branchData) && !empty($branchData['pt_number']))
                                        <div class="form-floating col-md-4 mb-3" id="update_gst_document_field">
                                            @if(!empty($branchData['pt_doc_path']))
                                                <a href="{{ route('downloadBranchPt', ['pt_number' => $branchData['pt_number']]) }}" target="_blank">
                                                    <img class="form-control-image" src="{{ $pt_img_path ?? asset('assets/images/layouts/page-7/nofiles.png') }}" 
                                                        alt="PT Document" style="width: 80px; height: auto;">
                                                    <h6 class="mt-2">{{ 'PT_' . $branchData['pt_number'] }} </h6>
                                                </a>
                                            @else
                                                <img class="form-control-image" src="{{ asset('assets/images/layouts/page-7/nofiles.png') }}" 
                                                    alt="No Document" style="width: 80px; height: auto;">
                                                <h6 class="mt-2">No Document</h6>
                                            @endif
                                        </div>
                                    @endif

                                <!-- Working From Time -->
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="time" 
                                        class="form-control @error('working_from_time') is-invalid @enderror" 
                                        id="working_from_time" 
                                        name="working_from_time" 
                                        value="{{ old('working_from_time', $branchData->working_from_time ?? '') }}">
                                    <label for="working_from_time" class="ps-4">Working From Time <span class="requiredClass">*</span></label>
                                    @error('Interval_from_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Working To Time -->
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="time" 
                                        class="form-control @error('working_to_time') is-invalid @enderror" 
                                        id="working_to_time" 
                                        name="working_to_time" 
                                        value="{{ old('working_to_time', $branchData->working_to_time ?? '') }}">
                                    <label for="working_to_time" class="ps-4">Working To Time <span class="requiredClass">*</span></label>
                                    @error('working_to_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>


                                <!-- Interval From Time -->
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="time" 
                                        class="form-control @error('interval_from_time') is-invalid @enderror" 
                                        id="interval_from_time" 
                                        name="interval_from_time" 
                                        value="{{ old('interval_from_time', $branchData->interval_from_time ?? '') }}">
                                    <label for="interval_from_time" class="ps-4">Interval From Time <span class="requiredClass">*</span></label>
                                    @error('interval_from_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Interval To Time -->
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="time" 
                                        class="form-control @error('interval_to_time') is-invalid @enderror" 
                                        id="interval_to_time" 
                                        name="interval_to_time" 
                                        value="{{ old('interval_to_time', $branchData->interval_to_time ?? '') }}">
                                    <label for="interval_to_time" class="ps-4">Interval To Time <span class="requiredClass">*</span></label>
                                    @error('interval_to_time')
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


    $(document).ready(function() {
    // Function to toggle visibility based on selection
    function toggleFields(selectId, numberFieldId, dateFieldId, fileFieldId) {
        var isRegistered = $(selectId).val() === 'Yes';
        $(numberFieldId).toggle(isRegistered);
        $(dateFieldId).toggle(isRegistered);
        $(fileFieldId).toggle(isRegistered);
    }

    // Initialize the fields based on current selections
    toggleFields('#lwf_registered', '#lwf_number_field', '', '#lwf_file_field');
    toggleFields('#pt_registered', '#pt_number_field', '', '#pt_file_field');
    toggleFields('#se_registered', '#se_number_field', '#reg_date_field', '#se_file_field');

    // Add event listeners for changes
    $('#lwf_registered').change(function() {
        toggleFields('#lwf_registered', '#lwf_number_field', '', '#lwf_file_field');
    });
    $('#pt_registered').change(function() {
        toggleFields('#pt_registered', '#pt_number_field', '', '#pt_file_field');
    });
    $('#se_registered').change(function() {
        toggleFields('#se_registered', '#se_number_field', '#reg_date_field', '#se_file_field');
    });
});


</script>

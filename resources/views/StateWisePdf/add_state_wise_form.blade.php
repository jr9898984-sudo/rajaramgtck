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
    <div class="card shadow-lg border-0 rounded-lg mt-5">
        <!-- Card Header -->
        <div class="card-header d-flex justify-content-between">
            <h4 class="card-title">
                {{ isset($statewise) ? 'Edit State Wise Forms' : 'Add State Wise Forms' }}
            </h4>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <div class="new-user-info">
                <form id="leaveForm" action="{{ isset($statewise) ? route('statewise-form.storeOrUpdate', $statewise->id) : route('statewise-form.storeOrUpdate') }}" method="POST" novalidate>
                    @csrf
                    <meta name="csrf-token" content="{{ csrf_token() }}">

                    @if(isset($statewise))
                        <input type="hidden" name="id" value="{{ $statewise->id }}">
                    @endif

                    <!-- Your form fields for maternity go here -->




                            <div class="row">
                            <div class="form-floating col-md-4 mt-3">
                                    <select class="form-control" id="state_id" name="state_id">
                                        <option value="">Select State</option>
                                        @foreach($states as $state)
                                            <option value="{{ $state->id }}"
                                                {{ old('state_id', $statewise->state_id ?? '') == $state->id ? 'selected' : '' }}>
                                                {{ $state->state_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="state_id" class="ps-4">State</label>
                                </div>

                                        <!-- Nominated Person Name -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('form_name') is-invalid @enderror"
                                                id="form_name" name="form_name" placeholder="Enter Nominated Person Name"
                                                value="{{ old('form_name', $statewise->form_name ?? '') }}">
                                            <label for="form_name" class="ps-4">Form Name</label>
                                            @error('form_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>



                                        <div class="form-floating col-md-4 mt-3">
                                            <input type="text"
                                                class="form-control @error('form_prefix') is-invalid @enderror"
                                                id="form_prefix"
                                                name="form_prefix"
                                                placeholder="WXYZ"
                                                minlength="4"
                                                maxlength="4"
                                                value="{{ old('form_prefix', isset($statewise) ? strtoupper($statewise->form_prefix) : '') }}"
                                                {{ isset($statewise) ? 'readonly' : '' }}>
                                            <label for="form_prefix" class="ps-4">Form Short Code : (WXYZ) <span class="requiredClass">*</span></label>
                                            @error('form_prefix')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('directory_name') is-invalid @enderror"
                                                id="directory_name" name="directory_name" placeholder="Enter Directory Name"
                                                value="{{ old('directory_name', $statewise->directory_name ?? '') }}">
                                            <label for="directory_name" class="ps-4"> PDF Directory Name</label>
                                            @error('directory_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('html_form_name') is-invalid @enderror"
                                                id="html_form_name" name="html_form_name" placeholder="Enter Nominated Person Name"
                                                value="{{ old('html_form_name', $statewise->html_form_name ?? '') }}">
                                            <label for="html_form_name" class="ps-4"> PDF HTML Form Name</label>
                                            @error('html_form_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('view_file_name') is-invalid @enderror"
                                                id="view_file_name" name="view_file_name" placeholder="Enter View File Name"
                                                value="{{ old('view_file_name', $statewise->view_file_name ?? '') }}">
                                            <label for="view_file_name" class="ps-4"> PDF View File URL</label>
                                            @error('view_file_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('function_url_name') is-invalid @enderror"
                                                id="function_url_name" name="function_url_name" placeholder="Enter PDF View Function URL"
                                                value="{{ old('function_url_name', $statewise->function_url_name ?? '') }}">
                                            <label for="function_url_name" class="ps-4">PDF View Function URL</label>
                                            @error('function_url_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('bulkss3pdfsave_functions') is-invalid @enderror"
                                                id="bulkss3pdfsave_functions" name="bulkss3pdfsave_functions" placeholder="Enter PDF Save Function"
                                                value="{{ old('bulkss3pdfsave_functions', $statewise->bulkss3pdfsave_functions ?? '') }}">
                                                <label for="bulkss3pdfsave_functions" class="ps-4">Bulk PDF Save Function</label>
                                                @error('bulkss3pdfsave_functions')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <select class="form-control @error('occurrence') is-invalid @enderror" id="occurrence" name="occurrence">
                                                <option value="">Select Occurrence</option>
                                                @php $occ = old('occurrence', $statewise->occurrence ?? ''); @endphp
                                                <option value="monthly" {{ $occ==='monthly' ? 'selected' : '' }}>Monthly</option>
                                                <option value="quarterly" {{ $occ==='quarterly' ? 'selected' : '' }}>Quarterly</option>
                                                <option value="half_yearly" {{ $occ==='half_yearly' ? 'selected' : '' }}>Half Yearly</option>
                                                <option value="yearly" {{ $occ==='yearly' ? 'selected' : '' }}>Yearly</option>
                                            </select>
                                            <label for="occurrence" class="ps-4">Occurrence</label>
                                            @error('occurrence')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>






                                    </div>


                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="col-md-12 text-center mb-3">
                                    <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                    <a href="{{ route('statewise-form.index') }}" class="btn btn-danger mx-2">Cancel</a>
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
.requiredClass{
    color: red;
}
</style>
<script src="{{ asset('assets/js/maternity.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<!-- Removed jQuery UI (not used; Flatpickr provides date pickers) -->

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Other HTML code -->
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
<script src="{{ asset('assets/js/payroll.js') }}"></script>
<script src="{{ asset('assets/js/branch-code.js') }}"></script>


@php
    $selectedCompanyId = old('company', isset($maternity) ? $maternity->company_id : '');
    $selectedEntityId = old('entity', isset($maternity) ? $maternity->company_entity_id : '');
    $selectedBranchId = old('branch', isset($maternity) ? $maternity->branch_entity_id : '');
@endphp
@include('partials.selected-hierarchy')


    @include('company.select_company_details')

<!-- Link to the custom JS for the maternity date picker -->
<!-- <script src="../assets/js/maternity_datepicker.js"></script> -->

<!-- Include Flatpickr JS -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Flatpickr for all input fields with the class 'flatpickr-input'
        document.querySelectorAll('.flatpickr-input').forEach(function (element) {
            flatpickr(element, {
                dateFormat: "Y-m-d", // Display format: day/month/year
                allowInput: true,   // Allow manual input
                disableMobile: true // Disable mobile-specific Flatpickr UI
            });
        });
    });

</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let formPrefixInput = document.getElementById("form_prefix");
    if (formPrefixInput) {
        formPrefixInput.addEventListener("input", function() {
            this.value = this.value.toUpperCase();
        });
    }
});
</script>


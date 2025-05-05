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
                {{ isset($labour) ? 'Edit Contract Labours' : 'Add Contract Labours' }}
            </h4>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <div class="new-user-info">
                <form id="leaveForm" action="{{ isset($labour) ? route('contract-labour.storeOrUpdate', $labour->contract_labour_id) : route('contract-labour.storeOrUpdate') }}" method="POST" novalidate>
                    @csrf
                    <meta name="csrf-token" content="{{ csrf_token() }}">

                    @if(isset($maternity))
                        <input type="hidden" name="contract_labour_id" value="{{ $labour->contract_labour_id }}">
                    @endif

                    <!-- Your form fields for maternity go here -->

               


                            <div class="row">
                            <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="" >Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company" class="ps-4">Group Name <span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="" class="ps-4">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity" class="ps-4">Entity Name <span class="requiredClass">*</span></label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name <span class="requiredClass">*</span></label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- <div class="form-floating col-md-4 mt-3">
                                        <select id="branch_code" name="branch_code" class="form-control @error('branch_code') is-invalid @enderror">
                                            <option value="">Select Branch Code</option> -->
                                            <!-- Branch options will be populated based on selected entity -->
                                        <!-- </select>
                                        <label for="branch_code" class="ps-4">Branch Code<span class="requiredClass">*</span></label>
                                        @error('branch_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> -->
                                        <!-- Maternity Start Date -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('contract_labour_name') is-invalid @enderror" 
                                                id="contract_labour_name" name="contract_labour_name" placeholder="Labour Contract Name" 
                                                value="{{ old('contract_labour_name', $labour->contract_labour_name ?? '') }}" required>
                                            <label for="contract_labour_name" class="ps-4">Labour Contract Name<span class="requiredClass">*</span></label>
                                            @error('contract_labour_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Maternity End Date -->
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('contract_labour_address') is-invalid @enderror" 
                                                id="contract_labour_address" name="contract_labour_address" placeholder="Labour Contract Address" 
                                                value="{{ old('contract_labour_address', $labour->contract_labour_address ?? '') }}" required>
                                            <label for="contract_labour_address" class="ps-4">Labour Contract Address<span class="requiredClass">*</span></label>
                                            @error('contract_labour_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                        
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="date" class="form-control @error('contract_start_date') is-invalid @enderror" 
                                                id="contract_start_date" name="contract_start_date" placeholder="Contract Start Date" 
                                                value="{{ old('contract_start_date', $labour->contract_start_date ?? '') }}" required>
                                            <label for="contract_start_date" class="ps-4">Contract Start Date<span class="requiredClass">*</span></label>
                                            @error('contract_start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="date" class="form-control @error('contract_end_date') is-invalid @enderror" 
                                                id="contract_end_date" name="contract_end_date" placeholder="Contract End Date" 
                                                value="{{ old('contract_end_date', $labour->contract_end_date ?? '') }}" required>
                                            <label for="contract_end_date" class="ps-4">Contract End Date<span class="requiredClass">*</span></label>
                                            @error('contract_end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('nature_of_work') is-invalid @enderror" 
                                                id="nature_of_work" name="nature_of_work" placeholder="Nature of Work" 
                                                value="{{ old('nature_of_work', $labour->nature_of_work ?? '') }}" required>
                                            <label for="nature_of_work" class="ps-4">Nature of Work<span class="requiredClass">*</span></label>
                                            @error('nature_of_work')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('no_of_contract_workmen_employed') is-invalid @enderror" 
                                                id="no_of_contract_workmen_employed" name="no_of_contract_workmen_employed" placeholder="No. of contract workmen employed" 
                                                value="{{ old('no_of_contract_workmen_employed', $labour->no_of_contract_workmen_employed ?? '') }}" required>
                                            <label for="no_of_contract_workmen_employed" class="ps-4">No. of contract workmen employed<span class="requiredClass">*</span></label>
                                            @error('no_of_contract_workmen_employed')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('no_of_days_worked') is-invalid @enderror" 
                                                id="no_of_days_worked" name="no_of_days_worked" placeholder="No. of days worked" 
                                                value="{{ old('no_of_days_worked', $labour->no_of_days_worked ?? '') }}" required>
                                            <label for="no_of_days_worked" class="ps-4">No. of days worked<span class="requiredClass">*</span></label>
                                            @error('no_of_days_worked')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-floating col-md-4 mt-3" style="margin-bottom: 15px;">
                                            <input type="text" class="form-control @error('no_of_mandays_worked') is-invalid @enderror" 
                                                id="no_of_mandays_worked" name="no_of_mandays_worked" placeholder="No. of Mandays Worked" 
                                                value="{{ old('no_of_mandays_worked', $labour->no_of_mandays_worked ?? '') }}" required>
                                            <label for="no_of_mandays_worked" class="ps-4">No. of Mandays Worked<span class="requiredClass">*</span></label>
                                            @error('no_of_mandays_worked')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>


                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="form-group col-md-12 text-center">
                                    <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                    <a href="{{ route('contract-labour.index') }}" class="btn btn-danger mx-2">Cancel</a>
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
<script src="{{ asset('assets/js/maternity.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Other HTML code -->
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
<script src="{{ asset('assets/js/payroll.js') }}"></script>
<script src="{{ asset('assets/js/branch-code.js') }}"></script>

<script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($labour) ? $labour->company_id : '',));
let selectedEntityId = @json(old('entity', isset($labour) ? $labour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($labour) ? $labour->branch_entity_id : ''));


</script>
    
    
    @include('company.select_company_details')

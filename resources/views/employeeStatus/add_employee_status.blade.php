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
                                {{ isset($status) ? 'Edit Employee Status ' : 'Add Employee Status'}}
                            </h4>
                        </div>

                    <div class="card-body b">
                        <div class="new-user-info">
                        <form id="leaveForm"  action="{{ isset($status) ? route('employee-status.storeOrUpdate', $status->employee_status_id) : route('employee-status.storeOrUpdate') }}" method="POST" novalidate>
                        @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                @if(isset($edit))
                                    <input type="hidden" name="employee_status_id" value="{{isset($status) ? $status->employee_status_id : '' }}">
                                @endif

                                <div class="row">
                               
                               
                                    <!-- Company Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="" >Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company" class="ps-4">Group Name<span class="requiredClass">*</span></label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="" class="ps-4">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity" class="ps-4">Entity Name<span class="requiredClass">*</span></label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch" class="ps-4">Branch Name<span class="requiredClass">*</span></label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch_code" name="branch_code" class="form-control @error('branch_code') is-invalid @enderror">
                                            <option value="">Select Branch Code</option>
                                            <option value="{{ old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($status->branch_code) ? $status->branch_code : '')) }}"
                                            {{ (old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($status->branch_code) ? $status->branch_code : '')) == (isset($status->branch_code) ? $status->branch_code : '')) ? 'selected' : '' }}>
                                            {{ isset($status->branch_code) ? $status->branch_code : 'Select Branch Code' }}
                                        </option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch_code" class="ps-4">Branch Code<span class="requiredClass">*</span></label>
                                        @error('branch_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> 
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($status->employee_personal_id) ? $status->employee_personal_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($status->employee_personal_id) ? $status->employee_personal_id : '')) == (isset($status->employee_personal_id) ? $status->employee_personal_id : '')) ? 'selected' : '' }}>
                                            <label for="employee_id"></label>
                                            {{ isset($status->employee_id) ? $status->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                        <label for="employee_id" class="ps-4">Employee ID<span class="requiredClass">*</span></label>
                                    </div>


                                    <div class="form-floating col-md-4 mb-3">
                                        <select class="form-control @error('employee_status') is-invalid @enderror" id="employee_status" name="employee_status" required>
                                            <option value="">Select Employee Status</option>
                                            <option value="terminated" {{ old('employee_status', $status->employee_status ?? '') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                                            <option value="retrenched" {{ old('employee_status', $status->employee_status ?? '') == 'retrenched' ? 'selected' : '' }}>Retrenched</option>
                                            <option value="resigned" {{ old('employee_status', $status->employee_status ?? '') == 'resigned' ? 'selected' : '' }}>Resigned</option>
                                            <option value="retired" {{ old('employee_status', $status->employee_status ?? '') == 'retired' ? 'selected' : '' }}>Retired</option>
                                            <option value="breach_of_contract" {{ old('employee_status', $status->employee_status ?? '') == 'breach_of_contract' ? 'selected' : '' }}>Breach of Contract</option>
                                            <option value="abscond" {{ old('employee_status', $status->employee_status ?? '') == 'abscond' ? 'selected' : '' }}>Abscond</option>
                                            <option value="employee_exit" {{ old('employee_status', $status->employee_status ?? '') == 'employee_exit' ? 'selected' : '' }}>Employee Exit</option>
                                            <option value="died" {{ old('employee_status', $status->employee_status ?? '') == 'died' ? 'selected' : '' }}>Died</option>


                                        </select>
                                        <label for="employee_status" class="ps-4">Employee Status<span class="requiredClass">*</span></label>
                                        @error('employee_status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('employee_status_date') is-invalid @enderror" id="employee_status_date" name="employee_status_date" value="{{ old('employee_status_date', $status->employee_status_date ?? '') }}" placeholder="status purpose" required>
                                        <label for="employee_status_date" class="ps-4">Employee Status Date<span class="requiredClass">*</span></label>
                                        @error('employee_status_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('compensation_amount') is-invalid @enderror" id="compensation_amount" name="compensation_amount" value="{{ old('compensation_amount', $status->compensation_amount ?? '') }}" placeholder="status purpose" required>
                                        <label for="compensation_amount" class="ps-4">Compensation Paid Amount<span class="requiredClass">*</span></label>
                                        @error('compensation_amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                                 

                                    
                                    
                                    

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                
                                <div class="form-group col-md-12 text-center ">
                                        <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                        <a href="{{ route('employee-status.index') }}"> <button type="button" class="btn btn-danger">Cancel</button></a>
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

    <script src="{{ asset('assets/js/payroll.js') }}"></script>
    <script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
    <script src="{{ asset('assets/js/branch-code.js') }}"></script>

    <script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($status) ? $status->company_id : '',));
let selectedEntityId = @json(old('entity', isset($status) ? $status->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($status) ? $status->branch_entity_id : ''));



</script>
   
    
    @include('company.select_company_details')





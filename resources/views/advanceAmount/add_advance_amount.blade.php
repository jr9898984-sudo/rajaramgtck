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
                                {{ isset($advance) ? 'Edit Advance Amount ' : 'Add Advance Amount '}}
                            </h4>
                        </div>

                    <div class="card-body b">
                        <div class="new-user-info">
                        <form id="leaveForm"  action="{{ isset($advance) ? route('advance-amount.storeOrUpdate', $advance->advance_amount_id) : route('advance-amount.storeOrUpdate') }}" method="POST" novalidate>
                        @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                @if(isset($edit))
                                    <input type="hidden" name="advance_amount_id" value="{{isset($advance) ? $advance->advance_amount_id : '' }}">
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
                                            <option value="{{ old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($advance->branch_code) ? $advance->branch_code : '')) }}"
                                            {{ (old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($advance->branch_code) ? $advance->branch_code : '')) == (isset($advance->branch_code) ? $advance->branch_code : '')) ? 'selected' : '' }}>
                                            {{ isset($advance->branch_code) ? $advance->branch_code : 'Select Branch Code' }}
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
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($advance->employee_personal_id) ? $advance->employee_personal_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($advance->employee_personal_id) ? $advance->employee_personal_id : '')) == (isset($advance->employee_personal_id) ? $advance->employee_personal_id : '')) ? 'selected' : '' }}>
                                            <label for="employee_id"></label>
                                            {{ isset($advance->employee_id) ? $advance->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                        <label for="employee_id" class="ps-4">Employee ID<span class="requiredClass">*</span></label>
                                    </div>


                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="month" class="form-control @error('month') is-invalid @enderror" id="month" name="month" value="{{ old('month', $advance->month ?? '') }}" placeholder="Month" required>
                                        <label for="month" class="ps-4">Month<span class="requiredClass">*</span></label>
                                        @error('month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('advance_purpose') is-invalid @enderror" id="advance_purpose" name="advance_purpose" value="{{ old('advance_purpose', $advance->advance_purpose ?? '') }}" placeholder="Advance purpose" required>
                                        <label for="advance_purpose" class="ps-4">Advance Purpose<span class="requiredClass">*</span></label>
                                        @error('advance_purpose')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('advance_amount_paid') is-invalid @enderror" id="advance_amount_paid" name="advance_amount_paid" value="{{ old('advance_amount_paid', $advance->advance_amount_paid ?? '') }}" placeholder="Advance Amount" required>
                                        <label for="advance_amount_paid" class="ps-4">Advance Amount<span class="requiredClass">*</span></label>
                                        @error('advance_amount_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('advance_amount_date') is-invalid @enderror" id="advance_amount_date" name="advance_amount_date" value="{{ old('advance_amount_date', $advance->advance_amount_date ?? '') }}"required>
                                        <label for="advance_amount_date" class="ps-4">Advance Amount Paid Date<span class="requiredClass">*</span></label>
                                        @error('advance_amount_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>   
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('no_of_advance_installment') is-invalid @enderror" id="no_of_advance_installment" name="no_of_advance_installment" value="{{ old('no_of_advance_installment', $advance->no_of_advance_installment ?? '') }}" placeholder="No of installment" required>
                                        <label for="no_of_advance_installment" class="ps-4">No. of instalments which advance to be repaid</label>
                                        @error('no_of_advance_installment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('postponements_advance_date') is-invalid @enderror" id="postponements_advance_date" name="postponements_advance_date" value="{{ old('postponements_advance_date', $advance->postponements_advance_date ?? '') }}" required>
                                        <label for="postponements_advance_date" class="ps-4">Postponement Date</label>
                                        @error('postponements_advance_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select class="form-control @error('postponements_granted') is-invalid @enderror" id="postponements_granted" name="postponements_granted" required>
                                            <option value="" disabled selected>Select Yes or No</option>
                                            <option value="yes" {{ old('postponements_granted', $advance->postponements_granted ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="no" {{ old('postponements_granted', $advance->postponements_granted ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                        </select>
                                        <label for="postponements_granted" class="ps-4">Postponements Granted?<span class="requiredClass"></span></label>
                                        @error('postponements_granted')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('date_of_total_amount_repaid') is-invalid @enderror" id="date_of_total_amount_repaid" name="date_of_total_amount_repaid" value="{{ old('date_of_total_amount_repaid', $advance->date_of_total_amount_repaid ?? '') }}" placeholder="Enquiry Result" required>
                                        <label for="date_of_total_amount_repaid" class="ps-4">Date of total amount repaid<span class="requiredClass">*</span></label>
                                        @error('date_of_total_amount_repaid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" value="{{ old('remarks', $advance->remarks ?? '') }}" placeholder="Remarks" required>
                                        <label for="remarks" class="ps-4">Remarks</label>
                                        @error('remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                
                                <div class="form-group col-md-12 text-center ">
                                        <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                        <a href="{{ route('advance-amount.index') }}"> <button type="button" class="btn btn-danger">Cancel</button></a>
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
let selectedCompanyId = @json(old('company',isset($advance) ? $advance->company_id : '',));
let selectedEntityId = @json(old('entity', isset($advance) ? $advance->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($advance) ? $advance->branch_entity_id : ''));


</script>
   
    
    @include('company.select_company_details')





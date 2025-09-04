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
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">
                                 {{ isset($suspension) ? 'Edit Suspension' : 'Add Suspension' }}
                            </h4>
                        </div>

                    <div class="card-body ">
                        <div class="new-user-info">
                        <form id="leaveForm"  action="{{ isset($suspension) ? route('suspension.storeOrUpdate', $suspension->suspension_id) : route('suspension.storeOrUpdate') }}" method="POST" novalidate>
                        @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                @if(isset($edit))
                                    <input type="hidden" name="suspension_id" value="{{isset($suspension) ? $suspension->suspension_id : '' }}">
                                @endif 
                              

                                <div class="row">
                              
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
                                    <div class="form-floating col-md-4 mt-3">
                                        <select id="branch_code" name="branch_code" class="form-control @error('branch_code') is-invalid @enderror">

                                            <option value="">Select Branch Code</option>
                                            <option value="{{ old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($suspension->branch_code) ? $suspension->branch_code : '')) }}"
                                            {{ (old('branch_code', isset($_GET['branch_code']) ? $_GET['branch_code'] : (isset($suspension->branch_code) ? $suspension->branch_code : '')) == (isset($suspension->branch_code) ? $suspension->branch_code : '')) ? 'selected' : '' }}>
                                            {{ isset($suspension->branch_code) ? $suspension->branch_code : 'Select Branch Code' }}
                                        </option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch_code" class="ps-4">Branch Code<span class="requiredClass">*</span></label>
                                        @error('branch_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>                       
                                     <div class="form-floating col-md-4 mt-3">
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($suspension->employee_personal_id) ? $suspension->employee_personal_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($suspension->employee_personal_id) ? $suspension->employee_personal_id : '')) == (isset($suspension->employee_personal_id) ? $suspension->employee_personal_id : '')) ? 'selected' : '' }}>
                                            <label for="employee_id">Employee ID</label>

                                            {{ isset($suspension->employee_id) ? $suspension->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                        <label for="employee_id" class="ps-4">Employee ID<span class="requiredClass">*</span></label>
                                    </div>



                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('nature_of_misconduct') is-invalid @enderror" id="nature_of_misconduct" name="nature_of_misconduct" value="{{ old('nature_of_misconduct', $suspension->nature_of_misconduct ?? '') }}" placeholder="Nature of Misconduct" required>
                                        <label for="nature_of_misconduct" class="ps-4">Nature of Misconduct<span class="requiredClass">*</span></label>

                                        @error('nature_of_misconduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="date" class="form-control @error('date_of_offence') is-invalid @enderror" id="date_of_offence" name="date_of_offence" value="{{ old('date_of_offence', $suspension->date_of_offence ?? '') }}" required>
                                        <label for="date_of_offence" class="ps-4">Date Of Offence<span class="requiredClass">*</span></label>

                                        @error('date_of_offence')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                             
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="date" class="form-control @error('date_of_suspension') is-invalid @enderror" id="date_of_suspension" name="date_of_suspension" value="{{ old('date_of_suspension', $suspension->date_of_suspension ?? '') }}" placeholder="Date of Suspension" required>
                                        <label for="date_of_suspension" class="ps-4">Date of Suspension<span class="requiredClass">*</span></label>

                                        @error('date_of_suspension')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="date" class="form-control @error('commencement_start_date') is-invalid @enderror" id="commencement_start_date" name="commencement_start_date" value="{{ old('commencement_start_date', $suspension->commencement_start_date ?? '') }}" required>
                                        <label for="commencement_start_date" class="ps-4">Commencement Start Date<span class="requiredClass">*</span></label>

                                        @error('commencement_start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="date" class="form-control @error('commencement_end_date') is-invalid @enderror" id="commencement_end_date" name="commencement_end_date" value="{{ old('commencement_end_date', $suspension->commencement_end_date ?? '') }}"required>
                                        <label for="commencement_end_date" class="ps-4">Commencement End Date<span class="requiredClass">*</span></label>

                                        @error('commencement_end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('result_of_enquiry') is-invalid @enderror" id="result_of_enquiry" name="result_of_enquiry" value="{{ old('result_of_enquiry', $suspension->result_of_enquiry ?? '') }}" placeholder="Enquiry Result" required>
                                        <label for="result_of_enquiry" class="ps-4">Result of Enquiry<span class="requiredClass">*</span></label>

                                        @error('result_of_enquiry')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('percentage_subsistance_allowance') is-invalid @enderror" id="percentage_subsistance_allowance" name="percentage_subsistance_allowance" value="{{ old('percentage_subsistance_allowance', $suspension->percentage_subsistance_allowance ?? '') }}" placeholder="Percentage of Subsistence Allowance" required>
                                        <label for="percentage_subsistance_allowance" class="ps-4">Percentage of Subsistence Allowance<span class="requiredClass"></span></label>

                                        @error('percentage_subsistance_allowance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('subsistence_allowance_period') is-invalid @enderror" id="subsistence_allowance_period" name="subsistence_allowance_period" value="{{ old('subsistence_allowance_period', $suspension->subsistence_allowance_period ?? '') }}" placeholder="Remarks" required>
                                        <label for="subsistence_allowance_period" class="ps-4">Subsistance allowance Period</label>

                                        @error('subsistence_allowance_period')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('amount_of_subsistance_allowance_paid') is-invalid @enderror" id="amount_of_subsistance_allowance_paid" name="amount_of_subsistance_allowance_paid" value="{{ old('amount_of_subsistance_allowance_paid', $suspension->amount_of_subsistance_allowance_paid ?? '') }}" placeholder="Amount of Subsistence Allowance Paid" required>
                                        <label for="amount_of_subsistance_allowance_paid" class="ps-4">Amount of Subsistence Allowance Paid<span class="requiredClass"></span></label>

                                        @error('amount_of_subsistance_allowance_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('punishment') is-invalid @enderror" id="punishment" name="punishment" value="{{ old('punishment', $suspension->punishment ?? '') }}" placeholder="Enquiry Result" required>
                                        <label for="punishment" class="ps-4">Punishment<span class="requiredClass">*</span></label>

                                        @error('punishment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('suspension_remarks') is-invalid @enderror" id="suspension_remarks" name="suspension_remarks" value="{{ old('suspension_remarks', $suspension->suspension_remarks ?? '') }}" placeholder="Remarks" required>
                                        <label for="suspension_remarks" class="ps-4">Remarks</label>

                                        @error('suspension_remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                
                                <div class="form-group col-md-12 text-center ">
                                        <button class="btn btn-primary bg-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                        <a href="{{ route('suspension.index') }}"> <button type="button" class="btn btn-danger">Cancel</button></a>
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
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company',isset($suspension) ? $suspension->company_id : '',));
let selectedEntityId = @json(old('entity', isset($suspension) ? $suspension->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($suspension) ? $suspension->branch_entity_id : ''));


</script>
    <script src="{{ asset('assets/js/payroll.js') }}"></script>
    
    @include('company.select_company_details')

    <script src="{{ asset('assets/js/branch-code.js') }}"></script>



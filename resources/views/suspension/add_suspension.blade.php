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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Suspension" : "Add Suspension" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                        <form id="leaveForm"  action="{{ isset($suspension) ? route('suspension.storeOrUpdate', $suspension->suspension_id) : route('suspension.storeOrUpdate') }}" method="POST" novalidate>
                        @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                @if(isset($edit))
                                    <input type="hidden" name="suspension_id" value="{{isset($suspension) ? $suspension->suspension_id : '' }}">
                                @endif

                                <div class="row">
                                <x-company_hierarchy_dropdown
                                        label="Group Names"
                                        name="companySelect"
                                        :options="$companies"
                                        valueKey="company_id"
                                        displayKey="company_name"
                                        defaultOption="Select Group Name"
                                        colSize="4"
                                        :oldName="old('company_id', $suspension->company_id ?? '')" 
                                        :preselect="old('company_id', $_GET['companySelect'] ?? $suspension->company_id ?? '')"   
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Entity Names"
                                        name="entitySelect"
                                        :options="[]" 
                                        valueKey="company_entity_id"
                                        displayKey="entity_name"
                                        defaultOption="Select Entity Name"
                                        :disabled="true"
                                        :oldName="old('company_entity_id', $suspension->company_entity_id ?? '')" 
                                        :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $suspension->company_entity_id ?? '')"  
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Branch Names"
                                        name="branchSelect"
                                        :options="[]"  
                                        valueKey="company_branch_id"
                                        displayKey="branch_name"
                                        defaultOption="Select Branch Name"
                                        :disabled="true"
                                        :oldName="old('branch_entity_id', $suspension->branch_entity_id ?? '')" 
                                        :preselect="old('branch_entity_id', $_GET['branchSelect'] ?? $suspension->branch_entity_id ?? '')" 
                                    />
                                    <div class="form-floating col-md-4 mt-3">
                                        <label for="employee_id">Employee ID:</label>
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($suspension->emp_comapny_job_id) ? $suspension->emp_comapny_job_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($suspension->emp_comapny_job_id) ? $suspension->emp_comapny_job_id : '')) == (isset($suspension->emp_comapny_job_id) ? $suspension->emp_comapny_job_id : '')) ? 'selected' : '' }}>
                                            {{ isset($suspension->employee_id) ? $suspension->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                    </div>



                                    <div class="form-floating col-md-4 mt-3">
                                        <label for="nature_of_misconduct">Nature of Misconduct<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('nature_of_misconduct') is-invalid @enderror" id="nature_of_misconduct" name="nature_of_misconduct" value="{{ old('nature_of_misconduct', $suspension->nature_of_misconduct ?? '') }}" placeholder="Nature of Misconduct" required>
                                        @error('nature_of_misconduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                             
                                    <div class="form-group col-md-4">
                                        <label for="date_of_suspension">Date of Suspension<span class="requiredClass">*</span>:</label>
                                        <input type="date" class="form-control @error('date_of_suspension') is-invalid @enderror" id="date_of_suspension" name="date_of_suspension" value="{{ old('date_of_suspension', $suspension->date_of_suspension ?? '') }}" placeholder="Date of Suspension" required>
                                        @error('date_of_suspension')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="commencement_start_date">Commencement Start Date</label>
                                        <input type="date" class="form-control @error('commencement_start_date') is-invalid @enderror" id="commencement_start_date" name="commencement_start_date" value="{{ old('commencement_start_date', $suspension->commencement_start_date ?? '') }}" required>
                                        @error('commencement_start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="commencement_end_date">Commencement End Date<span class="requiredClass">*</span>:</label>
                                        <input type="date" class="form-control @error('commencement_end_date') is-invalid @enderror" id="commencement_end_date" name="commencement_end_date" value="{{ old('commencement_end_date', $suspension->commencement_end_date ?? '') }}"required>
                                        @error('commencement_end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="result_of_enquiry">Result of Enquiry<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('result_of_enquiry') is-invalid @enderror" id="result_of_enquiry" name="result_of_enquiry" value="{{ old('result_of_enquiry', $suspension->result_of_enquiry ?? '') }}" placeholder="Enquiry Result" required>
                                        @error('result_of_enquiry')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="percentage_subsistance_allowance">Percentage of Subsistence Allowance<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('percentage_subsistance_allowance') is-invalid @enderror" id="percentage_subsistance_allowance" name="percentage_subsistance_allowance" value="{{ old('percentage_subsistance_allowance', $suspension->percentage_subsistance_allowance ?? '') }}" placeholder="Percentage of Subsistence Allowance" required>
                                        @error('percentage_subsistance_allowance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="amount_of_subsistance_allowance_paid">Amount of Subsistence Allowance Paid<span class="requiredClass">*</span>:</label>
                                        <input type="text" class="form-control @error('amount_of_subsistance_allowance_paid') is-invalid @enderror" id="amount_of_subsistance_allowance_paid" name="amount_of_subsistance_allowance_paid" value="{{ old('amount_of_subsistance_allowance_paid', $suspension->amount_of_subsistance_allowance_paid ?? '') }}" placeholder="Amount of Subsistence Allowance Paid" required>
                                        @error('amount_of_subsistance_allowance_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="suspension_remarks">Remarks:</label>
                                        <input type="text" class="form-control @error('suspension_remarks') is-invalid @enderror" id="suspension_remarks" name="suspension_remarks" value="{{ old('suspension_remarks', $suspension->suspension_remarks ?? '') }}" placeholder="Remarks" required>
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


    <script src="{{ asset('assets/js/payroll.js') }}"></script>





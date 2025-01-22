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
                                        <!-- Company Dropdown -->
                                        <x-company_hierarchy_dropdown
                                            label="Group Names"
                                            name="companySelect"
                                            :options="$companies"
                                            valueKey="company_id"
                                            displayKey="company_name"
                                            defaultOption="Select Group Name"
                                            :oldName="old('company_id', $suspension->company_id ?? '')"
                                            :preselect="old('company_id', $_GET['companySelect'] ?? $suspension->company_id ?? '')"
                                        />
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <!-- Entity Dropdown -->
                                        <x-company_hierarchy_dropdown
                                            label="Entity Names"
                                            name="entitySelect"
                                            :options="[]"  
                                            valueKey="company_entity_id"
                                            displayKey="entity_name"
                                            defaultOption="Select Entity Name"
                                            :disabled="true"
                                            :oldName="old('company_entity_id', $suspension->company_entity_id ?? '')"
                                            :preselect="old('company_entity_id', $suspension->company_entity_id ?? '')"
                                        />
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <!-- Branch Dropdown -->
                                        <x-company_hierarchy_dropdown
                                            label="Branch Names"
                                            name="branchSelect"
                                            :options="[]" 
                                            valueKey="branch_entity_id"
                                            displayKey="branch_name"
                                            defaultOption="Select Branch Name"
                                            :disabled="true"
                                            :oldName="old('branch_entity_id', $suspension->branch_entity_id ?? '')"
                                            :preselect="old('branch_entity_id', $suspension->branch_entity_id ?? '')"
                                        />
                                    </div>

                               
                                    <div class="form-floating col-md-4 mt-3">
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($suspension->emp_comapny_job_id) ? $suspension->emp_comapny_job_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($suspension->emp_comapny_job_id) ? $suspension->emp_comapny_job_id : '')) == (isset($suspension->emp_comapny_job_id) ? $suspension->emp_comapny_job_id : '')) ? 'selected' : '' }}>
                                            <label for="employee_id">Employee ID:</label>

                                            {{ isset($suspension->employee_id) ? $suspension->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                    </div>



                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('nature_of_misconduct') is-invalid @enderror" id="nature_of_misconduct" name="nature_of_misconduct" value="{{ old('nature_of_misconduct', $suspension->nature_of_misconduct ?? '') }}" placeholder="Nature of Misconduct" required>
                                        <label for="nature_of_misconduct" class="ps-4">Nature of Misconduct<span class="requiredClass"></span></label>

                                        @error('nature_of_misconduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                             
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="date" class="form-control @error('date_of_suspension') is-invalid @enderror" id="date_of_suspension" name="date_of_suspension" value="{{ old('date_of_suspension', $suspension->date_of_suspension ?? '') }}" placeholder="Date of Suspension" required>
                                        <label for="date_of_suspension" class="ps-4">Date of Suspension<span class="requiredClass"></span></label>

                                        @error('date_of_suspension')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="date" class="form-control @error('commencement_start_date') is-invalid @enderror" id="commencement_start_date" name="commencement_start_date" value="{{ old('commencement_start_date', $suspension->commencement_start_date ?? '') }}" required>
                                        <label for="commencement_start_date" class="ps-4">Commencement Start Date</label>

                                        @error('commencement_start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="date" class="form-control @error('commencement_end_date') is-invalid @enderror" id="commencement_end_date" name="commencement_end_date" value="{{ old('commencement_end_date', $suspension->commencement_end_date ?? '') }}"required>
                                        <label for="commencement_end_date" class="ps-4">Commencement End Date<span class="requiredClass"></span></label>

                                        @error('commencement_end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mt-3">
                                        <input type="text" class="form-control @error('result_of_enquiry') is-invalid @enderror" id="result_of_enquiry" name="result_of_enquiry" value="{{ old('result_of_enquiry', $suspension->result_of_enquiry ?? '') }}" placeholder="Enquiry Result" required>
                                        <label for="result_of_enquiry" class="ps-4">Result of Enquiry<span class="requiredClass"></span></label>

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
                                        <input type="text" class="form-control @error('amount_of_subsistance_allowance_paid') is-invalid @enderror" id="amount_of_subsistance_allowance_paid" name="amount_of_subsistance_allowance_paid" value="{{ old('amount_of_subsistance_allowance_paid', $suspension->amount_of_subsistance_allowance_paid ?? '') }}" placeholder="Amount of Subsistence Allowance Paid" required>
                                        <label for="amount_of_subsistance_allowance_paid" class="ps-4">Amount of Subsistence Allowance Paid<span class="requiredClass"></span></label>

                                        @error('amount_of_subsistance_allowance_paid')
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


    <script src="{{ asset('assets/js/payroll.js') }}"></script>
    <script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>





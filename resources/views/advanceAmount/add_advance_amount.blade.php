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
                                {{ isset($edit) ? 'Edit  ' : 'Add Advance Amount '}}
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
                               
                                   
                                    <!-- Group Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Group Names"
                                            name="companySelect"
                                            :options="$companies"
                                            valueKey="company_id"
                                            displayKey="company_name"
                                            defaultOption="Select Group Name"
                                            colSize="4"
                                            :oldName="old('company_id', $advance->company_id ?? '')" 
                                        :preselect="old('company_id', $_GET['companySelect'] ?? $advance->company_id ?? '')"
                                        />
                                    </div>

                                    <!-- Entity Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Entity Names"
                                            name="entitySelect"
                                            :options="[]"  
                                            valueKey="company_entity_id"
                                            displayKey="entity_name"
                                            defaultOption="Select Entity Name"
                                            :disabled="true"
                                            :oldName="old('company_entity_id', $advance->company_entity_id ?? '')" 
                                            :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $advance->company_entity_id ?? '')"
                                        />
                                    </div>

                                    <!-- Branch Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Branch Names"
                                            name="branchSelect"
                                            :options="[]"  
                                            valueKey="company_branch_id"
                                            displayKey="branch_name"
                                            defaultOption="Select Branch Name"
                                            :disabled="true"
                                            :oldName="old('company_branch_id', $advance->company_branch_id ?? '')" 
                                            :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $advance->company_branch_id ?? '')"
                                        />
                                    </div>
                         
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($advance->emp_comapny_job_id) ? $advance->emp_comapny_job_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($advance->emp_comapny_job_id) ? $advance->emp_comapny_job_id : '')) == (isset($advance->emp_comapny_job_id) ? $advance->emp_comapny_job_id : '')) ? 'selected' : '' }}>
                                            <label for="employee_id">Employee ID:</label>
                                            {{ isset($advance->employee_id) ? $advance->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                    </div>


                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="month" class="form-control @error('month') is-invalid @enderror" id="month" name="month" value="{{ old('month', $advance->month ?? '') }}" placeholder="Month" required>
                                        <label for="month">Month<span class="requiredClass">*</span>:</label>
                                        @error('month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('advance_purpose') is-invalid @enderror" id="advance_purpose" name="advance_purpose" value="{{ old('advance_purpose', $advance->advance_purpose ?? '') }}" placeholder="Advance purpose" required>
                                        <label for="advance_purpose">Advance Purpose<span class="requiredClass">*</span>:</label>
                                        @error('advance_purpose')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('advance_amount_paid') is-invalid @enderror" id="advance_amount_paid" name="advance_amount_paid" value="{{ old('advance_amount_paid', $advance->advance_amount_paid ?? '') }}" placeholder="Advance Amount" required>
                                        <label for="advance_amount_paid">Advance Amount<span class="requiredClass">*</span>:</label>
                                        @error('advance_amount_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('advance_amount_date') is-invalid @enderror" id="advance_amount_date" name="advance_amount_date" value="{{ old('advance_amount_date', $advance->advance_amount_date ?? '') }}"required>
                                        <label for="advance_amount_date">Advance Amount Paid Date<span class="requiredClass">*</span>:</label>
                                        @error('advance_amount_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>   
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('no_of_advance_installment') is-invalid @enderror" id="no_of_advance_installment" name="no_of_advance_installment" value="{{ old('no_of_advance_installment', $advance->no_of_advance_installment ?? '') }}" placeholder="No of installment" required>
                                        <label for="no_of_advance_installment">No. of instalments which advance to be repaid<span class="requiredClass">*</span>:</label>
                                        @error('no_of_advance_installment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('postponements_advance_date') is-invalid @enderror" id="postponements_advance_date" name="postponements_advance_date" value="{{ old('postponements_advance_date', $advance->postponements_advance_date ?? '') }}" required>
                                        <label for="postponements_advance_date">Postponement Date</label>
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
                                        <label for="postponements_granted">Postponements Granted<span class="requiredClass">*</span>:</label>
                                        @error('postponements_granted')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('date_of_total_amount_repaid') is-invalid @enderror" id="date_of_total_amount_repaid" name="date_of_total_amount_repaid" value="{{ old('date_of_total_amount_repaid', $advance->date_of_total_amount_repaid ?? '') }}" placeholder="Enquiry Result" required>
                                        <label for="date_of_total_amount_repaid">Date of total amount repaid<span class="requiredClass">*</span>:</label>
                                        @error('date_of_total_amount_repaid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" value="{{ old('remarks', $advance->remarks ?? '') }}" placeholder="Remarks" required>
                                        <label for="remarks">Remarks</label>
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


    <script src="{{ asset('assets/js/payroll.js') }}"></script>





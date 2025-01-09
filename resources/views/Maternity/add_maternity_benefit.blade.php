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
                        <h4 class="card-title text-white">{{ isset($edit) && $edit ? "Edit Maternity" : "Add Maternity" }}</h4>
                        </div>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                        <form id="leaveForm" 
                            action="{{ isset($maternity) ? route('maternity-form.storeOrUpdate', $maternity->maternity_id) : route('maternity-form.storeOrUpdate') }}" 
                            method="POST" 
                            novalidate>
                            @csrf
                            <meta name="csrf-token" content="{{ csrf_token() }}">

                            @if(isset($maternity))
                                <input type="hidden" name="maternity_id" value="{{ $maternity->maternity_id }}">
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
                                    :oldName="old('company_id', $maternity->company_id ?? '')" 
                                    :preselect="old('company_id', $_GET['companySelect'] ?? $maternity->company_id ?? '')"   
                                />

                                <x-company_hierarchy_dropdown
                                    label="Entity Names"
                                    name="entitySelect"
                                    :options="[]" 
                                    valueKey="company_entity_id"
                                    displayKey="entity_name"
                                    defaultOption="Select Entity Name"
                                    :disabled="true"
                                    :oldName="old('company_entity_id', $maternity->company_entity_id ?? '')" 
                                    :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $maternity->company_entity_id ?? '')"  
                                />

                                <x-company_hierarchy_dropdown
                                    label="Branch Names"
                                    name="branchSelect"
                                    :options="[]"  
                                    valueKey="company_branch_id"
                                    displayKey="branch_name"
                                    defaultOption="Select Branch Name"
                                    :disabled="true"
                                    :oldName="old('company_branch_id', $maternity->company_branch_id ?? '')" 
                                    :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $maternity->company_branch_id ?? '')" 
                                />

                                <div class="form-group col-md-4">
                                        <label for="employee_id">Employee ID:</label>
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) == (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) ? 'selected' : '' }}>
                                            {{ isset($maternity->employee_id) ? $maternity->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                    </div>


                                    <div class="form-group col-md-4">
    <label for="maternity_start_date">Maternity Start Date <span class="requiredClass">*</span>:</label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text bg-white border-right-0" id="start-date-icon">
                <i class="fas fa-calendar-alt"></i>
            </span>
        </div>
        <input 
            type="text" 
            class="form-control flatpickr-input @error('maternity_start_date') is-invalid @enderror" 
            id="maternity_start_date" 
            name="maternity_start_date" 
            placeholder="Select Maternity Start Date" 
            value="{{ old('maternity_start_date', $maternity->maternity_start_date ?? '') }}" 
            required>
    </div>

    @error('maternity_start_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group col-md-4">
    <label for="maternity_end_date">Maternity End Date <span class="requiredClass">*</span>:</label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text bg-white border-right-0" id="end-date-icon">
                <i class="fas fa-calendar-alt"></i>
            </span>
        </div>
        <input 
            type="text" 
            class="form-control flatpickr-input @error('maternity_end_date') is-invalid @enderror" 
            id="maternity_end_date" 
            name="maternity_end_date" 
            placeholder="Maternity End Date" 
            value="{{ old('maternity_end_date', $maternity->maternity_end_date ?? '') }}" 
            readonly 
            required>
    </div>

    @error('maternity_end_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>




                                                                            <!-- Discharge Date -->
                                            <div class="form-group col-md-4">
                                                <label for="discharge_date">Discharge Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('discharge_date') is-invalid @enderror" 
                                                    id="discharge_date" 
                                                    name="discharge_date" 
                                                    value="{{ old('discharge_date', $maternity->discharge_date ?? '') }}" 
                                                    required>
                                                @error('discharge_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Women Notice Date -->
                                            <div class="form-group col-md-4">
                                                <label for="women_notice_date">Women  Gives Notice Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('women_notice_date') is-invalid @enderror" 
                                                    id="women_notice_date" 
                                                    name="women_notice_date" 
                                                    value="{{ old('women_notice_date', $maternity->women_notice_date ?? '') }}" 
                                                    required>
                                                @error('women_notice_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Child Birth Date -->
                                            <div class="form-group col-md-4">
                                                <label for="child_birth_date">Child Birth Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('child_birth_date') is-invalid @enderror" 
                                                    id="child_birth_date" 
                                                    name="child_birth_date" 
                                                    value="{{ old('child_birth_date', $maternity->child_birth_date ?? '') }}" 
                                                    required>
                                                @error('child_birth_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Proof of Delivery Date -->
                                            <div class="form-group col-md-4">
                                                <label for="proof_of_delivery_date">Proof of Delivery Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('proof_of_delivery_date') is-invalid @enderror" 
                                                    id="proof_of_delivery_date" 
                                                    name="proof_of_delivery_date" 
                                                    value="{{ old('proof_of_delivery_date', $maternity->proof_of_delivery_date ?? '') }}" 
                                                    required>
                                                @error('proof_of_delivery_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Proof of Illness Date -->
                                            <div class="form-group col-md-4">
                                                <label for="proof_illness_date">Proof of Illness Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('proof_illness_date') is-invalid @enderror" 
                                                    id="proof_illness_date" 
                                                    name="proof_illness_date" 
                                                    value="{{ old('proof_illness_date', $maternity->proof_illness_date ?? '') }}" 
                                                    required>
                                                @error('proof_illness_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Maternity Benefit Paid Date -->
                                            <div class="form-group col-md-4">
                                                <label for="maternit_benefit_paid_date">Maternity Benefit Paid Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('maternit_benefit_paid_date') is-invalid @enderror" 
                                                    id="maternit_benefit_paid_date" 
                                                    name="maternit_benefit_paid_date" 
                                                    value="{{ old('maternit_benefit_paid_date', $maternity->maternit_benefit_paid_date ?? '') }}" 
                                                    required>
                                                @error('maternit_benefit_paid_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Subsequent Payment Date -->
                                            <div class="form-group col-md-4">
                                                <label for="subsequent_payment_date">Subsequent Payment Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('subsequent_payment_date') is-invalid @enderror" 
                                                    id="subsequent_payment_date" 
                                                    name="subsequent_payment_date" 
                                                    value="{{ old('subsequent_payment_date', $maternity->subsequent_payment_date ?? '') }}" 
                                                    required>
                                                @error('subsequent_payment_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Bonus Date -->
                                            <div class="form-group col-md-4">
                                                <label for="bonus_date">Bonus Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('bonus_date') is-invalid @enderror" 
                                                    id="bonus_date" 
                                                    name="bonus_date" 
                                                    value="{{ old('bonus_date', $maternity->bonus_date ?? '') }}" 
                                                    required>
                                                @error('bonus_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Wages Paid Date -->
                                            <div class="form-group col-md-4">
                                                <label for="wages_paid_date">Wages Paid Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('wages_paid_date') is-invalid @enderror" 
                                                    id="wages_paid_date" 
                                                    name="wages_paid_date" 
                                                    value="{{ old('wages_paid_date', $maternity->wages_paid_date ?? '') }}" 
                                                    required>
                                                @error('wages_paid_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Leave Granted Date -->
                                            <div class="form-group col-md-4">
                                                <label for="leave_granted_date"> wages paid Leave Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('leave_granted_date') is-invalid @enderror" 
                                                    id="leave_granted_date" 
                                                    name="leave_granted_date" 
                                                    value="{{ old('leave_granted_date', $maternity->leave_granted_date ?? '') }}" 
                                                    required>
                                                @error('leave_granted_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Pregnancy Proof Date -->
                                            <div class="form-group col-md-4">
                                                <label for="pregnancy_proof_date">Pregnancy Proof Date <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('pregnancy_proof_date') is-invalid @enderror" 
                                                    id="pregnancy_proof_date" 
                                                    name="pregnancy_proof_date" 
                                                    value="{{ old('pregnancy_proof_date', $maternity->pregnancy_proof_date ?? '') }}" 
                                                    required>
                                                @error('pregnancy_proof_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Date of Leave Granted -->
                                            <div class="form-group col-md-4">
                                                <label for="date_of_leave_granted">Date of Leave Granted <span class="requiredClass">*</span>:</label>
                                                <input 
                                                    type="date" 
                                                    class="form-control @error('date_of_leave_granted') is-invalid @enderror" 
                                                    id="date_of_leave_granted" 
                                                    name="date_of_leave_granted" 
                                                    value="{{ old('date_of_leave_granted', $maternity->date_of_leave_granted ?? '') }}" 
                                                    required>
                                                @error('date_of_leave_granted')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                                                                                                        <!-- Nominated Person Name -->
                                                 <div class="form-group col-md-4">
                                            <label for="nominated_person_name">Nominated Person Name <span class="requiredClass">*</span>:</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('nominated_person_name') is-invalid @enderror" 
                                                id="nominated_person_name" 
                                                name="nominated_person_name" 
                                                placeholder="Enter Nominated Person Name"
                                                value="{{ old('nominated_person_name', $maternity->nominated_person_name ?? '') }}">
                                            @error('nominated_person_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Join Benefit One Name -->
                                        <div class="form-group col-md-4">
                                            <label for="join_benefit_one_name"> If women Dies Maternity Benefit Paid To <span class="requiredClass">*</span>:</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('join_benefit_one_name') is-invalid @enderror" 
                                                id="join_benefit_one_name" 
                                                name="join_benefit_one_name" 
                                                placeholder="Enter Join Benefit One Name"
                                                value="{{ old('join_benefit_one_name', $maternity->join_benefit_one_name ?? '') }}">
                                            @error('join_benefit_one_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Maternity Remarks -->
                                        <div class="form-group col-md-4">
                                            <label for="maternity_remarks">Maternity Remarks <span class="requiredClass">*</span>:</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('maternity_remarks') is-invalid @enderror" 
                                                id="maternity_remarks" 
                                                name="maternity_remarks" 
                                                placeholder="Enter Maternity Remarks"
                                                value="{{ old('maternity_remarks', $maternity->maternity_remarks ?? '') }}">
                                            @error('maternity_remarks')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Join Benefit Two Name -->
                                        <div class="form-group col-md-4">
                                            <label for="join_benefit_two_name">If Child Survies Maternity Benefit Paid To<span class="requiredClass">*</span>:</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('join_benefit_two_name') is-invalid @enderror" 
                                                id="join_benefit_two_name" 
                                                name="join_benefit_two_name" 
                                                placeholder="Enter Join Benefit Two Name"
                                                value="{{ old('join_benefit_two_name', $maternity->join_benefit_two_name ?? '') }}">
                                            @error('join_benefit_two_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!-- Days of Not Employed -->
                                        <div class="form-group col-md-4">
                                            <label for="days_of_not_employed">Days of Not Employed <span class="requiredClass">*</span>:</label>
                                            <input 
                                                type="number" 
                                                class="form-control @error('days_of_not_employed') is-invalid @enderror" 
                                                id="days_of_not_employed" 
                                                name="days_of_not_employed" 
                                                value="{{ old('days_of_not_employed', $maternity->days_of_not_employed ?? '') }}" 
                                                placeholder="Enter days of not employed" 
                                                min="0" 
                                                required>
                                            @error('days_of_not_employed')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Days of Laid Off -->
                                        <div class="form-group col-md-4">
                                            <label for="days_of_laid_off">Days of Laid Off <span class="requiredClass">*</span>:</label>
                                            <input 
                                                type="number" 
                                                class="form-control @error('days_of_laid_off') is-invalid @enderror" 
                                                id="days_of_laid_off" 
                                                name="days_of_laid_off" 
                                                value="{{ old('days_of_laid_off', $maternity->days_of_laid_off ?? '') }}" 
                                                placeholder="Enter days of laid off" 
                                                min="0" 
                                                required>
                                            @error('days_of_laid_off')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                            
                                                                        
                                    

                                </div>

                                <br>

                                <!-- Submit and Cancel buttons -->
                                <div class="d-flex justify-content-center">

                                <button class="btn btn-dark" type="submit">{{ isset($edit) && $edit ? "Update" : "Save" }}</button>
                                <a href="{{ route('maternity-form.index') }}" class="btn btn-danger">Cancel</a>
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
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Other HTML code -->



<!-- Link to the custom JS for the maternity date picker -->
<script src="../assets/js/maternity_datepicker.js"></script>

<!-- Include Flatpickr JS -->


<div class="content-page">
    <div class="container-fluid">

      

        <div class="row">
              {{-- Display Validation Errors --}}
       
        
            <div class="col-sm-12">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="card shadow-lg border-0 rounded-lg mt-5">

                    {{-- Card Header --}}
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">
                            {{ isset($deduction) ? 'Edit Deduction & Bonus' : 'Add Deduction & Bonus' }}
                        </h4>
                    </div>

                    <div class="card-body">
                        <form id="deductionForm" 
                              action="{{ isset($deduction) ? route('deduction.storeOrUpdate', $deduction->ded_reg_id) : route('deduction.storeOrUpdate') }}" 
                              method="POST" novalidate>
                            @csrf

                            {{-- Hidden ID for Edit --}}
                            @if(isset($deduction))
                                <input type="hidden" name="ded_reg_id" value="{{ $deduction->ded_reg_id }}">
                            @endif

                            <div class="row">

                                {{-- Company --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()" required>
                                        <option value="" disabled selected>Select Group</option>
                                    </select>
                                    <label for="company" class="ps-4">Group Name<span class="requiredClass">*</span></label>
                                    @error('company')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Entity --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()" required>
                                        <option value="" disabled selected>Select Entity</option>
                                    </select>
                                    <label for="entity" class="ps-4">Entity Name<span class="requiredClass">*</span></label>
                                    @error('entity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Branch --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror" required>
                                        <option value="" disabled selected>Select Branch</option>
                                    </select>
                                    <label for="branch" class="ps-4">Branch Name<span class="requiredClass">*</span></label>
                                    @error('branch')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                              

                                {{-- Employee --}}
                                <div class="form-floating col-md-4 mb-3">
                                  <select id="employee_id" name="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required >
                                            <option value="" disabled>Select Employee</option>
                                            @if(isset($edit) && $edit && $deduction)
                                                <option value="{{ $deduction->employee_personal_id }}" selected>
                                                    {{ $deduction->employee_id }}
                                                </option>
                                            @endif
                                        </select>

                                    <label for="employee_id" class="ps-4">Employee ID<span class="requiredClass">*</span></label>
                                    @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Wage Start Date --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="date" class="form-control @error('wage_start_date') is-invalid @enderror" 
                                           id="wage_start_date" name="wage_start_date" 
                                           placeholder="Select Wage Start Date"
                                           value="{{ old('wage_start_date', $deduction->wage_start_date ?? '') }}" required>
                                    <label for="wage_start_date" class="ps-4">Wage Start Date<span class="requiredClass">*</span></label>
                                    @error('wage_start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Wage End Date --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="date" class="form-control @error('wage_end_date') is-invalid @enderror" 
                                           id="wage_end_date" name="wage_end_date" 
                                           placeholder="Select Wage End Date"
                                           value="{{ old('wage_end_date', $deduction->wage_end_date ?? '') }}" required>
                                    <label for="wage_end_date" class="ps-4">Wage End Date<span class="requiredClass">*</span></label>
                                    @error('wage_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Wages Payable --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="number" class="form-control @error('wages_payable') is-invalid @enderror" 
                                           id="wages_payable" name="wages_payable" 
                                           placeholder="Enter Wages Payable"
                                           value="{{ old('wages_payable', $deduction->wages_payable ?? '') }}" 
                                           min="0" step="1" required>
                                    <label for="wages_payable" class="ps-4">Wages Payable</label>
                                    @error('wages_payable')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Amount Deducted --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="number" class="form-control @error('amount_deducted') is-invalid @enderror" 
                                           id="amount_deducted" name="amount_deducted" 
                                           placeholder="Enter Amount Deducted"
                                           value="{{ old('amount_deducted', $deduction->amount_deducted ?? '') }}" 
                                           min="0" step="0.01" required>
                                    <label for="amount_deducted" class="ps-4">Amount Deducted</label>
                                    @error('amount_deducted')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Fault for Deduction --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control @error('fault_for_which_deduction_made') is-invalid @enderror" 
                                           id="fault_for_which_deduction_made" name="fault_for_which_deduction_made" 
                                           placeholder="Enter Fault for Deduction"
                                           value="{{ old('fault_for_which_deduction_made', $deduction->fault_for_which_deduction_made ?? '') }}" required>
                                    <label for="fault_for_which_deduction_made" class="ps-4">Fault for Deduction</label>
                                    @error('fault_for_which_deduction_made')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Date of Deduction --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="date" class="form-control @error('date_of_deduction') is-invalid @enderror" 
                                           id="date_of_deduction" name="date_of_deduction" 
                                           placeholder="Select Date of Deduction"
                                           value="{{ old('date_of_deduction', $deduction->date_of_deduction ?? '') }}" required>
                                    <label for="date_of_deduction" class="ps-4">Date of Deduction</label>
                                    @error('date_of_deduction')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Employee Cause --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control @error('emp_cause') is-invalid @enderror" 
                                           id="emp_cause" name="emp_cause" 
                                           placeholder="Enter Employee Cause"
                                           value="{{ old('emp_cause', $deduction->emp_cause ?? '') }}" required>
                                    <label for="emp_cause" class="ps-4">Employee Showed Cause</label>
                                    @error('emp_cause')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Amount Deduction & Purpose --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control @error('amount_deduction_utilized_purpose') is-invalid @enderror" 
                                           id="amount_deduction_utilized_purpose" name="amount_deduction_utilized_purpose" 
                                           placeholder="Enter Amount Deduction & Purpose"
                                           value="{{ old('amount_deduction_utilized_purpose', $deduction->amount_deduction_utilized_purpose ?? '') }}" required>
                                    <label for="amount_deduction_utilized_purpose" class="ps-4">Amount Deduction & Purpose</label>
                                    @error('amount_deduction_utilized_purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Date of Utilization --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="date" class="form-control @error('date_of_utilization') is-invalid @enderror" 
                                           id="date_of_utilization" name="date_of_utilization" 
                                           placeholder="Select Date of Utilization"
                                           value="{{ old('date_of_utilization', $deduction->date_of_utilization ?? '') }}" required>
                                    <label for="date_of_utilization" class="ps-4">Date of Utilization</label>
                                    @error('date_of_utilization')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Balance with Employer --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="number" class="form-control @error('balance_employer') is-invalid @enderror" 
                                           id="balance_employer" name="balance_employer" 
                                           placeholder="Enter Balance with Employer"
                                           value="{{ old('balance_employer', $deduction->balance_employer ?? '') }}" 
                                           min="0" step="0.01" required>
                                    <label for="balance_employer" class="ps-4">Balance with Employer</label>
                                    @error('balance_employer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Acts Approved --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control @error('acts_approved') is-invalid @enderror" 
                                           id="acts_approved" name="acts_approved" 
                                           placeholder="Enter Acts Approved"
                                           value="{{ old('acts_approved', $deduction->acts_approved ?? '') }}">
                                    <label for="acts_approved" class="ps-4">Acts Approved</label>
                                    @error('acts_approved')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-floating col-md-4 mb-3">
                                    <input type="number" class="form-control @error('bonus_exgratia_amount') is-invalid @enderror"
                                        id="bonus_exgratia_amount" name="bonus_exgratia_amount"
                                        placeholder="Enter Bonus Ex-gratia Amount"
                                        value="{{ old('bonus_exgratia_amount', $deduction->bonus_exgratia_amount ?? '') }}"
                                        min="0" step="0.01">
                                    <label for="bonus_exgratia_amount" class="ps-4">Bonus / Ex-gratia Amount</label>
                                    @error('bonus_exgratia_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="number" class="form-control @error('other_bonus_paid') is-invalid @enderror"
                                        id="other_bonus_paid" name="other_bonus_paid"
                                        placeholder="Enter Other Bonus Paid"
                                        value="{{ old('other_bonus_paid', $deduction->other_bonus_paid ?? '') }}"
                                        min="0" step="0.01">
                                    <label for="other_bonus_paid" class="ps-4">Other Bonus Paid</label>
                                    @error('other_bonus_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="number" class="form-control @error('total_bonus_paid') is-invalid @enderror"
                                            id="total_bonus_paid" name="total_bonus_paid"
                                            placeholder="Enter Total Bonus Paid"
                                            value="{{ old('total_bonus_paid', $deduction->total_bonus_paid ?? '') }}"
                                            min="0" step="0.01">
                                        <label for="total_bonus_paid" class="ps-4">Total Bonus Paid</label>
                                        @error('total_bonus_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('bonus_paid_date') is-invalid @enderror"
                                            id="bonus_paid_date" name="bonus_paid_date"
                                            value="{{ old('bonus_paid_date', $deduction->bonus_paid_date ?? '') }}">
                                        <label for="bonus_paid_date" class="ps-4">Bonus Paid Date</label>
                                        @error('bonus_paid_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="number" class="form-control @error('bonus_advance_amount') is-invalid @enderror"
                                                id="bonus_advance_amount" name="bonus_advance_amount"
                                                placeholder="Enter Bonus Advance Amount"
                                                value="{{ old('bonus_advance_amount', $deduction->bonus_advance_amount ?? '') }}"
                                                min="0" step="0.01">
                                            <label for="bonus_advance_amount" class="ps-4">Bonus Advance Amount</label>
                                            @error('bonus_advance_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="form-floating col-md-4 mb-3">
                                        <input type="date" class="form-control @error('bonus_advance_date') is-invalid @enderror"
                                            id="bonus_advance_date" name="bonus_advance_date"
                                            value="{{ old('bonus_advance_date', $deduction->bonus_advance_date ?? '') }}">
                                        <label for="bonus_advance_date" class="ps-4">Bonus Advance Date</label>
                                        @error('bonus_advance_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                    <input type="number" class="form-control @error('income_tax_deducted') is-invalid @enderror"
                                        id="income_tax_deducted" name="income_tax_deducted"
                                        placeholder="Enter Income Tax Deducted"
                                        value="{{ old('income_tax_deducted', $deduction->income_tax_deducted ?? '') }}"
                                        min="0" step="0.01">
                                    <label for="income_tax_deducted" class="ps-4">Income Tax Deducted</label>
                                    @error('income_tax_deducted')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Remarks --}}
                                <div class="form-floating col-md-4 mb-3">
                                    <input type="text" class="form-control @error('remarks') is-invalid @enderror" 
                                           id="remarks" name="remarks" 
                                           placeholder="Enter Remarks"
                                           value="{{ old('remarks', $deduction->remarks ?? '') }}" required>
                                    <label for="remarks" class="ps-4">Remarks<span class="requiredClass">*</span></label>
                                    @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                            </div> {{-- row end --}}

                            {{-- Submit Buttons --}}
                            <div class="form-group col-md-12 text-center mt-3">
                                <button class="btn btn-primary bg-dark" type="submit">
                                    {{ isset($deduction) ? 'Update' : 'Save' }}
                                </button>
                                <a href="{{ route('advance-amount.index') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div> {{-- card-body --}}
                </div> {{-- card --}}
            </div> {{-- col --}}
        </div> {{-- row --}}
    </div> {{-- container-fluid --}}
</div> {{-- content-page --}}

<style>
.requiredClass { color: red; }
</style>


<script src="{{ asset('assets/js/payroll.js') }}"></script>
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>
<script src="{{ asset('assets/js/branch-code.js') }}"></script>

@php
    $selectedCompanyId = old('company', $deduction->company_id ?? '');
    $selectedEntityId = old('entity', $deduction->company_entity_id ?? '');
    $selectedBranchId = old('branch', $deduction->branch_entity_id ?? '');
@endphp

@include('partials.selected-hierarchy')
@include('company.select_company_details')

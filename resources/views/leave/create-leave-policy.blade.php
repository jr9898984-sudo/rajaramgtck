@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Leave Policy</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('leave-policy.store') }}" method="POST">
        @csrf

        <div class="row">
            <!-- Company -->
            @include('states.state_wise_format',['showSearch' => false])

            <!-- Working Days Per Week -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Working Days Per Week</label>
                <select name="working_days" class="form-select" required>
                    <option value="5">5</option>
                    <option value="6">6</option>
                </select>
            </div>

            <!-- Leave Type -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Leave Type</label>
                <select name="leave_type_id" class="form-select" required>
                    @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Credit Method -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Credit Method</label>
                <select name="credit_method" class="form-select" required>
                    <option value="after_month">After Month</option>
                    <option value="together">Together</option>
                    <option value="after_year">After 1 Year</option>
                </select>
            </div>

            <!-- Leave Credit Timing -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Leave Credit Timing</label>
                <select name="leave_credit_timing" class="form-select" required>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                </select>
            </div>

            <!-- Credit for New Joiner -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Credit for New Joiner</label>
                <select name="credit_for_new_joiner" class="form-select" required>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                    <option value="after_probation">After Probation</option>
                    <option value="none">Not Applicable</option>
                </select>
            </div>

            <!-- Total Leave -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Total Leave</label>
                <input type="number" step="0.01" name="total_leave" class="form-control">
            </div>

            <!-- Eligibility -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Min Service Days</label>
                <input type="number" name="min_service_days" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Min Service Months</label>
                <input type="number" name="min_service_months" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Exclude Probation?</label>
                <select name="probation_excluded" class="form-select">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>

            <!-- Carry Forward -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Carry Forward Allowed?</label>
                <select name="carry_forward" id="carry_forward" class="form-select" x-model="carryForward" required>
                    <option value="1">Yes</option>
                    <option value="0" selected>No</option>
                </select>
            </div>

            <div class="col-md-4 mb-3" x-show="carryForward == '1'">
                <label class="form-label">Carry Forward Limit</label>
                <input type="number" step="0.01" name="carry_forward_limit" class="form-control"
                       x-bind:disabled="carryForward == '0'">
            </div>
        </div>

        <hr>

        <!-- Earned Leave Rules -->
        <div x-data="{ accrualRules: [{ min_days: '', leave: '' }] }">
            <h5 class="mb-2">Earned Leave Accrual Rules</h5>

            <template x-for="(rule, index) in accrualRules" :key="index">
                <div class="row mb-2">
                    <div class="col-md-5">
                        <input type="number" class="form-control"
                               :name="`earned_leave_rules[${index}][min_working_days]`"
                               placeholder="Min Working Days"
                               x-model="rule.min_days" required>
                    </div>

                    <div class="col-md-5">
                        <input type="number" step="0.01" class="form-control"
                               :name="`earned_leave_rules[${index}][earned_leave]`"
                               placeholder="Earned Leave"
                               x-model="rule.leave" required>
                    </div>

                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger"
                                @click="accrualRules.splice(index, 1)">
                            Remove
                        </button>
                    </div>
                </div>
            </template>

            <button type="button" class="btn btn-success mt-2"
                    @click="accrualRules.push({ min_days: '', leave: '' })">
                + Add Rule
            </button>
        </div>

        <hr>

        <!-- Submit -->
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Save Policy</button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="wrapper">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Container -->
        <div class="row justify-content-center">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">
                            Create Leave Policies
                        </h4>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="create-leave-policies">

                            <form action="{{ route('leave-policy.store') }}" method="POST">
                                @csrf

                                <div class="row">
                                    <!-- Company / Entity / Branch Dropdowns -->
                                    @include('states.state_wise_format',['showSearch' => false])
                                </div>

                                <hr>

                                <!-- Leave Policies Section -->
                                <div x-data="{
                                    leavePolicies: [{
                                        leave_type_id: '',
                                        working_days: '5',
                                        credit_method: 'after_month',
                                        leave_credit_timing: 'monthly',
                                        credit_for_new_joiner: 'monthly',
                                        total_leave: '',
                                        min_service_days: '',
                                        min_service_months: '',
                                        probation_excluded: 0,
                                        carry_forward: 0,
                                        carry_forward_limit: '',
                                        accrualRules: []
                                    }]
                                }">

                                    <template x-for="(policy, index) in leavePolicies" :key="index">
                                        <div class="card mb-3 border">
                                            <div class="card-header d-flex justify-content-between">
                                                <h5>Leave Policy - <span x-text="`#${index+1}`"></span></h5>
                                                <button type="button" class="btn btn-danger btn-sm"
                                                        @click="leavePolicies.splice(index, 1)">
                                                    Remove
                                                </button>
                                            </div>

                                            <div class="card-body row">
                                                <!-- Leave Type -->
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Leave Type</label>
                                                    <select class="form-select"
                                                            :name="`leave_policies[${index}][leave_type_id]`"
                                                            x-model="policy.leave_type_id" required>
                                                        <option value="">-- Select --</option>
                                                        @foreach($leaveTypes as $type)
                                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Working Days -->
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Working Days Per Week</label>
                                                    <select class="form-select"
                                                            :name="`leave_policies[${index}][working_days]`"
                                                            x-model="policy.working_days">
                                                        <option value="5">5</option>
                                                        <option value="6">6</option>
                                                    </select>
                                                </div>

                                                <!-- Credit Method -->
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Credit Method</label>
                                                    <select class="form-select"
                                                            :name="`leave_policies[${index}][credit_method]`"
                                                            x-model="policy.credit_method">
                                                        <option value="after_month">After Month</option>
                                                        <option value="together">Together</option>
                                                        <option value="after_year">After 1 Year</option>
                                                    </select>
                                                </div>

                                                <!-- Leave Credit Timing -->
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Leave Credit Timing</label>
                                                    <select class="form-select"
                                                            :name="`leave_policies[${index}][leave_credit_timing]`"
                                                            x-model="policy.leave_credit_timing">
                                                        <option value="monthly">Monthly</option>
                                                        <option value="yearly">Yearly</option>
                                                    </select>
                                                </div>

                                                <!-- Credit for New Joiner -->
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Credit for New Joiner</label>
                                                    <select class="form-select"
                                                            :name="`leave_policies[${index}][credit_for_new_joiner]`"
                                                            x-model="policy.credit_for_new_joiner">
                                                        <option value="monthly">Monthly</option>
                                                        <option value="yearly">Yearly</option>
                                                        <option value="after_probation">After Probation</option>
                                                        <option value="none">Not Applicable</option>
                                                    </select>
                                                </div>

                                                <!-- Total Leave -->
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Total Leave</label>
                                                    <input type="number" step="0.01" class="form-control"
                                                           :name="`leave_policies[${index}][total_leave]`"
                                                           x-model="policy.total_leave">
                                                </div>

                                                <!-- Eligibility -->
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Min Service Days</label>
                                                    <input type="number" class="form-control"
                                                           :name="`leave_policies[${index}][min_service_days]`"
                                                           x-model="policy.min_service_days">
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Min Service Months</label>
                                                    <input type="number" class="form-control"
                                                           :name="`leave_policies[${index}][min_service_months]`"
                                                           x-model="policy.min_service_months">
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Exclude Probation?</label>
                                                    <select class="form-select"
                                                            :name="`leave_policies[${index}][probation_excluded]`"
                                                            x-model="policy.probation_excluded">
                                                        <option value="0">No</option>
                                                        <option value="1">Yes</option>
                                                    </select>
                                                </div>

                                                <!-- Carry Forward -->
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Carry Forward Allowed?</label>
                                                    <select class="form-select"
                                                            :name="`leave_policies[${index}][carry_forward]`"
                                                            x-model="policy.carry_forward">
                                                        <option value="1">Yes</option>
                                                        <option value="0">No</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-4 mb-3" x-show="policy.carry_forward == 1">
                                                    <label class="form-label">Carry Forward Limit</label>
                                                    <input type="number" step="0.01" class="form-control"
                                                           :name="`leave_policies[${index}][carry_forward_limit]`"
                                                           x-model="policy.carry_forward_limit">
                                                </div>

                                                <!-- Accrual Rules -->
                                                <div class="col-md-12 mt-3" x-data="{ accrual: policy.accrualRules }">
                                                    <h6>Accrual Rules</h6>
                                                    <template x-for="(rule, rIndex) in accrual" :key="rIndex">
                                                        <div class="row mb-2">
                                                            <div class="col-md-5">
                                                                <input type="number" class="form-control"
                                                                       :name="`leave_policies[${index}][accrual_rules][${rIndex}][min_working_days]`"
                                                                       placeholder="Min Working Days"
                                                                       x-model="rule.min_working_days">
                                                            </div>

                                                            <div class="col-md-5">
                                                                <input type="number" step="0.01" class="form-control"
                                                                       :name="`leave_policies[${index}][accrual_rules][${rIndex}][earned_leave]`"
                                                                       placeholder="Earned Leave"
                                                                       x-model="rule.earned_leave">
                                                            </div>

                                                            <div class="col-md-2">
                                                                <button type="button" class="btn btn-danger"
                                                                        @click="accrual.splice(rIndex, 1)">
                                                                    Remove
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <button type="button" class="btn btn-success btn-sm mt-2"
                                                            @click="accrual.push({ min_working_days: '', earned_leave: '' })">
                                                        + Add Rule
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- Button to Add Another Leave Type -->
                                    <button type="button" class="btn btn-primary mt-3"
                                            @click="leavePolicies.push({
                                                leave_type_id: '',
                                                working_days: '5',
                                                credit_method: 'after_month',
                                                leave_credit_timing: 'monthly',
                                                credit_for_new_joiner: 'monthly',
                                                total_leave: '',
                                                min_service_days: '',
                                                min_service_months: '',
                                                probation_excluded: 0,
                                                carry_forward: 0,
                                                carry_forward_limit: '',
                                                accrualRules: []
                                            })">
                                        + Add Another Leave Type
                                    </button>
                                </div>

                                <hr>

                                <!-- Submit -->
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-success">Save All Policies</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
@endsection

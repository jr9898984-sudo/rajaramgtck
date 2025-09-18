@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Branch Leave Policies</h2>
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

    <a href="{{ route('leave-policy.create') }}" class="btn btn-primary mb-3">Create New Branch Leave Policy</a>
    
    <table class="table table-bordered table-striped" id="leavePoliciesTable">
        <thead>
            <tr>
                <th>Branch</th>
                <th>Leave Type</th>
                <th>Working Days</th>
                <th>Credit Method</th>
                <th>Credit Timing</th>
                <th>Credit for New Joiner</th>
                <th>Total Leave</th>
                <th>Min Service Days</th>
                <th>Min Service Months</th>
                <th>Probation Excluded</th>
                <th>Carry Forward</th>
                <th>Carry Forward Limit</th>
                <th>Accrual Rules</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leavePolicies as $policy)
                <tr>
                    <td>{{ $policy->branch->branch_name ?? '-' }}</td>
                    <td>{{ $policy->leaveType->name ?? '-' }}</td>
                    <td>{{ $policy->working_days }}</td>
                    <td>{{ $policy->credit_method }}</td>
                    <td>{{ $policy->leave_credit_timing }}</td>
                    <td>{{ $policy->credit_for_new_joiner }}</td>
                    <td>{{ $policy->total_leave }}</td>
                    <td>{{ $policy->min_service_days }}</td>
                    <td>{{ $policy->min_service_months }}</td>
                    <td>{{ $policy->probation_excluded ? 'Yes' : 'No' }}</td>
                    <td>{{ $policy->carry_forward ? 'Yes' : 'No' }}</td>
                    <td>{{ $policy->carry_forward_limit }}</td>
                    <td>
                        @if($policy->earnedAccrualRules->count())
                            <ul>
                                @foreach($policy->earnedAccrualRules as $rule)
                                    <li>Min Days: {{ $rule->min_working_days }}, Earned Leave: {{ $rule->earned_leave }}</li>
                                @endforeach
                            </ul>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.$ && $.fn.DataTable) {
            $('#leavePoliciesTable').DataTable();
        }
    });
</script>
@endsection

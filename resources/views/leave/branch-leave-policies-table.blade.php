@extends('layouts.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid px-4">
            <!-- Welcome Section -->
            <h1 class="mt-4">All Branch Leave Policies</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/All Branch Leave Policies</li>
            </ol>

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

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h2 class="card-title">All Branch Leave Policies List</h2>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="d-flex justify-content-end w-100 mb-4">
                                    <a href="{{ route('leave-policy.create') }}" class="btn btn-primary mb-3">Create New Branch Leave Policy</a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="leavePoliciesTable" data-datatable class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="leave-policies-info">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (window.$ && $.fn.DataTable) {
                    $('#leavePoliciesTable').DataTable();
                }
            });
        </script>
@endsection

@extends('layouts.app')

@section('content')

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">
            <!-- Page Header -->
            <h1 class="mt-4">Employee Assigned Leave Policies</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / Employee Assigned Leave Policies</li>
            </ol>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center bg-light">
                            <h4 class="card-title mb-0">Employee Assigned Leave Policies</h4>
                        </div>
                        <div class="card-body"> 

                            <div class="row mb-3">
                                <div class="col text-end">
                                    <a href="{{ route('assign-branch-leave.create') }}" class="btn btn-success mb-3">Assign Leave Policy</a>
                                </div>
                            </div>

                            <!-- Filter Form -->
                            <form action="{{ url('employee-assigned-leave') }}" method="GET">
                                <div class="row">
                                    <!-- Company Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Group Names"
                                            name="companySelect"
                                            :options="$companies"
                                            valueKey="company_id"
                                            displayKey="company_name"
                                            defaultOption="Select Group Name"
                                            :preselect="old('companySelect', request('companySelect', ''))"
                                            id="companySelect"
                                        />
                                    </div>

                                    <!-- Entity Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Entity Names"
                                            name="entitySelect"
                                            :options="[]"
                                            valueKey="company_entity_id"
                                            displayKey="entity_name"
                                            defaultOption="Select Entity Name"
                                            :disabled="true"
                                            id="entitySelect"
                                        />
                                    </div>

                                    <!-- Branch Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Branch Names"
                                            name="branchSelect"
                                            :options="[]"
                                            valueKey="branch_entity_id"
                                            displayKey="branch_name"
                                            defaultOption="Select Branch Name"
                                            :disabled="true"
                                            id="branchSelect"
                                        />
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    @if(request()->has('branchSelect'))
                                        <a href="{{ url('employee-assigned-leave') }}" class="btn btn-dark ms-2">List All</a>
                                    @endif
                                </div>
                            </form>

                            <!-- Employee Table -->
                            <div class="table-responsive">
                                <table id="employeeAssignedLeaveTable" data-datatable class="table table-striped table-bordered align-middle">
                                    <thead>
                                        <tr>
                                            <th>Employee ID</th>
                                            <th>Employee Name</th>
                                            <th>Branch</th>
                                            <th>Policy Group</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($employees as $emp)
                                            <tr>
                                                <td>{{ $emp->employee_id }}</td>
                                                <td>{{ $emp->employee_name }}</td>
                                                <td>{{ $emp->branch_name }}</td>
                                                <td>{{ $emp->policy_group_name ?? 'Not Assigned' }}</td>
                                                <td>
                                                    <a href="{{ route('employee-assigned-leave.edit', $emp->employee_personal_id) }}" class="btn btn-sm btn-primary">Edit</a>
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
            <br>
        </div>
    </div>
</div>

@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif
<script src="{{ asset('assets/js/company-entity-branch.js') }}?v={{ filemtime(public_path('assets/js/company-entity-branch.js')) }}"></script>

@endsection

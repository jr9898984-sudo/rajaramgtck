@extends('layouts.app')
@section('content')
    <div class="wrapper">
        <div class="content-page">
            <div class="container-fluid px-4">
                <!-- Welcome Section -->
                <h1 class="mt-4">Policy Groups</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard / Policy Groups</li>
                </ol>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row">
                    <div class="col-sm-12">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center bg-light">
                                <div class="header-title">
                                    <h4 class="card-title mb-0">Policy Groups List</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col text-end">
                                        <a href="{{ route('policy-groups.create') }}" class="btn btn-primary mb-3">Create Policy Group</a>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="policy-groups" data-datatable class="table table-striped table-bordered align-middle"
                                        role="grid" aria-describedby="policy-group-page-info">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Branch</th>
                                                <th>Name</th>
                                                <th>Description</th>
                                                <th>Leave Policies</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($groups as $group)
                                                <tr>
                                                    <td>{{ $group->id }}</td>
                                                    <td>{{ $group->branch->branch_name ?? '' }}</td>
                                                    <td>{{ $group->name }}</td>
                                                    <td>{{ $group->description }}</td>
                                                    <td>
                                                        @foreach($group->leaveTypes as $type)
                                                            <span class="badge bg-info">
                                                                {{ $type->companyLeavePolicy->leaveType->name ?? $type->company_leave_policy_id }}
                                                                (for {{ $type->companyLeavePolicy->working_days }} Working Days)
                                                            </span>
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('policy-groups.edit', $group->id) }}" class="btn btn-sm btn-warning">Edit</a>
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
        </div>
    </div>
@endsection
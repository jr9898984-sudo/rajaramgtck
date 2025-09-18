@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Policy Groups</h2>
    <a href="{{ route('policy-groups.create') }}" class="btn btn-primary mb-3">Create Policy Group</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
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
                            <span class="badge bg-info">{{ $type->companyLeavePolicy->leaveType->name ?? $type->company_leave_policy_id }} (for {{ $type->companyLeavePolicy->working_days }} Working Days)</span>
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
@endsection

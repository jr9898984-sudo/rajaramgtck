@extends('layouts.app')

@section('content')
<div class="wrapper">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row justify-content-center">
        <div class="col-sm-12">
            <div class="card shadow-lg border-0 rounded-lg mt-5">
                <!-- Card Header -->
                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">
                        Edit Assigned Leave Policy for Employee
                    </h4>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <form method="POST" action="{{ route('employee-assigned-leave.update', $employee->employee_personal_id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Employee ID</label>
                            <input type="text" class="form-control" value="{{ $employee->employee_id }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Employee Name</label>
                            <input type="text" class="form-control" value="{{ $employee->employee_name }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Branch</label>
                            <input type="text" class="form-control" value="{{ $employee->branch_name }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Policy Group</label>
                            <select name="policy_group_id" class="form-select" required>
                                <option value="">Select Policy Group</option>
                                @foreach($policyGroups as $group)
                                    <option value="{{ $group->id }}" {{ $employee->policy_group_id == $group->id ? 'selected' : '' }}> {{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- col-sm-12 -->
    </div> <!-- row -->
</div> <!-- wrapper -->
@endsection

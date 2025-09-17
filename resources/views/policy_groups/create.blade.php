@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Policy Group</h2>
    <form method="POST" action="{{ route('policy-groups.store') }}">
        @csrf
        <div class="mb-3">
            <label for="branch_id" class="form-label">Branch</label>
            <select name="branch_id" id="branch_id" class="form-select" required>
                <option value="">Select Branch</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->branch_entity_id }}">{{ $branch->branch_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="leave_policy_ids" class="form-label">Leave Policies</label>
            <select name="leave_policy_ids[]" id="leave_policy_ids" class="form-select" multiple required>
                @foreach($leavePolicies as $policy)
                    <option value="{{ $policy->id }}">{{ $policy->leave_type_id }} ({{ $policy->id }})</option>
                @endforeach
            </select>
            <small class="form-text text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple policies.</small>
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
@endsection

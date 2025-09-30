@extends('layouts.app')

@section('content')
<div class="wrapper">
    <div class="row justify-content-center">
        <div class="col-sm-12">
            <div class="card shadow-lg border-0 rounded-lg mt-5">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">Edit Policy Group</h4>
                </div>
                <div class="card-body">
                    <div class="edit-policy-group">   
                        <form method="POST" action="{{ route('policy-groups.update', $group->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="branch_id" class="form-label">Branch</label>
                                <input type="text" class="form-control" value="{{ $group->branch->branch_name }}" disabled>
                                <input type="hidden" name="branch_id" value="{{ $group->branch_id }}">
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" id="name" class="form-control"   value="{{ $group->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control">{{ $group->description }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="leave_policy_ids" class="form-label">Leave Policies</label>
                                <select name="leave_policy_ids[]" id="leave_policy_ids" class="form-select" multiple required>
                                    @foreach($leavePolicies as $policy)
                                        <option value="{{ $policy->id }}" @if($group->leaveTypes->pluck('company_leave_policy_id')->contains($policy->id))   selected   @endif> {{ $policy->leaveType->name ?? 'Leave' }}(for {{ $policy->working_days }} Working Days)</option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple policies.</small>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
@endsection

@extends('layouts.app')

@section('content')
    <div class="wrapper">
        <div class="row justify-content-center">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">
                            Create Policy Group
                        </h4>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="create-leave-policies">
                            <form method="POST" action="{{ route('policy-groups.store') }}">
                                @csrf
                                @include('states.state_wise_format', ['showSearch' => false])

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
                                    </select>
                                    <small class="form-text text-muted">
                                        Hold Ctrl (Windows) or Command (Mac) to select multiple policies.
                                    </small>
                                </div>

                                <button type="submit" class="btn btn-primary">Create</button>
                            </form>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    var branchSelect = document.getElementById('branch');
                                    var leavePolicySelect = document.getElementById('leave_policy_ids');
                                    if (branchSelect && leavePolicySelect) {
                                        branchSelect.addEventListener('change', function() {
                                            var branchId = this.value;
                                            leavePolicySelect.innerHTML = '<option>Loading...</option>';
                                            fetch('/policy-groups/branch-leave-policies?branch_id=' + branchId)
                                                .then(response => response.json())
                                                .then(data => {
                                                    leavePolicySelect.innerHTML = '';
                                                    if (data.length === 0) {
                                                        leavePolicySelect.innerHTML = '<option disabled>No leave policies found for this branch</option>';
                                                    } else {
                                                        data.forEach(function(policy) {
                                                            var name = policy.leave_type && policy.leave_type.name ? policy.leave_type.name : 'Leave';
                                                            var option = document.createElement('option');
                                                            option.value = policy.id;
                                                            option.textContent = name + ' (for ' + policy.working_days + ' Working Days)';
                                                            leavePolicySelect.appendChild(option);
                                                        });
                                                    }
                                                });
                                        });
                                    }
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    

@endsection

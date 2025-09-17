@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Assign Leave Policy to Branch Employees</h2>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('assign-branch-leave.store') }}">
            @csrf
            <div class="mb-3">
                @include('states.state_wise_format', ['showSearch' => false])
            </div>

            <div class="mb-3">
                <label for="employee_ids" class="form-label">Select Employees</label>
                <select name="employee_ids[]" id="employee_ids" class="form-select" multiple required>

                </select>
                <small class="form-text text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple
                    employees.</small>
            </div>
            <div class="mb-3">
                <label for="leave_policy_id" class="form-label">Select Leave Policy</label>
                <select name="leave_policy_id" id="leave_policy_id" class="form-select" required>
                    <option value="">Choose Policy</option>

                </select>
            </div>
            <button type="submit" class="btn btn-primary">Assign Leave Policy</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const branchSelect = document.querySelector('[name="branch"]');
            const employeeSelect = document.getElementById('employee_ids');
            const policySelect = document.getElementById('leave_policy_id');
            branchSelect && branchSelect.addEventListener('change', function () {
                const branchId = this.value;
                fetch('/assign-branch-leave/get-branch-data?branch_id=' + branchId)
                    .then(response => response.json())
                    .then(data => {
                        // Update employees
                        employeeSelect.innerHTML = '';
                        data.employees.forEach(emp => {
                            const opt = document.createElement('option');
                            opt.value = emp.employee_id;
                            opt.textContent = emp.emp_company_id + " " + emp.employee_name;
                            employeeSelect.appendChild(opt);
                        });
                        // Update leave policies
                        policySelect.innerHTML = '<option value="">Choose Policy</option>';
                        data.leavePolicies.forEach(policy => {
                            const opt = document.createElement('option');
                            opt.value = policy.id;
                            opt.textContent = (policy.leave_type_id ? 'Type ' + policy.leave_type_id : 'Policy') + ' (' + policy.id + ')';
                            policySelect.appendChild(opt);
                        });
                    });
            });
        });
    </script>
@endsection

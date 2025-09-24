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
                        Assign Leave Policy to Branch Employees
                    </h4>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <form method="POST" action="{{ route('assign-branch-leave.store') }}">
                        @csrf
                        <div class="mb-3">
                            @include('states.state_wise_format', ['showSearch' => false])
                        </div>

                        <div class="mb-3">
                            <label for="employee_ids" class="form-label">Select Employees</label>
                            <select name="employee_ids[]" id="employee_ids" class="form-select" multiple required>
                            </select>
                            <small class="form-text text-muted">
                                Hold Ctrl (Windows) or Command (Mac) to select multiple employees.
                            </small>
                        </div>
                        <div class="mb-3">
                            <label for="policy_group_id" class="form-label">Select Policy Group</label>
                            <select name="policy_group_id" id="policy_group_id" class="form-select" required>
                                <option value="">Choose Policy Group</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Assign Leave Policy</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const branchSelect = document.querySelector('[name="branch"]');
        const employeeSelect = document.getElementById('employee_ids');
        const policyGroupSelect = document.getElementById('policy_group_id');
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
                    // Update policy groups
                    policyGroupSelect.innerHTML = '<option value="">Choose Policy Group</option>';
                    data.policyGroups.forEach(group => {
                        const opt = document.createElement('option');
                        opt.value = group.id;
                        opt.textContent = group.name + ' (' + group.id + ')';
                        policyGroupSelect.appendChild(opt);
                    });
                });
        });
    });
</script>
@endsection

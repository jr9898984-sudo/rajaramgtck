@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>{{ isset($register) ? 'Edit' : 'Create' }} Company Wise Register</h2>
        @php
            $isEdit = isset($register);
        @endphp
        <form
            action="{{ $isEdit ? route('company_wise_register.update', $register->id) : route('company_wise_register.store') }}"
            method="POST">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif
            <div class="row">
                <!-- State Dropdown -->
                <div class="form-floating col-md-4 mb-3">
                    <select id="state" name="state" class="form-control" onchange="populateCompanyDropdown()">
                        <option value="">Select State</option>
                        @foreach($states ?? [] as $state)
                            <option value="{{ $state->id }}" {{ $isEdit && $register->state_id == $state->id ? 'selected' : '' }}>
                                {{ $state->state_name }}</option>
                        @endforeach
                    </select>
                    <label for="state" class="ps-4">State</label>
                </div>
                <!-- Company Dropdown -->
                <div class="form-floating col-md-4 mb-3">
                    <select id="company" name="company" class="form-control" onchange="updateEntityDropdown()">
                        <option value="">Select Group</option>
                        @if($isEdit)
                            @foreach($companies ?? [] as $company)
                                <option value="{{ $company->company_id }}" {{ $register->company_id == $company->company_id ? 'selected' : '' }}>{{ $company->company_name }}</option>
                            @endforeach
                        @endif
                    </select>
                    <label for="company" class="ps-4">Group Name</label>
                </div>
                <!-- Entity Dropdown -->
                <div class="form-floating col-md-4 mb-3">
                    <select id="entity" name="entity" class="form-control" onchange="updateBranchDropdown()">
                        <option value="">Select Entity</option>
                        @if ($isEdit)
                            @foreach($entities ?? [] as $entity)
                                <option value="{{ $entity->company_entity_id }}" {{ $register->company_entity_id == $entity->company_entity_id ? 'selected' : '' }}>
                                    {{ $entity->entity_name }}</option>
                            @endforeach
                        @endif
                    </select>
                    <label for="entity" class="ps-4">Entity Name</label>
                </div>
                <!-- Branch Dropdown -->
                <div class="form-floating col-md-4 mb-3">
                    <select id="branch_id" name="branch_id" class="form-control" required>
                        <option value="">Select Branch</option>
                        @if ($isEdit)
                            @foreach($branches ?? [] as $branch)
                                <option value="{{ $branch->branch_entity_id }}" {{ $register->branch_id == $branch->branch_entity_id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                            @endforeach

                        @endif
                    </select>
                    <label for="branch_id" class="ps-4">Branch Name</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="state_wise_register_option_id" class="form-label">Register Name</label>
                <select name="state_wise_register_option_id[]" id="state_wise_register_option_id"
                     class="form-control" multiple required>
                    @if ($isEdit)
                        @php $selectedRegisters = $register['selected_registers'] ?? []; @endphp
                        @foreach($options as $option)
                            <option value="{{ $option->id }}" {{ in_array($option->id, $selectedRegisters) ? 'selected' : '' }}>{{ $option->register_name }}</option>
                        @endforeach
                    @else
                        @foreach($options as $option)
                            <option value="{{ $option->id }}">{{ $option->register_name }}</option>
                        @endforeach
                    @endif
                </select>
                <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple registers.</small>
            </div>
            <button type="submit" class="btn btn-success">{{ $isEdit ? 'Update' : 'Save' }}</button>
            <a href="{{ route('company_wise_register.index') }}" class="btn btn-secondary">Cancel</a>
            @push('scripts')
                <script>

                    function updateRegisterDropdown() {
                        var registerSelect = document.getElementById("state_wise_register_option_id");
                        registerSelect.innerHTML = ""; // Clear existing options
                        var register = @json($options);
                        var state_id = document.getElementById("state").value;
                        var selectedRegisters = @json($register['selected_registers'] ?? []);
                        register.forEach(function(opt) {
                            if (opt.state_id == state_id || opt.state_id == 0) {
                                var option = document.createElement("option");
                                option.value = opt.id;
                                option.text = opt.register_name;
                                if (selectedRegisters.includes(opt.id)) {
                                    option.selected = true;
                                }
                                registerSelect.appendChild(option);
                            }
                        });
                    }

                    function populateCompanyDropdown() {
                        var stateId = document.getElementById("state").value;
                        var companySelect = document.getElementById("company");
                        companySelect.innerHTML = '<option value="">Select Group</option>'; // Reset company dropdown

                        if (stateId) {
                            // Fetch companies based on selected state
                            var companies = @json($companies);
                            companies.forEach(company => {
                                if (company.state_id == stateId) {
                                    var option = document.createElement("option");
                                    option.value = company.company_id;
                                    option.text = company.company_name;
                                    companySelect.appendChild(option);
                                }
                            });
                        }
                        updateRegisterDropdown();
                    }

                    function updateEntityDropdown() {
                        var companyId = document.getElementById("company").value;
                        var entitySelect = document.getElementById("entity");
                        var entity = @json($entities);
                        entity.forEach(entity => {
                            if (entity.company_id == companyId) {
                                var option = document.createElement("option");
                                option.value = entity.company_entity_id;
                                option.text = entity.entity_name;
                                entitySelect.appendChild(option);
                            }
                        });
                        // Fetch entities based on selected company
                    }

                    function updateBranchDropdown() {
                        var entityId = document.getElementById("entity").value;
                        var branchSelect = document.getElementById("branch_id");
                        var branch = @json($branches);
                        branch.forEach(branch => {
                            if (branch.branch_entity_id == entityId) {
                                var option = document.createElement("option");
                                option.value = branch.branch_entity_id;
                                option.text = branch.branch_name;
                                branchSelect.appendChild(option);
                            }
                        });
                        // Fetch branches based on selected entity
                    }
                    // JS logic to populate company/entity/branch dropdowns using AJAX
                    // You can copy from state_wise_format.blade.php or reuse its JS
                </script>
            @endpush
        </form>
    </div>
@endsection

@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>{{ isset($form) ? 'Edit' : 'Create' }} Company Wise Forms</h2>
        @php
            $isEdit = isset($form);
            $form = json_decode(json_encode($form), false);
            $selectedForms = $isEdit ? $form->assigned_forms : [];
        @endphp


        <form
            action="{{ $isEdit ? route('company_wise_form.update', $form->branch_entity_id) : route('company_wise_form.store') }}"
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
                            <option value="{{ $state->id }}" {{ $isEdit && $form->state_id == $state->id ? 'selected' : '' }}>
                                {{ $state->state_name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="state" class="ps-4">State</label>
                </div>
                <!-- Company Dropdown -->
                <div class="form-floating col-md-4 mb-3">
                    <select id="company" name="company" class="form-control" onchange="updateEntityDropdown()">
                        <option value="">Select Group</option>
                        @if ($isEdit)
                            @foreach($companies ?? [] as $company)
                                <option value="{{ $company->company_id }}" {{ $isEdit && $form->company_id == $company->company_id ? 'selected' : '' }}>{{ $company->company_name }}</option>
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
                                <option value="{{ $entity->company_entity_id }}" {{ $isEdit && $form->company_entity_id == $entity->company_entity_id ? 'selected' : '' }}>
                                    {{ $entity->entity_name }}
                                </option>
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
                                <option value="{{ $branch->branch_entity_id }}" {{ $isEdit && $form->branch_id == $branch->branch_entity_id ? 'selected' : '' }}>{{ $branch->branch_name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <label for="branch_id" class="ps-4">Branch Name</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="state_wise_form_id" class="form-label">Form Name</label>
                <select name="state_wise_form_id[]" id="state_wise_form_id" class="form-control" multiple required>
                    @if ($isEdit)


                        @foreach($options as $option)
                            <option value="{{ $option->id }}" {{ $isEdit && in_array($option->id, $selectedForms) ? 'selected' : '' }}>{{ $option->form_name }}</option>
                        @endforeach
                    @endif
                </select>
                <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple forms.</small>
            </div>
            <button type="submit" class="btn btn-success">{{ $isEdit ? 'Update' : 'Save' }}</button>
            <a href="{{ route('company_wise_form.index') }}" class="btn btn-secondary">Cancel</a>
            @push('scripts')
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var isEdit = {{ isset($form) ? 'true' : 'false' }};
                        if (isEdit) {
                            // Trigger state dropdown
                            if (document.getElementById('state')) {
                                populateCompanyDropdown();
                                document.getElementById('state').dispatchEvent(new Event('change'));
                            }
                            // Trigger company dropdown
                            if (document.getElementById('company')) {
                                updateEntityDropdown();
                                document.getElementById('company').dispatchEvent(new Event('change'));
                            }
                            // Trigger entity dropdown
                            if (document.getElementById('entity')) {
                                updateBranchDropdown();
                                document.getElementById('entity').dispatchEvent(new Event('change'));
                            }
                        }
                    });
                    function updateRegisterDropdown() {
                        var registerSelect = document.getElementById("state_wise_form_id");
                        registerSelect.innerHTML = ""; // Clear existing options
                        var register = @json($options);
                        var selectedForms = @json($selectedForms);
                        var state_id = document.getElementById("state").value;
                        register.forEach(function(form) {
                            if (form.state_id == state_id || form.state_id == 0) {
                                var option = document.createElement("option");
                                option.value = form.id;
                                option.text = form.form_name;
                                if (selectedForms.includes(form.id)) {
                                    option.selected = true;
                                }
                                registerSelect.appendChild(option);
                            }
                        });
                    }

                    function populateCompanyDropdown() {
                        var stateId = document.getElementById("state").value;
                        var companySelect = document.getElementById("company");
                        companySelect.innerHTML = '<option value="">Select Groups</option>'; // Reset company dropdown
                        var selectedCompanyId = {{ $isEdit ? $form->company_id : 'null' }};
                        if (stateId) {
                            // Fetch companies based on selected state
                            var companies = @json($companies);
                            companies.forEach(company => {
                                if (company.state_id == stateId) {
                                    var option = document.createElement("option");
                                    option.value = company.company_id;
                                    option.text = company.company_name;
                                    if(company.company_id == selectedCompanyId) {
                                        option.selected = true; // Select the option if it matches the current value
                                    }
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
                        var selectedEntityId = {{ $isEdit ? $form->company_entity_id : 'null' }};
                        entitySelect.innerHTML = '<option value="">Select Entity</option>'; // Reset entity dropdown
                        entity.forEach(entity => {
                            if (entity.company_id == companyId) {
                                var option = document.createElement("option");
                                option.value = entity.company_entity_id;
                                option.text = entity.entity_name;
                                if(entity.company_entity_id == selectedEntityId) {
                                    option.selected = true; // Select the option if it matches the current value
                                }
                                entitySelect.appendChild(option);
                            }
                        });
                        // Fetch entities based on selected company
                    }

                    function updateBranchDropdown() {
                        var entityId = document.getElementById("entity").value;
                        var branchSelect = document.getElementById("branch_id");
                        var branch = @json($branches);
                        var selectedBranchId = {{ $isEdit ? $form->branch_id : 'null' }};
                        branchSelect.innerHTML = '<option value="">Select Branch</option>'; // Reset branch dropdown
                        branch.forEach(branch => {
                            if (branch.company_entity_id == entityId) {
                                var option = document.createElement("option");
                                option.value = branch.branch_entity_id;
                                option.text = branch.branch_name;
                                if(branch.branch_entity_id == selectedBranchId) {
                                    option.selected = true; // Select the option if it matches the current value
                                }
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

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Company Hierarchy</h4>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <div class="container mt-5">
                        @if (!empty($companies) && count($companies) > 0)
                            <div class="row">
                                <x-company_hierarchy_dropdown
                                    label="Group Names"
                                    name="companySelect"
                                    :options="$companies"
                                    valueKey="company_id"
                                    displayKey="company_name"
                                    defaultOption="Select Group Name"
                                    colSize="4"
                                    :oldName="old('company_id', isset($companyData) ? $companyData->company_id : '')"  
                                />

                                <x-company_hierarchy_dropdown
                                    label="Entity Names"
                                    name="entitySelect"
                                    :options="[]" 
                                    valueKey="company_entity_id"
                                    displayKey="entity_name"
                                    defaultOption="Select Entity Name"
                                    :disabled="true"
                                    :oldName="old('company_entity_id', isset($companyData) ? $companyData->company_entity_id : '')"  
                                />

                                <x-company_hierarchy_dropdown
                                    label="Branch Names"
                                    name="branchSelect"
                                    :options="[]"  
                                    valueKey="company_branch_id"
                                    displayKey="branch_name"
                                    defaultOption="Select Branch Name"
                                    :disabled="true"
                                    :oldName="old('company_branch_id', isset($companyData) ? $companyData->company_branch_id : '')" 
                                />
                            </div>
                        @else
                            <p class="text-center">No company hierarchy data available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const companyData = @json($companies);

</script>

<!-- Link to the external JavaScript file -->
<script src="{{ asset('assets/js/company-hierarchy.js') }}"></script>



<x-company_hierarchy_dropdown
        label="Group Names"
        name="companySelect"
        :options="$companies"
        valueKey="company_id"
        displayKey="company_name"
        defaultOption="Select Group Name"
        colSize="3"
        :oldName="old('company_id')"
    />

<x-company_hierarchy_dropdown
        label="Entity Names"
        name="entitySelect"
        :options="[]"
        valueKey="company_entity_id"
        displayKey="entity_name"
        defaultOption="Select Entity Name"
        :disabled="true"
        colSize="3"
        :oldName="old('company_entity_id')"
    />

<x-company_hierarchy_dropdown
        label="Branch Names"
        name="branchSelect"
        :options="[]"
        valueKey="company_branch_id"
        displayKey="branch_name"
        defaultOption="Select Branch Name"
        :disabled="true"
        colSize="3"
        :oldName="old('company_branch_id')"
    />

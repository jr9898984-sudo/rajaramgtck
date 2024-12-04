// Helper function to populate dropdowns
function populateSelect(selectId, options, valueKey, displayKey) {
    const select = document.getElementById(selectId);
    select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`;  // Set default option
    options.forEach(option => {
        const opt = document.createElement('option');
        opt.value = option[valueKey];
        opt.textContent = option[displayKey];
        select.appendChild(opt);
    });
}

// Handle company selection
document.getElementById('companySelect').addEventListener('change', function() {
    const companyId = this.value;
    const entitySelect = document.getElementById('entitySelect');
    const branchSelect = document.getElementById('branchSelect');
    
    // Enable or disable entitySelect based on company selection
    entitySelect.disabled = !companyId;

    // If company is selected, populate entity dropdown
    if (companyId) {
        const selectedCompany = companyData.find(company => company.company_id == companyId);
        if (selectedCompany) {
            populateSelect('entitySelect', selectedCompany.entities, 'company_entity_id', 'entity_name');
        }
    }

    // Reset branchSelect
    branchSelect.innerHTML = '<option value="">Select Branch</option>';
    branchSelect.disabled = true;  // Disable branch dropdown if no entity is selected
});

// Handle entity selection
document.getElementById('entitySelect').addEventListener('change', function() {
    const entityId = this.value;
    const branchSelect = document.getElementById('branchSelect');
    const companyId = document.getElementById('companySelect').value;

    // Enable or disable branchSelect based on entity selection
    branchSelect.disabled = !entityId;

    // If entity is selected, populate branch dropdown
    if (entityId) {
        const selectedCompany = companyData.find(company => company.company_id == companyId);
        if (selectedCompany) {
            const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
            if (selectedEntity) {
                populateSelect('branchSelect', selectedEntity.branches, 'company_branch_id', 'branch_name');
            }
        }
    }
});

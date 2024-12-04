// Get the company data from the server side

// Helper function to populate dropdowns
function populateSelect(selectId, options, valueKey, displayKey) {
    const select = document.getElementById(selectId);
    select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`;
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
    entitySelect.disabled = branchSelect.disabled = !companyId;
    if (companyId) {
        const selectedCompany = companyData.find(company => company.company_id == companyId);
        populateSelect('entitySelect', selectedCompany.entities, 'company_entity_id', 'entity_name');
    }
    branchSelect.innerHTML = '<option value="">Select Branch</option>';
});

// Handle entity selection
document.getElementById('entitySelect').addEventListener('change', function() {
    const entityId = this.value;
    const branchSelect = document.getElementById('branchSelect');
    branchSelect.disabled = !entityId;
    if (entityId) {
        const selectedCompany = companyData.find(company => company.company_id == document.getElementById('companySelect').value);
        const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
        populateSelect('branchSelect', selectedEntity.branches, 'company_branch_id', 'branch_name');
    }
});

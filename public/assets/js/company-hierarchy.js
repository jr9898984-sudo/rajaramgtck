(function () {
    // Helper function to populate dropdowns
    function populateSelect(selectId, options, valueKey, displayKey) {
        const select = document.getElementById(selectId);
        if (!select) return; // Safeguard if the select element doesn't exist

        select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`; // Set default option
        options.forEach(option => {
            const opt = document.createElement('option');
            opt.value = option[valueKey];
            opt.textContent = option[displayKey];
            select.appendChild(opt);
        });
    }

    // Handle company selection
    const companySelect = document.getElementById('companySelect');
    if (companySelect) {
        companySelect.addEventListener('change', function () {
            const companyId = this.value;
            const entitySelect = document.getElementById('entitySelect');
            const branchSelect = document.getElementById('branchSelect');

            if (entitySelect) entitySelect.disabled = !companyId;

            // If company is selected, populate entity dropdown
            if (companyId) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany && entitySelect) {
                    populateSelect('entitySelect', selectedCompany.entities, 'company_entity_id', 'entity_name');
                }
            }

            // Reset branchSelect
            if (branchSelect) {
                branchSelect.innerHTML = '<option value="">Select Branch</option>';
                branchSelect.disabled = true; // Disable branch dropdown if no entity is selected
            }
        });
    }

    // Handle entity selection
    const entitySelect = document.getElementById('entitySelect');
    if (entitySelect) {
        entitySelect.addEventListener('change', function () {
            const entityId = this.value;
            const branchSelect = document.getElementById('branchSelect');
            const companyId = document.getElementById('companySelect')?.value;

            if (branchSelect) branchSelect.disabled = !entityId;

            // If entity is selected, populate branch dropdown
            if (entityId && companyId) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany) {
                    const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
                    if (selectedEntity && branchSelect) {
                        populateSelect('branchSelect', selectedEntity.branches, 'company_branch_id', 'branch_name');
                    }
                }
            }
        });
    }
})();

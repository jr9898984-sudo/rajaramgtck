(function () {
    // Function to populate a select dropdown
    function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
        const select = document.getElementById(selectId);
        if (!select) return; // Safeguard if the select element doesn't exist

        select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`; // Default option

        options.forEach(option => {
            const opt = document.createElement('option');
            opt.value = option[valueKey];
            opt.textContent = option[displayKey];

            // Pre-select if option matches selected value
            if (option[valueKey] == selectedValue) {
                opt.selected = true;
            }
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

            // Enable/Disable entity select based on company selection
            if (entitySelect) entitySelect.disabled = !companyId;

            if (companyId) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany && entitySelect) {
                    populateSelect('entitySelect', selectedCompany.entities, 'company_entity_id', 'entity_name', selectedCompany.selected_entity_id);
                }
            }

            // Reset and disable branch select
            if (branchSelect) {
                branchSelect.innerHTML = '<option value="">Select Branch</option>';
                branchSelect.disabled = true;
            }
        });
    }

    // Handle entity selection
    const entitySelect = document.getElementById('entitySelect');
    if (entitySelect) {
        entitySelect.addEventListener('change', function () {
            const entityId = this.value;
            const branchSelect = document.getElementById('branchSelect');
            const companyId = document.getElementById('companySelect').value;

            // Enable/Disable branch select based on entity selection
            if (branchSelect) branchSelect.disabled = !entityId;

            if (entityId && companyId) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany) {
                    const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
                    if (selectedEntity && branchSelect) {
                        populateSelect('branchSelect', selectedEntity.branches, 'company_branch_id', 'branch_name', selectedEntity.selected_branch_id);
                    }
                }
            }
        });
    }

    // Preselect values if available
    const preselectedCompanyId = companySelect?.value || (companySelect && companySelect.getAttribute('data-preselect'));
    const preselectedEntityId = entitySelect?.value || (entitySelect && entitySelect.getAttribute('data-preselect'));
    const preselectedBranchId = document.getElementById('branchSelect')?.value || (document.getElementById('branchSelect') && document.getElementById('branchSelect').getAttribute('data-preselect'));

    // Trigger change event to populate cascading dropdowns
    if (preselectedCompanyId) {
        companySelect.value = preselectedCompanyId;
        companySelect.dispatchEvent(new Event('change'));
    }

    if (preselectedEntityId) {
        entitySelect.value = preselectedEntityId;
        entitySelect.dispatchEvent(new Event('change'));
    }

    if (preselectedBranchId) {
        const branchSelect = document.getElementById('branchSelect');
        branchSelect.value = preselectedBranchId;
    }
})();

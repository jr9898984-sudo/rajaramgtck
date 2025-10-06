(function () {
    function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
        const select = document.getElementById(selectId);
        if (!select) return;

        select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`;

        if (!Array.isArray(options)) options = Object.values(options);

        options.forEach(option => {
            const opt = document.createElement('option');
            opt.value = option[valueKey];
            opt.textContent = option[displayKey];
            select.appendChild(opt);
        });

        if (selectedValue) select.value = selectedValue;
    }

    const companySelect = document.getElementById('companySelect');
    const entitySelect = document.getElementById('entitySelect');
    const branchSelect = document.getElementById('branchSelect');

    function resetDropdown(select, placeholder) {
        if (select) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
            select.disabled = true;
        }
    }

    function populateEntityAndBranch(preEntity = null, preBranch = null) {
        const companyId = companySelect.value;

        // Reset entity and branch first
        resetDropdown(entitySelect, 'Select Entity');
        resetDropdown(branchSelect, 'Select Branch');

        if (companyId) {
            const selectedCompany = companyData.find(c => c.company_id == companyId);
            if (selectedCompany && entitySelect) {
                entitySelect.disabled = false;
                populateSelect('entitySelect', selectedCompany.entities, 'company_entity_id', 'entity_name', preEntity);

                // Populate branch if entity is preselected
                if (preEntity && branchSelect) {
                    const selectedEntityObj = selectedCompany.entities.find(e => e.company_entity_id == preEntity);
                    if (selectedEntityObj) {
                        branchSelect.disabled = false;
                        populateSelect('branchSelect', selectedEntityObj.branches, 'company_branch_id', 'branch_name', preBranch);
                    }
                }
            }
        }
    }

    // Event listeners
    companySelect?.addEventListener('change', () => populateEntityAndBranch());
    entitySelect?.addEventListener('change', () => {
        const companyId = companySelect.value;
        const entityId = entitySelect.value;

        // Reset branch first
        resetDropdown(branchSelect, 'Select Branch');

        if (companyId && entityId) {
            const selectedCompany = companyData.find(c => c.company_id == companyId);
            const selectedEntityObj = selectedCompany?.entities.find(e => e.company_entity_id == entityId);
            if (selectedEntityObj) {
                branchSelect.disabled = false;
                populateSelect('branchSelect', selectedEntityObj.branches, 'company_branch_id', 'branch_name', null);
            }
        }
    });

    // Preselect from URL
    const urlParams = new URLSearchParams(window.location.search);
    const preCompany = urlParams.get('companySelect');
    const preEntity = urlParams.get('entitySelect');
    const preBranch = urlParams.get('branchSelect');

    if (preCompany && companySelect) {
        companySelect.value = preCompany;
        populateEntityAndBranch(preEntity, preBranch);
    }
})();

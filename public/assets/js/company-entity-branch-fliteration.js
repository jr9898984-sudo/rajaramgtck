(function () {
    // Function to populate a select dropdown with options
    function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
        const select = document.getElementById(selectId);
        if (!select) return; // Return if select element is not found

        // Ensure options is an array, otherwise convert object to array
        if (!Array.isArray(options)) {
            console.error('Expected options to be an array, but received:', options);
            options = Object.values(options); // Convert object to array
        }

        // Clear previous options and add the default option
        select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`; 

        options.forEach(option => {
            const opt = document.createElement('option');
            opt.value = option[valueKey];
            opt.textContent = option[displayKey];

            // Pre-select option if value matches the selected value
            if (option[valueKey] == selectedValue) {
                opt.selected = true;
            }
            select.appendChild(opt);
        });
    }

    // Function to trigger a change event on a select dropdown
    function triggerChange(selectId) {
        const select = document.getElementById(selectId);
        if (select) {
            select.dispatchEvent(new Event('change'));
        }
    }

    // Handle company selection
    const companySelectFilter = document.getElementById('companySelectFilter');
    if (companySelectFilter) {
        companySelectFilter.addEventListener('change', function () {
            const companyId = this.value;
            const entitySelectFilter = document.getElementById('entitySelectFilter');
            const branchSelectFilter = document.getElementById('branchSelectFilter');

            // Enable/Disable entity select based on company selection
            if (entitySelectFilter) entitySelectFilter.disabled = !companyId;

            if (companyId && Array.isArray(companyData)) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany && entitySelectFilter) {
                    populateSelect('entitySelectFilter', selectedCompany.entities, 'company_entity_id', 'entity_name', selectedCompany.selected_entity_id);
                }
            }

            // Reset and disable branch select
            if (branchSelectFilter) {
                branchSelectFilter.innerHTML = '<option value="">Select Branch</option>';
                branchSelectFilter.disabled = true;
            }
        });
    }

    // Handle entity selection
    const entitySelectFilter = document.getElementById('entitySelectFilter');
    if (entitySelectFilter) {
        entitySelectFilter.addEventListener('change', function () { 
            const entityId = this.value;
            const branchSelectFilter = document.getElementById('branchSelectFilter');
            const companyId = document.getElementById('companySelectFilter').value;

            // Enable/Disable branch select based on entity selection
            if (branchSelectFilter) branchSelectFilter.disabled = !entityId;

            if (entityId && companyId && Array.isArray(companyData)) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany) {
                    const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
                    if (selectedEntity && branchSelectFilter) {
                        populateSelect('branchSelectFilter', selectedEntity.branches, 'company_branch_id', 'branch_name', selectedEntity.selected_branch_id);
                    }
                }
            }
        });
    }

    // Extract GET parameters from the URL (if they exist)
    const urlParams = new URLSearchParams(window.location.search);
    const preselectedCompanyId = urlParams.get('companySelectFilter');
    const preselectedEntityId = urlParams.get('entitySelectFilter');
    const preselectedBranchId = urlParams.get('branchSelectFilter');

    // Preselect values if available from URL params or data-preselect attributes
    const preselectCompany = companySelectFilter?.value || preselectedCompanyId || companySelectFilter?.getAttribute('data-preselect');
    const preselectEntity = entitySelectFilter?.value || preselectedEntityId || entitySelectFilter?.getAttribute('data-preselect');
    const preselectBranch = document.getElementById('branchSelectFilter')?.value || preselectedBranchId || document.getElementById('branchSelectFilter')?.getAttribute('data-preselect');

    // Trigger change events to populate cascading dropdowns
    if (preselectCompany) {
        companySelectFilter.value = preselectCompany;
        triggerChange('companySelectFilter');
    }

    if (preselectEntity) {
        entitySelectFilter.value = preselectEntity;
        triggerChange('entitySelectFilter');
    }

    if (preselectBranch) {
        const branchSelectFilter = document.getElementById('branchSelectFilter');
        branchSelectFilter.value = preselectBranch;
    }
})();

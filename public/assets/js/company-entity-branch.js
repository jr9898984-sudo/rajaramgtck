(function () {
    // Function to populate a select dropdown
    function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
        const select = document.getElementById(selectId);
        if (!select) return; // Safeguard if the select element doesn't exist

        // Check if options is an array, if not, convert it
        if (!Array.isArray(options)) {
            console.error('Expected options to be an array, but received:', options);
            options = Object.values(options); // Convert object to array if it's not
        }

        // Clear previous options and add the default option
        select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`;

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

    // Function to trigger change event
    function triggerChange(selectId) {
        const select = document.getElementById(selectId);
        if (select) {
            select.dispatchEvent(new Event('change'));
        }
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

            // Populate entity select if a valid company is selected
            if (companyId && Array.isArray(companyData)) {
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

            // Populate branch select if a valid entity and company are selected
            if (entityId && companyId && Array.isArray(companyData)) {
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

    // Extract GET parameters from the URL (if they exist)
    const urlParams = new URLSearchParams(window.location.search);

    // Extract individual parameters from the URL
    const preselectedCompanyId = urlParams.get('companySelect');
    const preselectedEntityId = urlParams.get('entitySelect');
    const preselectedBranchId = urlParams.get('branchSelect');

    // Preselect values if available (from URL params or data-preselect)
    const preselectCompany = companySelect?.value || preselectedCompanyId || companySelect?.getAttribute('data-preselect');
    const preselectEntity = entitySelect?.value || preselectedEntityId || entitySelect?.getAttribute('data-preselect');
    const preselectBranch = document.getElementById('branchSelect')?.value || preselectedBranchId || document.getElementById('branchSelect')?.getAttribute('data-preselect');

    console.log('Preselected Company:', preselectCompany);
    console.log('Preselected Entity:', preselectEntity);
    console.log('Preselected Branch:', preselectBranch);

    // Set preselect values for company, entity, and branch
    if (preselectCompany) {
        companySelect.value = preselectCompany;
        triggerChange('companySelect'); // Trigger change to update entity dropdown
    }

    if (preselectEntity) {
        entitySelect.value = preselectEntity;
        triggerChange('entitySelect'); // Trigger change to update branch dropdown
    }

    if (preselectBranch) {
        const branchSelect = document.getElementById('branchSelect');
        branchSelect.value = preselectBranch;
        triggerChange('branchSelect'); // Trigger change if necessary
    }
})();




(function () {
    // Function to populate a select dropdown
    function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
        const select = document.getElementById(selectId);
        if (!select) return; // Safeguard if the select element doesn't exist

        // Check if options is an array, if not, convert it
        if (!Array.isArray(options)) {
            console.error('Expected options to be an array, but received:', options);
            options = Object.values(options); // Convert object to array if it's not
        }

        // Clear previous options and add the default option
        select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`;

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

    // Function to trigger change event
    function triggerChange(selectId) {
        const select = document.getElementById(selectId);
        if (select) {
            select.dispatchEvent(new Event('change'));
        }
    }

    // Handle company selection
    const companySelect = document.getElementById('companyNames');
    if (companySelect) {
        companySelect.addEventListener('change', function () {
            const companyId = this.value;
            const entitySelect = document.getElementById('entityNames');
            const branchSelect = document.getElementById('branchNames');
            // Enable/Disable entity select based on company selection
            if (entitySelect) entitySelect.disabled = !companyId;

            // Populate entity select if a valid company is selected
            if (companyId && Array.isArray(companyData)) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany && entitySelect) {
                    populateSelect('entityNames', selectedCompany.entities, 'company_entity_id', 'entity_name', selectedCompany.selected_entity_id);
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
    const entitySelect = document.getElementById('entityNames');
    if (entitySelect) {
        entitySelect.addEventListener('change', function () {
            const entityId = this.value;
            const branchSelect = document.getElementById('branchNames');
            const companyId = document.getElementById('companyNames').value;

            // Enable/Disable branch select based on entity selection
            if (branchSelect) branchSelect.disabled = !entityId;

            // Populate branch select if a valid entity and company are selected
            if (entityId && companyId && Array.isArray(companyData)) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany) {
                    const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
                    if (selectedEntity && branchSelect) {
                        populateSelect('branchNames', selectedEntity.branches, 'company_branch_id', 'branch_name', selectedEntity.selected_branch_id);
                    }
                }
            }
        });
    }

    // Extract GET parameters from the URL (if they exist)
    const urlParams = new URLSearchParams(window.location.search);

    // Extract individual parameters from the URL
    const preselectedCompanyId = urlParams.get('companyNames');
    const preselectedEntityId = urlParams.get('entityNames');
    const preselectedBranchId = urlParams.get('branchNames');

    // Preselect values if available (from URL params or data-preselect)
    const preselectCompany = companySelect?.value || preselectedCompanyId || companySelect?.getAttribute('data-preselect');
    const preselectEntity = entitySelect?.value || preselectedEntityId || entitySelect?.getAttribute('data-preselect');
    const preselectBranch = document.getElementById('branchNames')?.value || preselectedBranchId || document.getElementById('branchNames')?.getAttribute('data-preselect');

    console.log('Preselected Company:', preselectCompany);
    console.log('Preselected Entity:', preselectEntity);
    console.log('Preselected Branch:', preselectBranch);

    // Set preselect values for company, entity, and branch
    if (preselectCompany) {
        companySelect.value = preselectCompany;
        triggerChange('companyNames'); // Trigger change to update entity dropdown
    }

    if (preselectEntity) {
        entitySelect.value = preselectEntity;
        triggerChange('entityNames'); // Trigger change to update branch dropdown
    }

    if (preselectBranch) {
        const branchSelect = document.getElementById('branchNames');
        branchSelect.value = preselectBranch;
        triggerChange('branchNames'); // Trigger change if necessary
    }
})();



(function () {
    // Function to populate a select dropdown
    function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
        const select = document.getElementById(selectId);
        if (!select) return; // Safeguard if the select element doesn't exist

        // Check if options is an array, if not, convert it
        if (!Array.isArray(options)) {
            console.error('Expected options to be an array, but received:', options);
            options = Object.values(options); // Convert object to array if it's not
        }

        // Clear previous options and add the default option
        select.innerHTML = `<option value="">Select ${selectId.replace('Select', '')}</option>`;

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

    // Function to trigger change event
    function triggerChange(selectId) {
        const select = document.getElementById(selectId);
        if (select) {
            select.dispatchEvent(new Event('change'));
        }
    }

    // Handle company selection
    const companySelect = document.getElementById('companyName');
    if (companySelect) {
        companySelect.addEventListener('change', function () {
            const companyId = this.value;
            const entitySelect = document.getElementById('entityName');
            const branchSelect = document.getElementById('branchName');

            // Enable/Disable entity select based on company selection
            if (entitySelect) entitySelect.disabled = !companyId;

            // Populate entity select if a valid company is selected
            if (companyId && Array.isArray(companyData)) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany && entitySelect) {
                    populateSelect('entityName', selectedCompany.entities, 'company_entity_id', 'entity_name', selectedCompany.selected_entity_id);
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
    const entitySelect = document.getElementById('entityName');
    if (entitySelect) {
        entitySelect.addEventListener('change', function () {
            const entityId = this.value;
            const branchSelect = document.getElementById('branchName');
            const companyId = document.getElementById('companyName').value;

            // Enable/Disable branch select based on entity selection
            if (branchSelect) branchSelect.disabled = !entityId;

            // Populate branch select if a valid entity and company are selected
            if (entityId && companyId && Array.isArray(companyData)) {
                const selectedCompany = companyData.find(company => company.company_id == companyId);
                if (selectedCompany) {
                    const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
                    if (selectedEntity && branchSelect) {
                        populateSelect('branchName', selectedEntity.branches, 'company_branch_id', 'branch_name', selectedEntity.selected_branch_id);
                    }
                }
            }
        });
    }

    // Extract GET parameters from the URL (if they exist)
    const urlParams = new URLSearchParams(window.location.search);

    // Extract individual parameters from the URL
    const preselectedCompanyId = urlParams.get('companyName');
    const preselectedEntityId = urlParams.get('entityName');
    const preselectedBranchId = urlParams.get('branchName');

    // Preselect values if available (from URL params or data-preselect)
    const preselectCompany = companySelect?.value || preselectedCompanyId || companySelect?.getAttribute('data-preselect');
    const preselectEntity = entitySelect?.value || preselectedEntityId || entitySelect?.getAttribute('data-preselect');
    const preselectBranch = document.getElementById('branchName')?.value || preselectedBranchId || document.getElementById('branchName')?.getAttribute('data-preselect');

    console.log('Preselected Company:', preselectCompany);
    console.log('Preselected Entity:', preselectEntity);
    console.log('Preselected Branch:', preselectBranch);

    // Set preselect values for company, entity, and branch
    if (preselectCompany) {
        companySelect.value = preselectCompany;
        triggerChange('companyName'); // Trigger change to update entity dropdown
    }

    if (preselectEntity) {
        entitySelect.value = preselectEntity;
        triggerChange('entityName'); // Trigger change to update branch dropdown
    }

    if (preselectBranch) {
        const branchSelect = document.getElementById('branchName');
        branchSelect.value = preselectBranch;
        triggerChange('branchName'); // Trigger change if necessary
    }
})();
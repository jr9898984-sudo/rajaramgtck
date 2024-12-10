(function () {
    // Function to populate a select dropdown
    function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
        const select = document.getElementById(selectId);
        if (!select) return; // Safeguard if the select element doesn't exist
    
        // Check if options is an array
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
    
    // Handle working zone selection
const workingZoneSelect = document.getElementById('workingZoneSelect');
if (workingZoneSelect) {
    workingZoneSelect.addEventListener('change', function () {
        const workingZoneSelectId = this.value; // Get the selected zone ID
        const workingStateSelect = document.getElementById('workingStateSelect');

        // Check if a zone is selected
        if (workingZoneSelectId) {
            // Find the selected zone directly by ID
            const selectedZone = statesandcitiesandzones[workingZoneSelectId];

            // If a zone is found and workingStateSelect exists
            if (selectedZone && workingStateSelect) {
                // Convert the states object to an array
                const statesArray = Object.values(selectedZone.states);

                // Populate the states dropdown based on the selected zone
                populateSelect(
                    'workingStateSelect', 
                    statesArray, // List of states for the selected zone
                    'state_id',  // Value key for the state
                    'state_name',// Display name for the state
                    selectedZone.selected_state_id // Pre-selected state ID
                );
            }
        }
    });
}

// Handle working state selection
const workingStateSelect = document.getElementById('workingStateSelect');
if (workingStateSelect) {
    workingStateSelect.addEventListener('change', function () {
        const workingStateSelectId = this.value; // Get the selected state ID
        const workingCitySelect = document.getElementById('workingCitySelect');

        // Check if a state is selected
        if (workingStateSelectId) {
            const zoneId = document.getElementById('workingZoneSelect').value;
            const selectedZone = statesandcitiesandzones[zoneId];
            const selectedState = selectedZone ? selectedZone.states[workingStateSelectId] : null;

            // If a state is found and workingCitySelect exists
            if (selectedState && workingCitySelect) {
                // Populate the cities dropdown based on the selected state
                populateSelect(
                    'workingCitySelect', 
                    selectedState.cities, // List of cities for the selected state
                    'city_id',            // Value key for the city
                    'city_name',          // Display name for the city
                    selectedState.selected_city_id // Pre-selected city ID
                );
            }
        }
    });
}

// Function to populate a select dropdown
function populateSelect(selectId, options, valueKey, displayKey, selectedValue) {
    const select = document.getElementById(selectId);
    if (!select) return; // Safeguard if the select element doesn't exist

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

    // Extract GET parameters from the URL (if they exist)
    const urlParams = new URLSearchParams(window.location.search);
    const preselectedCompanyId = urlParams.get('companySelect');
    const preselectedEntityId = urlParams.get('entitySelect');
    const preselectedBranchId = urlParams.get('branchSelect');

    // Preselect values if available (from URL params or data-preselect)
    const preselectCompany = companySelect?.value || preselectedCompanyId || companySelect?.getAttribute('data-preselect');
    const preselectEntity = entitySelect?.value || preselectedEntityId || entitySelect?.getAttribute('data-preselect');
    const preselectBranch = document.getElementById('branchSelect')?.value || preselectedBranchId || document.getElementById('branchSelect')?.getAttribute('data-preselect');

    // Trigger change events to populate cascading dropdowns
    if (preselectCompany) {
        companySelect.value = preselectCompany;
        triggerChange('companySelect');
    }

    if (preselectEntity) {
        entitySelect.value = preselectEntity;
        triggerChange('entitySelect');
    }

    if (preselectBranch) {
        const branchSelect = document.getElementById('branchSelect');
        branchSelect.value = preselectBranch;
    }

})();

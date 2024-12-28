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
        const workingCitySelect = document.getElementById('workingCitySelect');

        // Enable or disable the state select based on zone selection
        if (workingStateSelect) workingStateSelect.disabled = !workingZoneSelectId;

        // Reset city dropdown
        if (workingCitySelect) {
            workingCitySelect.innerHTML = '<option value="">Select City</option>';
            workingCitySelect.disabled = true;
        }

        // Check if a zone is selected
        if (workingZoneSelectId) {
            const selectedZone = statesandcitiesandzones[workingZoneSelectId]; // Get selected zone data

            // If zone is found, populate the state dropdown
            if (selectedZone && workingStateSelect) {
                const statesArray = Object.values(selectedZone.states);
                populateSelect(
                    'workingStateSelect',
                    statesArray, // List of states
                    'state_id',  // Value key
                    'state_name',// Display key
                    selectedZone.selected_state_id // Pre-selected value
                );
            }
        } else {
            // Clear and disable state select when no zone is selected
            if (workingStateSelect) {
                workingStateSelect.innerHTML = '<option value="">Select State</option>';
                workingStateSelect.disabled = true;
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

        // Enable or disable the city select based on state selection
        if (workingCitySelect) workingCitySelect.disabled = !workingStateSelectId;

        // Check if a state is selected
        if (workingStateSelectId) {
            const zoneId = document.getElementById('workingZoneSelect').value;
            const selectedZone = statesandcitiesandzones[zoneId];
            const selectedState = selectedZone ? selectedZone.states[workingStateSelectId] : null;

            // Populate cities dropdown if state is found
            if (selectedState && workingCitySelect) {
                populateSelect(
                    'workingCitySelect',
                    selectedState.cities, // List of cities
                    'city_id',            // Value key
                    'city_name',          // Display key
                    selectedState.selected_city_id // Pre-selected value
                );
            }
        } else {
            // Clear and disable city select when no state is selected
            if (workingCitySelect) {
                workingCitySelect.innerHTML = '<option value="">Select City</option>';
                workingCitySelect.disabled = true;
            }
        }
    });
}
// Handle statutory zone selection
const StatutoryZoneSelect = document.getElementById('StatutoryZoneSelect');
if (StatutoryZoneSelect) {
    StatutoryZoneSelect.addEventListener('change', function () {
        const StatutoryZoneSelectId = this.value; // Get the selected zone ID
        const StatutoryStateSelect = document.getElementById('StatutoryStateSelect');
        const StatutoryCitySelect = document.getElementById('StatutoryCitySelect');

        // Enable or disable the state select based on zone selection
        if (StatutoryStateSelect) StatutoryStateSelect.disabled = !StatutoryZoneSelectId;

        // Reset city dropdown
        if (StatutoryCitySelect) {
            StatutoryCitySelect.innerHTML = '<option value="">Select City</option>';
            StatutoryCitySelect.disabled = true;
        }

        // Check if a zone is selected
        if (StatutoryZoneSelectId) {
            const selectedZone = statesandcitiesandzones[StatutoryZoneSelectId]; // Get selected zone data

            // If zone is found, populate the state dropdown
            if (selectedZone && StatutoryStateSelect) {
                const statesArray = Object.values(selectedZone.states);
                populateSelect(
                    'StatutoryStateSelect',
                    statesArray, // List of states
                    'state_id',  // Value key
                    'state_name',// Display key
                    selectedZone.selected_state_id // Pre-selected value
                );
            }
        } else {
            // Clear and disable state select when no zone is selected
            if (StatutoryStateSelect) {
                StatutoryStateSelect.innerHTML = '<option value="">Select State</option>';
                StatutoryStateSelect.disabled = true;
            }
        }
    });
}

// Handle statutory state selection
const StatutoryStateSelect = document.getElementById('StatutoryStateSelect');
if (StatutoryStateSelect) {
    StatutoryStateSelect.addEventListener('change', function () {
        const StatutoryStateSelectId = this.value; // Get the selected state ID
        const StatutoryCitySelect = document.getElementById('StatutoryCitySelect');

        // Enable or disable the city select based on state selection
        if (StatutoryCitySelect) StatutoryCitySelect.disabled = !StatutoryStateSelectId;

        // Check if a state is selected
        if (StatutoryStateSelectId) {
            const zoneId = document.getElementById('StatutoryZoneSelect').value;
            const selectedZone = statesandcitiesandzones[zoneId];
            const selectedState = selectedZone ? selectedZone.states[StatutoryStateSelectId] : null;

            // Populate cities dropdown if state is found
            if (selectedState && StatutoryCitySelect) {
                populateSelect(
                    'StatutoryCitySelect',
                    selectedState.cities, // List of cities
                    'city_id',            // Value key
                    'city_name',          // Display key
                    selectedState.selected_city_id // Pre-selected value
                );
            }
        } else {
            // Clear and disable city select when no state is selected
            if (StatutoryCitySelect) {
                StatutoryCitySelect.innerHTML = '<option value="">Select City</option>';
                StatutoryCitySelect.disabled = true;
            }
        }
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

// Extract individual parameters from the URL
const preselectedCompanyId = urlParams.get('companySelect');
const preselectedEntityId = urlParams.get('entitySelect');
const preselectedBranchId = urlParams.get('branchSelect');

// Working Zone, State, and City parameters
const preselectedWorkingZone = urlParams.get('workingZoneSelect');
const preselectedWorkingState = urlParams.get('workingStateSelect');
const preselectedWorkingCity = urlParams.get('workingCitySelect');

// Statutory Zone, State, and City parameters
const preselectedStatutoryZone = urlParams.get('StatutoryZoneSelect');
const preselectedStatutoryState = urlParams.get('StatutoryStateSelect');
const preselectedStatutoryCity = urlParams.get('StatutoryCitySelect');

// Preselect values if available (from URL params or data-preselect)
const preselectCompany = companySelect?.value || preselectedCompanyId || companySelect?.getAttribute('data-preselect');
const preselectEntity = entitySelect?.value || preselectedEntityId || entitySelect?.getAttribute('data-preselect');
const preselectBranch = document.getElementById('branchSelect')?.value || preselectedBranchId || document.getElementById('branchSelect')?.getAttribute('data-preselect');

// Preselect Working Zone, State, City
const preselectWorkingZoneValue = preselectedWorkingZone || document.getElementById('workingZoneSelect')?.getAttribute('data-preselect');
const preselectWorkingStateValue = preselectedWorkingState || document.getElementById('workingStateSelect')?.getAttribute('data-preselect');
const preselectWorkingCityValue = preselectedWorkingCity || document.getElementById('workingCitySelect')?.getAttribute('data-preselect');

// Preselect Statutory Zone, State, City
const preselectStatutoryZoneValue = preselectedStatutoryZone || document.getElementById('StatutoryZoneSelect')?.getAttribute('data-preselect');
const preselectStatutoryStateValue = preselectedStatutoryState || document.getElementById('StatutoryStateSelect')?.getAttribute('data-preselect');
const preselectStatutoryCityValue = preselectedStatutoryCity || document.getElementById('StatutoryCitySelect')?.getAttribute('data-preselect');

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

// Preselect working zone, state, and city dropdowns
if (preselectWorkingZoneValue) {
    const workingZoneSelect = document.getElementById('workingZoneSelect');
    workingZoneSelect.value = preselectWorkingZoneValue;
    triggerChange('workingZoneSelect');
}

if (preselectWorkingStateValue) {
    const workingStateSelect = document.getElementById('workingStateSelect');
    workingStateSelect.value = preselectWorkingStateValue;
    triggerChange('workingStateSelect');
}

if (preselectWorkingCityValue) {
    const workingCitySelect = document.getElementById('workingCitySelect');
    workingCitySelect.value = preselectWorkingCityValue;
    triggerChange('workingCitySelect');
}

// Preselect statutory zone, state, and city dropdowns
if (preselectStatutoryZoneValue) {
    const statutoryZoneSelect = document.getElementById('StatutoryZoneSelect');
    statutoryZoneSelect.value = preselectStatutoryZoneValue;
    triggerChange('StatutoryZoneSelect');
}

if (preselectStatutoryStateValue) {
    const statutoryStateSelect = document.getElementById('StatutoryStateSelect');
    statutoryStateSelect.value = preselectStatutoryStateValue;
    triggerChange('StatutoryStateSelect');
}

if (preselectStatutoryCityValue) {
    const statutoryCitySelect = document.getElementById('StatutoryCitySelect');
    statutoryCitySelect.value = preselectStatutoryCityValue;
    triggerChange('StatutoryCitySelect');
}

})();

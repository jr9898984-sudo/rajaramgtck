// Function to get query parameters from the URL
function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

// Function to populate the State dropdown
function populateStateDropdown() {
    const stateDropdown = document.getElementById('state');
    const selectedState = getQueryParam('state');

    StateDetails.forEach(state => {
        const option = document.createElement('option');
        option.value = state.state_id;
        option.textContent = state.state_name;
        if (selectedState && selectedState == state.state_id) {
            option.selected = true; // Preselect the value
        }
        stateDropdown.appendChild(option);
    });

    stateDropdown.disabled = false; // Enable state dropdown

    if (selectedState) {
        populateCompanyDropdown(); // Populate company dropdown if state is preselected
    }
}

// Function to populate the Company dropdown based on selected State
function populateCompanyDropdown() {
    const stateId = document.getElementById('state').value;
    const companyDropdown = document.getElementById('company');
    const entityDropdown = document.getElementById('entity');
    const branchDropdown = document.getElementById('branch');
    const selectedCompany = getQueryParam('company');

    companyDropdown.innerHTML = '<option value="">Select Group</option>';
    entityDropdown.innerHTML = '<option value="">Select Entity</option>';
    branchDropdown.innerHTML = '<option value="">Select Branch</option>';

    if (stateId) {
        const selectedState = StateDetails.find(state => state.state_id == stateId);
        if (selectedState) {
            selectedState.companies.forEach(company => {
                const option = document.createElement('option');
                option.value = company.company_id;
                option.textContent = company.company_name;
                if (selectedCompany && selectedCompany == company.company_id) {
                    option.selected = true; // Preselect the value
                }
                companyDropdown.appendChild(option);
            });
        }
        companyDropdown.disabled = false; // Enable company dropdown

        if (selectedCompany) {
            updateEntityDropdown(); // Populate entity dropdown if company is preselected
        }
    } else {
        companyDropdown.disabled = true;
        entityDropdown.disabled = true;
        branchDropdown.disabled = true;
    }
}

// Function to populate the Entity dropdown based on selected Company
function updateEntityDropdown() {
    const companyId = document.getElementById('company').value;
    const entityDropdown = document.getElementById('entity');
    const branchDropdown = document.getElementById('branch');
    const selectedEntity = getQueryParam('entity');

    entityDropdown.innerHTML = '<option value="">Select Entity</option>';
    branchDropdown.innerHTML = '<option value="">Select Branch</option>';

    if (companyId) {
        const selectedState = StateDetails.find(state => state.state_id == document.getElementById('state').value);
        if (selectedState) {
            const selectedCompany = selectedState.companies.find(company => company.company_id == companyId);
            if (selectedCompany) {
                selectedCompany.entities.forEach(entity => {
                    const option = document.createElement('option');
                    option.value = entity.company_entity_id;
                    option.textContent = entity.entity_name;
                    if (selectedEntity && selectedEntity == entity.company_entity_id) {
                        option.selected = true; // Preselect the value
                    }
                    entityDropdown.appendChild(option);
                });
            }
        }
        entityDropdown.disabled = false; // Enable entity dropdown

        if (selectedEntity) {
            updateBranchDropdown(); // Populate branch dropdown if entity is preselected
        }
    } else {
        entityDropdown.disabled = true;
        branchDropdown.disabled = true;
    }
}

// Function to populate the Branch dropdown based on selected Entity
function updateBranchDropdown() {
    const entityId = document.getElementById('entity').value;
    const branchDropdown = document.getElementById('branch');
    const selectedBranch = getQueryParam('branch');

    branchDropdown.innerHTML = '<option value="">Select Branch</option>';

    if (entityId) {
        const selectedState = StateDetails.find(state => state.state_id == document.getElementById('state').value);
        if (selectedState) {
            const selectedCompany = selectedState.companies.find(company => company.company_id == document.getElementById('company').value);
            if (selectedCompany) {
                const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
                if (selectedEntity) {
                    selectedEntity.branches.forEach(branch => {
                        const option = document.createElement('option');
                        option.value = branch.company_branch_id;
                        option.textContent = branch.branch_name;
                        if (selectedBranch && selectedBranch == branch.company_branch_id) {
                            option.selected = true; // Preselect the value
                        }
                        branchDropdown.appendChild(option);
                    });
                }
            }
        }
        branchDropdown.disabled = false; // Enable branch dropdown
    } else {
        branchDropdown.disabled = true;
    }
}

// Initialize the State dropdown and disable other dropdowns
window.onload = function() {
    populateStateDropdown(); // Populate the state dropdown on page load

    // Disable dropdowns initially
    document.getElementById('company').disabled = true;
    document.getElementById('entity').disabled = true;
    document.getElementById('branch').disabled = true;
};

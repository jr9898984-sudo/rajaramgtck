
@if(isset($StatesData) && !empty($StatesData))
    <script>
        const StateDetails = @json($StatesData);
    </script>
@endif

<script>
    function populateCompanyDropdown() {
    const companyDropdown = document.getElementById('company');
    companyData.forEach(company => {
        const option = document.createElement('option');
        option.value = company.company_id;
        option.textContent = company.company_name;
        if (company.company_id == selectedCompanyId) {
            option.selected = true;
        }
        companyDropdown.appendChild(option);
    });

    updateEntityDropdown();
}


function updateEntityDropdown() {
    const companyId = document.getElementById('company').value;
    const entityDropdown = document.getElementById('entity');
    entityDropdown.innerHTML = '<option value="">Select Entity</option>'; 

    const selectedCompany = companyData.find(company => company.company_id == companyId);
    if (selectedCompany) {
        selectedCompany.entities.forEach(entity => {
            const option = document.createElement('option');
            option.value = entity.company_entity_id;
            option.textContent = entity.entity_name;
            if (entity.company_entity_id == selectedEntityId) {
                option.selected = true;
            }
            entityDropdown.appendChild(option);
        });
    }
    updateBranchDropdown();
}



function updateEntityDropdown() {
    const companyId = document.getElementById('state').value;
    const entityDropdown = document.getElementById('comapny');
    entityDropdown.innerHTML = '<option value="">Select comapny</option>'; 

    const selectedCompany = companyData.find(company => company.company_id == companyId);
    if (selectedCompany) {
        selectedCompany.entities.forEach(entity => {
            const option = document.createElement('option');
            option.value = entity.company_entity_id;
            option.textContent = entity.entity_name;
            if (entity.company_entity_id == selectedEntityId) {
                option.selected = true;
            }
            entityDropdown.appendChild(option);
        });
    }
    updateBranchDropdown();
}


function updateEntityDropdown() {
    const companyId = document.getElementById('company').value;
    const entityDropdown = document.getElementById('entity');
    entityDropdown.innerHTML = '<option value="">Select Entity</option>'; 

    const selectedCompany = companyData.find(company => company.company_id == companyId);
    if (selectedCompany) {
        selectedCompany.entities.forEach(entity => {
            const option = document.createElement('option');
            option.value = entity.company_entity_id;
            option.textContent = entity.entity_name;
            if (entity.company_entity_id == selectedEntityId) {
                option.selected = true;
            }
            entityDropdown.appendChild(option);
        });
    }
    updateBranchDropdown();
}

function updateBranchDropdown() {
    const entityId = document.getElementById('entity').value;
    const branchDropdown = document.getElementById('branch');
    branchDropdown.innerHTML = '<option value="">Select Branch</option>'; 

    const selectedCompany = companyData.find(company => company.company_id == document.getElementById('company').value);
    if (selectedCompany) {
        const selectedEntity = selectedCompany.entities.find(entity => entity.company_entity_id == entityId);
        if (selectedEntity) {
            selectedEntity.branches.forEach(branch => {
                const option = document.createElement('option');
                option.value = branch.company_branch_id;
                option.textContent = branch.branch_name;
                if (branch.company_branch_id == selectedBranchId) {
                    option.selected = true;
                }
                branchDropdown.appendChild(option);
            });
        }
    }
}

// Initialize the dropdowns on page load
window.onload = function() {
    populateCompanyDropdown(); // Populate the company dropdown on load
};




</script>
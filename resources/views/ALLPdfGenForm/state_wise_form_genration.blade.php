@include('payrolls.payroll_uploadFile_pop_up')

<div class="wrapper">
   
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4"> PDF Generation  </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ PDF Generation  </li>
            </ol>

            <div class="content-page">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                
            @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> State Wise PDF Generation </h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">

                                    <form action="{{ url('/State-wise-form-generation-list') }}" method="POST">
                                    @csrf <!-- CSRF token for protection -->
                                        <div class="row">
                                       
                                        <div class="form-floating col-md-4 mb-3">
                                            <select class="form-control @error('state') is-invalid @enderror" id="state" name="state">
                                                <option value="">Select State</option>
                                                
                                            </select>
                                            <label for="state" class="ps-4">Select State<span class="requiredClass">*</span></label>
                                            @error('state')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                       
                                        <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()" >
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="company"  class="ps-4">Entity Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected company -->
                                        </select>
                                        <label for="branch"  class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                    <button type="submit" class="btn btn-primary mt-2">Search</button>

                                    </div>

                                           
                                            
                                        </div>
                                    </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@if(isset($StatesData) && !empty($StatesData))
    <script>
        const StateDetails = @json($StatesData);
    </script>
@endif

<script>

    
function updateEntityDropdown() {
    const companyId = document.getElementById('state').value;
    const companyDropdown = document.getElementById('comapny');
    companyDropdown.innerHTML = '<option value="">Select comapny</option>'; 

    const selectedCompany = StateDetails.find(company => company.company_id == companyId);
    if (selectedCompany) {
        selectedCompany.company.forEach(company => {
            const option = document.createElement('option');
            option.value = company.company_company_id;
            option.textContent = company.company_name;
            if (company.company_company_id == selectedEntityId) {
                option.selected = true;
            }
            companyDropdown.appendChild(option);
        });
    }
    updateBranchDropdown();
}




    function populateCompanyDropdown() {
    const companyDropdown = document.getElementById('company');
    StateDetails.forEach(company => {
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
    const companyDropdown = document.getElementById('company');
    companyDropdown.innerHTML = '<option value="">Select Entity</option>'; 

    const selectedCompany = StateDetails.find(company => company.company_id == companyId);
    if (selectedCompany) {
        selectedCompany.entities.forEach(company => {
            const option = document.createElement('option');
            option.value = company.company_company_id;
            option.textContent = company.company_name;
            if (company.company_company_id == selectedEntityId) {
                option.selected = true;
            }
            companyDropdown.appendChild(option);
        });
    }
    updateBranchDropdown();
}



function updateEntityDropdown() {
    const companyId = document.getElementById('company').value;
    const companyDropdown = document.getElementById('company');
    companyDropdown.innerHTML = '<option value="">Select Entity</option>'; 

    const selectedCompany = StateDetails.find(company => company.company_id == companyId);
    if (selectedCompany) {
        selectedCompany.entities.forEach(company => {
            const option = document.createElement('option');
            option.value = company.company_company_id;
            option.textContent = company.company_name;
            if (company.company_company_id == selectedEntityId) {
                option.selected = true;
            }
            companyDropdown.appendChild(option);
        });
    }
    updateBranchDropdown();
}

function updateBranchDropdown() {
    const companyId = document.getElementById('company').value;
    const branchDropdown = document.getElementById('branch');
    branchDropdown.innerHTML = '<option value="">Select Branch</option>'; 

    const selectedCompany = StateDetails.find(company => company.company_id == document.getElementById('company').value);
    if (selectedCompany) {
        const selectedEntity = selectedCompany.entities.find(company => company.company_company_id == companyId);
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
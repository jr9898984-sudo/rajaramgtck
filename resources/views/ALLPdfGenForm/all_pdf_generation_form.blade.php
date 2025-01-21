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
                                <h4 class="card-title"> Attendance & Payroll  PDF Generation </h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">

                                    <form action="{{ url('/All-pdf-generation-forms-list') }}" method="POST">
                                    @csrf <!-- CSRF token for protection -->
                                        <div class="row">
                                        <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Group Names"
                                            name="companySelect"
                                            :options="$companies"
                                            valueKey="company_id"
                                            displayKey="company_name"
                                            defaultOption="Select Group Name"
                                            colSize="4"
                                            :oldName="old('company_id', $childLabour->company_id ?? '')" 
                                            :preselect="old('company_id', $_GET['companySelect'] ?? $childLabour->company_id ?? '')"
                                        />
                                    </div>

                                    <!-- Entity Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Entity Names"
                                            name="entitySelect"
                                            :options="[]"  
                                            valueKey="company_entity_id"
                                            displayKey="entity_name"
                                            defaultOption="Select Entity Name"
                                            :disabled="true"
                                            :oldName="old('company_entity_id', $childLabour->company_entity_id ?? '')" 
                                            :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $childLabour->company_entity_id ?? '')"
                                        />
                                    </div>

                                    <!-- Branch Name Dropdown -->
                                    <div class="form-floating col-md-4 mb-3">
                                        <x-company_hierarchy_dropdown
                                            label="Branch Names"
                                            name="branchSelect"
                                            :options="[]"  
                                            valueKey="company_branch_id"
                                            displayKey="branch_name"
                                            defaultOption="Select Branch Name"
                                            :disabled="true"
                                            :oldName="old('company_branch_id', $childLabour->company_branch_id ?? '')" 
                                            :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $childLabour->company_branch_id ?? '')"
                                        />
                                    </div>
                                           
                                            <div class="form-group col-md-3"><br>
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

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>



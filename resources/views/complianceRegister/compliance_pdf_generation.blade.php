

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


            <!-- Search Form -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Ease Compliance LWF</h4>
                            </div>
                        </div>
                        <div class="card-body">

                             
                        <form action="{{ url('/ease-compliance-form') }}" method="GET">
                                        <div class="row">
                                        <div class="form-floating col-md-4 mb-3">
                                            <x-company_hierarchy_dropdown
                                                label="Group Names"
                                                name="companySelectFilter"
                                                :options="$companies"
                                                valueKey="company_id"
                                                displayKey="company_name"
                                                defaultOption="Select Group Name"
                                                colSize="4"
                                                :oldName="old('company_id', $childLabour->company_id ?? '')" 
                                                :preselect="old('company_id', $_GET['companySelectFilter'] ?? $childLabour->company_id ?? '')"
                                            />
                                        </div>

                                        <!-- Entity Names Dropdown -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <x-company_hierarchy_dropdown
                                                label="Entity Names"
                                                name="entitySelectFilter"
                                                :options="[]"  
                                                valueKey="company_entity_id"
                                                displayKey="entity_name"
                                                defaultOption="Select Entity Name"
                                                :disabled="true"
                                                :oldName="old('company_entity_id', $childLabour->company_entity_id ?? '')" 
                                                :preselect="old('company_entity_id', $_GET['entitySelectFilter'] ?? $childLabour->company_entity_id ?? '')" 
                                            />
                                        </div>

                                        <!-- Branch Names Dropdown -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <x-company_hierarchy_dropdown
                                                label="Branch Names"
                                                name="branchSelectFilter"
                                                :options="[]"  
                                                valueKey="company_branch_id"
                                                displayKey="branch_name"
                                                defaultOption="Select Branch Name"
                                                :disabled="true"
                                                :oldName="old('company_branch_id', $childLabour->company_branch_id ?? '')" 
                                                :preselect="old('company_branch_id', $_GET['branchSelectFilter'] ?? $childLabour->company_branch_id ?? '')"
                                            />
                                        </div>                                         </div>
                                        
                                        <div class="form-group mb-4">
                                            <button class="btn btn-primary" type="submit">Search</button>
                                            @if (request()->has('branchSelectFilter'))
                                                <a href="{{ url('form-b-lwf-list') }}" class="btn btn-dark ms-2">List All</a>
                                            @endif
                                        </div>
                                        
                                    </form>


                                    <div class="table-responsive">
                                <table id="easeComplieance" class="table table-striped table-bordered mt-4">
                                 <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>Form Name</th>
                                        <th>Periodic Cycle</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; ?>
                                    @foreach($compliance as $lwf)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>Ease of Compliance to Maintain Registers under various Labour Laws</td>
                                            <td>{{$lwf->monthly_start_date}}</td>
                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('ease-compliance-form-generate/complianceFormF/' . $lwf->branch_entity_id  . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->format('m-Y')) }}">
                                                Download
                                            </a>
                                            
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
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
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
const datatablesSimple = document.getElementById('easeComplieance');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>



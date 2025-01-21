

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
                                <h4 class="card-title">FORM 'B' L-W-F List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                          
                            <form action="{{ url('form-b-lwf-list') }}" method="GET">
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
                                        </div> 
                                </div>
                                <div class="form-group mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    @if (request()->has('branchSelectFilter'))
                                        <a href="{{ url('form-b-lwf-list') }}" class="btn btn-dark ms-2">List All</a>
                                    @endif
                                </div>
                            </form>

                            <div class="table-responsive">
                            <table id="formB" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Branch Name</th>
                                            <th>Form Name</th>
                                            <th>Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php $i = 1; @endphp
                                    @foreach($payRegisterDetails as $payRegister)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $payRegister->branch_name ?? 'N/A' }}</td>
                                            <td>Form 'B' LWF Quarterly</td>
                                            <td>{{ $payRegister->year ?? 'N/A' }}</td>
                                            <td>
                                           
                                            <a class="btn btn-primary btn-sm" href="{{ url('formb/formB/' . $payRegister->branch_entity_id . '/' . $payRegister->year) }}">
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
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>


<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('formB');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

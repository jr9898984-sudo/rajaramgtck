
<div class="wrapper">
   
            <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Maternity </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Maternity </li>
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
                                <h4 class="card-title"> Maternity List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                            
                            <form action="{{ url('/maternity-list') }}" method="GET">
                                <div class="row">
                                    <!-- Include company entity and branch selection -->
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
                                    <div class="form-floating col-md-4 mb-3">
                                        <input type="text" id="yearPicker" name="year" class="form-control" placeholder="Select Year" value="{{ request('year') }}">
                                        <label for="year">Year:</label>

                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                        @if (request()->has('branchSelect'))
                                            <a href="{{ url('maternity-list') }}" class="btn btn-dark ms-2">List All</a>
                                        @endif
                                    </div>
                                </div>
                            </form>



                            <!-- Existing Table -->
                            <div class="table-responsive">
                            <table id="menternityListTable" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Employee Id</th>
                                            <th>Employee Name</th>
                                            <th>Form Name</th>
                                            <th> Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php $i = 1; @endphp
                                    @foreach($maternity as $maternary)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $maternary->employee_id ?? 'N/A' }}</td>
                                            <td>{{ $maternary->fullname ?? 'N/A' }}</td>

                                            <td>Maternity</td>
                                            <td>{{ $maternary->maternity_start_date ? \Carbon\Carbon::parse($maternary->maternity_start_date)->format('Y') : 'N/A' }}</td>

                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('maternity-form-generate/maternity/' . $maternary->branch_entity_id . '/' . $maternary->employee_id . '/' . \Carbon\Carbon::parse($maternary->maternity_start_date)->year . '/' . \Carbon\Carbon::parse($maternary->maternity_start_date)->month) }}">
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
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>



<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('menternityListTable');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

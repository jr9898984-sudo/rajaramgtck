<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">LWF Monthly Wages </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/LWF Monthly Wages   </li>
            </ol>
            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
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
                                <h4 class="card-title">LWF Monthly List</h4>
                            </div>
                        </div>
                                                <div class="card-body">
                            
                            <form action="{{ url('/lwf-monthly-list') }}" method="GET">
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
                                </div>                            </div>
                            <br>
                            <div class="form-group mb-4">
                                <button class="btn btn-primary" type="submit">Search</button>
                                {!! request()->has('branchSelectFilter') ? '<a href="'.url('lwf-monthly-list').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                </div>
                            </form>
                         

                            <!-- Existing Table -->
                            <div class="table-responsive mt-4"> <!-- Added margin-top class for spacing -->
                                <table id="datatablesSimple" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Form Name</th>
                                            <th>Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @foreach($lwfwages as $lwf)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>LWF Wages</td>
                                                <td>{{ $lwf->monthly_start_date ? \Carbon\Carbon::parse($lwf->monthly_start_date)->format('Y') : 'N/A' }}</td>
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="{{ url('lwf-form-generate/lwfwages/' . $lwf->branch_entity_id . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->year . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->month) }}">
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
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
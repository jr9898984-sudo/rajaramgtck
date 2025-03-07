<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">PDF Genration</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/PDF Genration</li>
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
                                <h4 class="card-title">Register of National and Festival Holidays PDF Genration</h4>
                            </div>
                        </div>
                       <div class="card-body">
                             <form action="{{ url('/nf-register-list') }}" method="GET">
                                <div class="row">
                                <div class="form-floating col-md-4 mb-3">
                                            <select class="form-control" id="state_id" name="state_id">
                                                <option value="">Select State</option>
                                                @foreach($states as $state)
                                                    <option value="{{ $state->id }}" 
                                                        {{ old('state_id', $statewise->state_id ?? '') == $state->id ? 'selected' : '' }}>
                                                        {{ $state->state_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                                <label for="state_id" class="ps-4">State</label>
                                            </div>
                                    <div class="form-floating col-md-4 mb-3">
                                
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity"  class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch"  class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>  
                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="yearPicker" name="year" class="form-control">
                                            <option value="">Select Year</option>
                                            @php
                                                $currentYear = date('Y');
                                                $startYear = 2000; // Adjust this to your desired start year
                                            @endphp
                                            @for ($year = $currentYear; $year >= $startYear; $year--)
                                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endfor
                                        </select>
                                        <label for="yearPicker" class="ps-4">Year:</label>

                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> 
                                </div>
                            
                            <div class="form-group mb-4">
                                <button class="btn btn-primary" type="submit">Search</button>
                                @if (request()->has('branch') || request()->has('entity') || request()->has('company') || request()->has('year'))
                                        <a href="{{ url('nf-register-list') }}" class="btn btn-dark ms-2">List All</a>
                                    @endif
                                </div>
                            </form>
                         

                            <!-- Existing Table -->
                            <div class="table-responsive mt-4"> <!-- Added margin-top class for spacing -->
                                <table id="datatablesSimple" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch code</th>
                                            <th>Branch Name</th>
                                            <th> Periodic cycle</th>
                                            <th>Form Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php 
                                        $serialNumber = 1;
                                    @endphp

                                    @foreach($nfregister as $nf)
                                        @if($nf->has_nf_form) <!-- Only display if NF form is available -->
                                            <tr>
                                                <td>{{ $serialNumber++ }}</td> <!-- Serial Number Column -->
                                                <td>{{ $nf->state_name }}</td>
                                                <td>{{ $nf->branch_prefix ?? 'N/A' }}</td>
                                                <td>{{ $nf->branch_name ?? 'N/A' }}</td>
                                                <td>{{ isset($nf->monthly_start_date) ? \Carbon\Carbon::parse($nf->monthly_start_date)->format('M Y') : 'N/A' }}</td>

                                                <!-- Display NF form name -->
                                                <td>
                                                    {{ $nf->nf_form_name }} 
                                                </td>

                                                <!-- Show the "Download" button -->
                                                <td>
                                                    @php
                                                        $year = \Carbon\Carbon::parse($nf->monthly_start_date)->year;
                                                        $month = \Carbon\Carbon::parse($nf->monthly_start_date)->format('m');
                                                    @endphp

                                                    <a href="{{ url('nf-form-generate/' . $nf->branch_entity_id . '/' . $year . '/' . $month . '/' . $nf->nf_form_prefix . '/' . $nf->state_id) }}" class="btn btn-primary">
                                                        Download
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach

                                    @if(empty($nfregister) || count($nfregister->where('has_nf_form', true)) === 0)
                                        <tr>
                                            <td colspan="7" class="text-center text-danger">No records found</td>
                                        </tr>
                                    @endif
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

<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($childLabour) ? $childLabour->company_id : ''));
let selectedEntityId = @json(old('entity', isset($childLabour) ? $childLabour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($childLabour) ? $childLabour->branch_entity_id : ''));


</script>

<script src="{{ asset('assets/js/select-compines.js') }}"></script>

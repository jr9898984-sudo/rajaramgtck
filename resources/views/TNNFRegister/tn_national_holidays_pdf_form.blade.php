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
                            
                            <form action="{{ url('/ot-register-list') }}" method="GET">
                            <div class="row">
                                  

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
                                    </div>                            </div>
                            
                            <div class="form-group mb-4">
                                <button class="btn btn-primary" type="submit">Search</button>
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
                                            <th>Form Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $i = 1; 
                                            $processedStates = []; // Array to track processed states
                                        @endphp
                                        @foreach($nfregister as $nf)
                                            @if(!in_array($nf->state_name, $processedStates)) <!-- Check if the state has been processed -->
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $nf->state_name }}</td>
                                                    <td>{{ $nf->branch_code }}</td>
                                                    <td>{{ $nf->branch_name }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($nf->monthly_start_date)->format('M Y') }}</td> <!-- Use $ot->monthly_start_date here -->
                                                    <td>National Holidays Register</td>
                                                    <td>
                                                        @if(isset($stateswiseprefix[$nf->id])) <!-- Check if the state has form prefixes -->
                                                            @php 
                                                                $formPrefixes = $stateswiseprefix[$nf->id]->toArray(); // Convert the Collection to an array
                                                            @endphp
                                                            
                                                            <!-- Check for TNOT prefix and display the corresponding download button -->
                                                            @if(in_array('TNOT', $formPrefixes))  <!-- Corrected this check -->
                                                                <a class="btn btn-primary btn-sm" 
                                                                    href="{{ url('nf-form-generate/' . $nf->branch_entity_id . '/' . \Carbon\Carbon::parse($nf->monthly_start_date)->year . '/' . \Carbon\Carbon::parse($nf->monthly_start_date)->month . '/TNNF') }}">
                                                                    Download
                                                                </a>
                                                            @endif
                                                        @endif
                                                    </td>
                                                </tr>
                                                
                                                @php 
                                                    $processedStates[] = $nf->state_name; // Mark this state as processed
                                                @endphp
                                            @endif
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

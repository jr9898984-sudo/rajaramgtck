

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
                                            <option value=""  class="ps-4">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>                                      </div>
                                        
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
                                        <th>State Name</th>
                                        <th>Branch Code </th>
                                        <th>Branch Name</td>
                                        <th>Form Name</th>
                                        <th>Periodic Cycle</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php 
                                    $i = 1; 
                                    $processedStates = []; // Array to track processed states
                                @endphp

                                @foreach($compliance as $lwf)
                                    @if(!in_array($lwf->state_name, $processedStates))
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $lwf->state_name }}</td>
                                            <td>{{ $lwf->branch_code ?? 'N/A' }}</td>
                                            <td>{{ $lwf->branch_name }}</td>
                                            <td>Ease of Compliance to Maintain Registers under various Labour Laws</td>
                                            <td>
                                                {{ $lwf->monthly_start_date ? \Carbon\Carbon::parse($lwf->monthly_start_date)->format('d, M Y') : 'N/A' }}
                                            </td>
                                            <td>
                                                @if(isset($stateswiseprefix[$lwf->id]) && is_iterable($stateswiseprefix[$lwf->id]))
                                                    @php 
                                                        $formPrefixes = collect($stateswiseprefix[$lwf->id]); 
                                                        $processedStates[] = $lwf->state_name; // Mark this state as processed
                                                    @endphp

                                                    <!-- Download link for KAEC -->
                                                    @if($formPrefixes->contains('KAEC'))
                                                        <a class="btn btn-primary btn-sm" 
                                                        href="{{ url('ease-compliance-form-generate/' . $lwf->branch_entity_id . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->year . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->month . '/KAEC') }}">
                                                            Download (KAEC)
                                                        </a>
                                                    @endif

                                                    <!-- Download link for TNEC -->
                                                    @if($formPrefixes->contains('TNEC'))
                                                        <a class="btn btn-primary btn-sm" 
                                                        href="{{ url('ease-compliance-form-generate/' . $lwf->branch_entity_id . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->year . '/' . \Carbon\Carbon::parse($lwf->monthly_start_date)->month . '/TNEC') }}">
                                                            Download (TNEC)
                                                        </a>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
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



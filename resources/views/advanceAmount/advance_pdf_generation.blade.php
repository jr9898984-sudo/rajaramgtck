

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
                                <h4 class="card-title">Advance Amount Register</h4>
                            </div>
                        </div>
                       
                        <div class="card-body">

                                                        
                                <form action="{{ url('/advance-register-list') }}" method="GET">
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
                                    </div>            
                                        </div>
                                        <div class="form-floating col-md-4 mb-3">
                                            <input type="month" class="form-control @error('month') is-invalid @enderror" id="month" name="month" value="{{ old('month') ?: '' }}" required>
                                            @error('month')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <label for="month">Select month<span class="requiredClass">*</span>:</label>

                                        </div>
                                        <div class="form-group mb-4">
                                            <button class="btn btn-primary" type="submit">Search</button>
                                            @if (request()->has('branchSelectFilter'))
                                                <a href="{{ url('advance-register-list') }}" class="btn btn-dark ms-2">List All</a>
                                            @endif
                                        </div>
                                        
                                    </form>



                                    <div class="table-responsive">
                                    <table id="advanceReg" class="table table-striped table-bordered mt-4"> 
                                <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>State Name</th>
                                        <th>Branch Code</th>
                                        <th>Branch Name</th>
                                        <th>Form Name</th>
                                        <th>Periodic Cycle</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; ?>
                                    @foreach($detailsData as $detail)
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td>{{ $detail->state_name }}</td>
                                            <td>{{ $detail->branch_prefix }}</td>
                                            <td>{{ $detail->branch_name }}</td>
                                            <td>Advance Register Form</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->month)->format('M, Y') }}</td>
                                            <td>
                                            
                                            @if(isset($stateswiseprefix[$detail->id]))
                                                @php 
                                                    $formPrefixes = $stateswiseprefix[$detail->id]; 
                                                    $processedStates[] = $detail->state_name; 
                                                @endphp

                                                @if($formPrefixes->contains('KAAD'))
                                                    <a class="btn btn-primary btn-sm" 
                                                    href="{{ url('advance-amount-form-generate/' . $detail->branch_entity_id . '/' . $detail->month . '/KAAD') }}">
                                                        Download
                                                    </a>
                                                @endif
                                            @endif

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

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('advanceReg');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

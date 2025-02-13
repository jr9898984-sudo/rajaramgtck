@include('payrolls.payroll_uploadFile_pop_up')

<div class="wrapper">
   
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4"> Form U  Pdf Generation</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/ Form U  </li>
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
                                <h4 class="card-title"> Form U List </h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">

                                    <form action="{{ url('/formU-list') }}" method="GET">
                                        <div class="row">
                                            <div class="form-floating col-md-4 mb-3">
                                                <select class="form-control @error('state') is-invalid @enderror" id="state" name="state" onchange="populateCompanyDropdown()">
                                                    <option value="">Select State</option>
                                                    <!-- State options will be populated by JavaScript -->
                                                </select>
                                                <label for="state" class="ps-4">Select State<span class="requiredClass">*</span></label>
                                                @error('state')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-floating col-md-4 mb-3">
                                                <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                                    <option value="">Select Group</option>
                                                    <!-- Company options will be populated by JavaScript -->
                                                </select>
                                                <label for="company" class="ps-4">Group Name</label>
                                                @error('company')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-floating col-md-4 mb-3">
                                                <select id="entity" name="entity" class="form-control @error('company') is-invalid @enderror" onchange="updateBranchDropdown()">
                                                    <option value="">Select Entity</option>
                                                    <!-- Entity options will be populated based on selected company -->
                                                </select>
                                                <label for="company" class="ps-4">Entity Name</label>
                                                @error('company')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-floating col-md-4 mb-3">
                                                <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                                    <option value="">Select Branch</option>
                                                    <!-- Branch options will be populated based on selected company -->
                                                </select>
                                                <label for="branch" class="ps-4">Branch Name</label>
                                                @error('branch')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                             @php
                                                $currentYear = date('Y');
                                                $startYear = 1900;
                                                $endYear = $currentYear + 10; // Allows selection of future years
                                            @endphp

                                            <div class="form-floating col-md-4 mb-3">
                                                <select class="form-control @error('year') is-invalid @enderror" id="year" name="year" required>
                                                    <option value="">Select Year</option>
                                                    @for ($year = $startYear; $year <= $endYear; $year++)
                                                        <option value="{{ $year }}">{{ $year }}</option>
                                                    @endfor
                                                </select>
                                                <label for="year" class="ps-4">Year<span class="requiredClass"></span></label>
                                                @error('year')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>




                                            <div class="form-floating col-md-4 mb-3">
                                                <button type="submit" class="btn btn-primary mt-2">Search</button>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="table-responsive mt-4"> <!-- Added margin-top class for spacing -->
                                <table id="datatablesSimple" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>state name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>
                                            <th>Form Name</th>
                                            <th>Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $i = 1; 
                                            $processedStates = []; // Array to track processed states
                                        @endphp

                                        @foreach($formu as $form)
                                            @php $stateId = (int) $form->state_id; @endphp
                                            @if(!in_array($stateId, $processedStates)) 
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $form->state_name }}</td>
                                                    <td>{{ $form->branch_prefix }}</td>
                                                    <td>{{ $form->branch_name }}</td>
                                                    <td>Form U</td>
                                                    <td>{{ $form->attendance_year }}</td>
                                                    
                                                    <td>
                                                        @if(isset($stateswiseprefix[$form->state_id]))
                                                            @php 
                                                                $formPrefixes = $stateswiseprefix[$form->state_id]; 
                                                            @endphp

                                                            @if($formPrefixes->contains('KAFU'))
                                                                        <a class="btn btn-primary btn-sm" 
                                                                            href="{{ url('formU-form-generate/KAFU/' . $form->branch_entity_id . '/' . $form->attendance_year . '/' . $stateId) }}">
                                                                            Download 
                                                                        </a>
                                                                    @endif

                                                                    @if($formPrefixes->contains('TNFU'))
                                                                        <a class="btn btn-primary btn-sm" 
                                                                            href="{{ url('formU-form-generate-TN/TNFU/' . $form->branch_entity_id . '/' . $form->attendance_year . '/' . $stateId) }}">
                                                                            Download 
                                                                        </a>
                                                                    @endif
                                                        @endif
                                                    </td>
                                                </tr>
                                                @php 
                                                    $processedStates[] = $stateId; // Mark this state as processed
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
        </div>
    </div>
</div>

@include('states.select_state_wise_company_details')
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

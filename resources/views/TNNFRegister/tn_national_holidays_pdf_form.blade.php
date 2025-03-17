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
                             @include('states.state_wise_format')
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
@include('states.select_state_wise_company_details')


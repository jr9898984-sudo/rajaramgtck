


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
                                <h4 class="card-title">Suspension List</h4>
                            </div>
                        </div>

                        <div class="card-body">
                             <form action="{{ url('/suspension-register-list') }}" method="GET">
                                  @include('states.state_wise_format')
                                  
                                    </form>

                                    <div class="table-responsive">
                                    <table id="suspensionpdf" class="table table-striped table-bordered mt-4">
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
                                        @php $serialNumber = 1; @endphp

                                        @foreach($SuspensionData as $state)
                                            @foreach($state['branches'] as $branches)
                                                @foreach($branches as $branch)
                                                    <tr>
                                                        <td>{{ $serialNumber++ }}</td>
                                                        <td>{{ $state['state_name'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                        <td>{{ $branch['form_name'] ?? 'N/A' }}</td>
                                                        <td>
                                                            @if(!empty($branch['month_year']))
                                                                {{ \Carbon\Carbon::parse($branch['month_year'])->format('M, Y') }}
                                                                @php
                                                                    $month = \Carbon\Carbon::parse($branch['month_year'])->format('n');
                                                                @endphp                                                  
                                                                @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a class="{{ !empty($branch['date_of_suspension']) ? 'btn btn-primary btn-sm' : 'btn btn-dark btn-sm' }}" 
                                                            href="{{ url('suspension-form-generate/' . $branch['branch_entity_id'] . '/' . $branch['state_id'] . '/' . $branch['month_year'] . '/' . $branch['form_prefix']) }}">
                                                            Download
                                                            </a>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            @endforeach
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

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>



<!-- Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>
        window.addEventListener('DOMContentLoaded', event => {
    const datatablesSimple = document.getElementById('suspensionpdf'); // Correct ID
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});

</script><script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

<!-- Include JavaScript File for Dropdown Logic -->
<script>
// Pre-selected values
let selectedCompanyId = @json(old('company', isset($suspension) ? $childLabour->company_id : ''));
let selectedEntityId = @json(old('entity', isset($suspension) ? $childLabour->company_entity_id : ''));
let selectedBranchId = @json(old('branch', isset($suspension) ? $childLabour->branch_entity_id : ''));


</script>


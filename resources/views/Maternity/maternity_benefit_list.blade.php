@foreach($modelPopFiles as $file)
    @include($file)
@endforeach
@include('Maternity.maternity_paid_uploadFile_pop_up')
<div class="wrapper">
    <div class="content-page">
    <h1 class="mt-4">Maternity </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Maternity </li>
            </ol>
            
            @if (session('error'))
                    <div class="col-12 col-md-6 mb-2">
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <!-- Success Alert -->
                @if (session('success'))
                    <div class="col-12 col-md-12 mb-2">
                        <div class="alert alert-success">
                            {{ session('success') }}
                            
                            @if(session('danger'))
                                <b class="alert alert-danger">{{ session('danger') }}</b>
                            @endif
                            
                            @if(session()->has('exportData') && session('danger'))
                                <br><a href="{{ route('download.mismatchedEmployees') }}" class="btn btn-success mt-2">Download Excel</a>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Errors List -->
                @if ($errors->any())
                    <div class="col-12 col-md-6 mb-2">
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Maternity List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                            <a href="{{ route('maternity-form.create') }}" class="btn btn-primary">Add Maternity</a>
                            <button class="btn bg-success text-white" id="uploadFileButton" data-toggle="modal" data-target="#uploadMaternityButton">
                                        Upload Maternity File
                             </button>
                            </div>
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                            <a href="{{ route('maternity-form.maternitypaid') }}" class="btn btn-primary">Add Maternity Benefit Paid</a>
                            <button class="btn bg-success text-white" id="uploadFileMaternity" data-toggle="modal" data-target="#uploadMaternityPaidButton">
                                        Upload Maternity Paid File
                             </button>
                            </div>
                            <form action="{{ url('maternity-form') }}" method="GET">
                            @include('states.state_wise_format')
                            </form>
                         

                            <div class="table-responsive">
                            <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                            <thead>
                                    <tr>
                                        <th scope="col">S.No</th>
                                        <th scope="col">State Name</th>
                                        <th scope="col">Branch Code</th>
                                        <th scope="col">Branch Name</th>
                                        <th scope="col">Employee Id</th>
                                        <th> Maternity Benefit Status</th>
                                        <th scope="col">Periodic Cycle</th>
                                        <th scope="col">Women Gives Notice Date</th>
                                        <th scope="col" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    @foreach($maternity as $maternary)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $maternary->state_name }}</td>
                                            <td>{{ $maternary->branch_prefix }}</td>
                                            <td>{{ $maternary->branch_name }}</td>
                                        <td>{{ $maternary->employee_id }}</td>
                                        
                                            <td>
                                                @php
                                                    $statuses = [];

                                                    if (!empty($maternary->confinement_start_date)) {
                                                        $statuses[] = 'Confinement';
                                                    }
                                                    if (!empty($maternary->miscarriage_start_date)) {
                                                        $statuses[] = 'Miscarriage';
                                                    }
                                                    if (!empty($maternary->illness_start_date)) {
                                                        $statuses[] = 'Illness';
                                                    }
                                                @endphp
                                                {{ count($statuses) > 0 ? implode(', ', $statuses) : 'No Status' }}
                                            </td>
                                           <td>
                                                @php
                                                    $start = $maternary->maternity_start_date && $maternary->maternity_start_date !== '0000-00-00'
                                                        ? \Carbon\Carbon::parse($maternary->maternity_start_date)->format('d, M Y')
                                                        : 'N/A';

                                                    $end = $maternary->maternity_end_date && $maternary->maternity_end_date !== '0000-00-00'
                                                        ? \Carbon\Carbon::parse($maternary->maternity_end_date)->format('d, M Y')
                                                        : 'N/A';
                                                @endphp
                                                {{ $start }} - {{ $end }}
                                            </td>

                                            <td>
                                                {{ $maternary->women_notice_date && $maternary->women_notice_date !== '0000-00-00'
                                                    ? \Carbon\Carbon::parse($maternary->women_notice_date)->format('d, M Y')
                                                    : 'N/A' }}
                                            </td>

                                        
                                            <td>
                                                <div class="d-flex justify-content-around"> 
                                                    <a href="{{ route('maternity-form.create', ['maternity_id' => $maternary->maternity_id]) }}" class="btn btn-warning btn-sm">Edit</a>
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="deletematernity({{ $maternary->maternity_id }}, '{{ $maternary->employee_id }}')">
                                                        Delete
                                                    </button>
                                                    <a class="btn btn-primary btn-sm" href="{{ route('maternity-view-all', $maternary->maternity_id) }}">
                                                        <i class="ri-pencil-line"></i> View all
                                                    </a>
                                                </div>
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
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

<script>
    var deletematernityUrl = "{{ url('/delete-maternity')}}";

function deletematernity(maternityId, employeeId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
        title: 'Are you sure?',
        html: `Do you really want to deactivate the maternity for "<span style="color:red;">${employeeId}</span>"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Correct URL construction using string interpolation
            window.location.href = `${deletematernityUrl}/${maternityId}`;
        }
    });
}


</script>
@include('states.select_state_wise_company_details')


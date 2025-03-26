@foreach($modelPopFiles as $file)
    @include($file)
@endforeach

<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Accident Register</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Accident Register</li>
            </ol>
            
            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session('errors')->first('error') }}
                </div>

            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Accident Register List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                                <a href="{{ route('accident-report.create') }}" class="btn btn-primary">Add Accident Details</a>
                                <button class="btn bg-success text-white" id="uploadFileAccident" data-toggle="modal" data-target="#uploadAccidentButton">
                                    Upload Accident File
                                </button>
                                
                            </div>

                            <form action="{{'/accident-report'}}" method="GET">
                            @include('states.state_wise_format')
                            </form>


                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>
                                            <th>Employee Id</th>
                                            <th>Employee Name</th>
                                            <th>Activity During Accident</th>
                                            <th>Remarks</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @foreach($accident as $accidentRegister)
                                                <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $accidentRegister->state_name ?? 'N/A' }}</td>
                                                <td>{{ $accidentRegister->branch_prefix ?? 'N/A' }}</td>
                                                    <td>
                                                    {{ optional($accidentRegister->branchEntity)->branch_name ?? 'No Branch' }}
                                                    </td>
                                                    <td>{{ $accidentRegister->employee_id ?? 'N/A' }}</td>
                                                    <td>{{ $accidentRegister->title }} {{ $accidentRegister->first_name }} {{ $accidentRegister->middle_name }} {{ $accidentRegister->last_name }}</td>
                                                    <td>{{ $accidentRegister->activity_at_time_of_accident ?? 'N/A' }}</td>
                                                    <td>{{ $accidentRegister->remarks ?? 'N/A' }}</td>
                                                    <td>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('accident-report.create', ['accident_id' => $accidentRegister->accident_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteAccident({{ $accidentRegister->accident_id }}, '{{ $accidentRegister->employee_id }}')">
                                                        Delete
                                                         </button>
                    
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>

<!-- Bootstrap JS & jQuery (if using Bootstrap 4 or below) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
<script>
var deleteAccidentUrl = "{{ url('/delete-accident-report')}}";


    function deleteAccident(accidentId, employeeId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the Accident Register for "<span style="color: red;">${employeeId}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `${deleteAccidentUrl}/${accidentId}`;

                
            }
        });
    }

    
   </script>
   @include('states.select_state_wise_company_details')



   
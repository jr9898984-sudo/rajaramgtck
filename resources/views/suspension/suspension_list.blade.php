<!-- Wrapper Start -->
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach
<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Suspension </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Suspension  </li>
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
                                <h4 class="card-title">Suspension List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                                <a href="{{ route('suspension.create') }}" class="btn btn-primary">Add Suspensions</a>
                                <button class="btn bg-success text-white" id="uploadFileSuspension" data-toggle="modal" data-target="#uploadSuspensionButton">
                                Upload Suspension File
                            </button>
                            </div>
                            <form action="{{'/suspension'}}" method="GET">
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
                                            <th>Date of Suspension</th>
                                            <th>Remarks</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                @if(isset($suspension) && !empty($suspension))
                                    @foreach($suspension as $suspensions)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $suspensions->state_name ?? 'N/A' }}</td>
                                            <td>{{ $suspensions->branch_prefix ?? 'N/A' }}</td>
                                            <td>
                                                {{ optional($suspensions->branchEntity)->branch_name ?? 'No Branch' }}
                                            </td>
                                            <td>{{ $suspensions->employee_id ?? 'N/A' }}</td>
                                            <td>{{ $suspensions->title }} {{ $suspensions->first_name }} {{ $suspensions->middle_name }} {{ $suspensions->last_name }}</td>
                                            <td>{{ \Carbon\Carbon::parse($suspensions->date_of_suspension)->format('d M, Y') ?? 'N/A' }}</td>
                                            <td>{{ $suspensions->suspension_remarks ?? 'N/A' }}</td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm" id="ViewSuspension" data-suspension_id="{{ $suspensions->suspension_id }}">
                                                    View All
                                                </button>
                                                <!-- Edit button -->
                                                <a href="{{ route('suspension.create', ['suspension_id' => $suspensions->suspension_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                <!-- Delete button -->
                                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteSuspension({{ $suspensions->suspension_id }}, '{{ $suspensions->employee_id }}')">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="9" class="text-center">No Data Available</td>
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
<!-- Bootstrap JS & jQuery (if using Bootstrap 4 or below) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
<script>
var deleteSuspensionUrl = "{{ url('/delete-suspension')}}";


    function deleteSuspension(suspensionId, employeeId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the suspension for "<span style="color: red;">${employeeId}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `${deleteSuspensionUrl}/${suspensionId}`;

                
            }
        });
    }

    $(document).on('click', '#ViewSuspension', function () {
    var suspension_id = $(this).data('suspension_id');  // Get the suspension ID

    $.ajax({
        url: '/get-suspension-details',  // Backend route to fetch suspension details
        method: 'GET',
        data: { suspension_id: suspension_id },  // Send the suspension ID
        success: function (response) {
            // Format the date using JavaScript's Date object or moment.js
            var formattedDate = new Date(response.date_of_suspension).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });var formattedStartDate = new Date(response.commencement_start_date).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
            var formattedEndDate = new Date(response.commencement_end_date).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });


            // Populate the modal fields with formatted data
            $('#branch_name_top').text(response.branch_entity.branch_name);  // Branch Name in Modal Title
            $('#branch_name').text(response.branch_entity.branch_name);      // Branch Name
            $('#employee_id').text(response.employee_id);                   // Employee ID
            $('#employee_name').text(response.first_name + ' ' + response.last_name);  // Employee Name
            $('#nature_of_misconduct').text(response.nature_of_misconduct); // Nature of Misconduct
            $('#date_of_suspension').text(formattedDate);  // Display formatted date
            $('#suspension_remarks').text(response.suspension_remarks);     // Suspension Remarks
            $('#amount_of_subsistance_allowance_paid').text(response.amount_of_subsistance_allowance_paid);  // Allowance Paid
            $('#percentage_subsistance_allowance').text(response.percentage_subsistance_allowance);  // Percentage Allowance
            $('#result_of_enquiry').text(response.result_of_enquiry);      // Result of Enquiry
            $('#commencement_start_date').text(formattedStartDate); // Commencement Start Date
            $('#commencement_end_date').text(formattedEndDate); // Commencement End Date
            
            // Show the modal
            $('#suspensionModal').modal('show');
        },
        error: function () {
            alert('Error loading suspension details');
        }
    });
});

   </script>
   @include('states.select_state_wise_company_details')

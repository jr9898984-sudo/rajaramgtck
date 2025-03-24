<!-- Wrapper Start -->
@foreach($modelPopFiles as $file)
    @include($file)
@endforeach
<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Advance Amount</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Advance Amount </li>
            </ol>
            
            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Advance Amount List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                                <a href="{{ route('advance-amount.create') }}" class="btn btn-primary">Add Advance Amount</a>
                                <button class="btn bg-success text-white" id="uploadFileAdvance" data-toggle="modal" data-target="#uploadAdvanceButton">
                                Upload Advance Amount File
                            </button>
                            </div>

                            <form action="{{'/advance-amount'}}" method="GET">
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
                                    </div>                            <div class="form-group mb-4">
                                <button class="btn btn-primary" type="submit">Search</button>
                                {!! request()->has('branchSelectFilter') ? '<a href="'.route('advance-amount.index').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                </div>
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
                                            <th>Purpose</th>
                                            <th>Remarks</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                            @foreach($advance as $amount)
                                                <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $amount->state_name ?? 'N/A' }}</td>
                                                <td>{{ $amount->branch_prefix ?? 'N/A' }}</td>
                                                    <td>
                                                    {{ optional($amount->branchEntity)->branch_name ?? 'No Branch' }}
                                                    </td>
                                                    <td>{{ $amount->employee_id ?? 'N/A' }}</td>
                                                    <td>{{ $amount->title }} {{ $amount->first_name }} {{ $amount->middle_name }} {{ $amount->last_name }}</td>
                                                    <td>{{ $amount->advance_purpose ?? 'N/A' }}</td>
                                                    <td>{{ $amount->remarks ?? 'N/A' }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-primary btn-sm" id="ViewAdvance" data-advance_amount_id="{{ $amount->advance_amount_id }}">
                                                            View All
                                                        </button>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('advance-amount.create', ['advance_amount_id' => $amount->advance_amount_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteAdvanceSalary({{ $amount->advance_amount_id }}, '{{ $amount->employee_id }}')">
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
var deleteAvanceUrl = "{{ url('/delete-advance-amount')}}";


    function deleteAdvanceSalary(advanceId, employeeId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the advance amount for "<span style="color: red;">${employeeId}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `${deleteAvanceUrl}/${advanceId}`;

                
            }
        });
    }

    $(document).on('click', '#ViewAdvance', function () {
    var advance_amount_id = $(this).data('advance_amount_id'); // Get the advance amount ID

    $.ajax({
        url: '/get-advance-amount-details', // Backend route to fetch advance details
        method: 'GET',
        data: { advance_amount_id: advance_amount_id }, // Send the advance amount ID
        success: function (response) {

            // Format the dates
            var postponementDate = new Date(response.postponements_advance_date).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
            var totalDate = new Date(response.date_of_total_amount_repaid).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
            var month = new Date(response.month).toLocaleDateString('en-GB', {
                month: 'short',
                year: 'numeric'
            });

            // Populate the modal fields
            $('#branch_name').text(response.branch_entity.branch_name);      // Branch Name
            $('#employee_id').text(response.employee_id);                   // Employee ID
            $('#employee_name').text(
                response.first_name + ' ' + 
                (response.middle_name ? response.middle_name + ' ' : '') + 
                response.last_name
            ); // Employee Full Name
            $('#month').text(month);
            $('#advance_purpose').text(response.advance_purpose);
            $('#no_of_advance_installment').text(response.no_of_advance_installment);
            $('#postponements_advance_date').text(postponementDate);
            $('#postponements_granted').text(response.postponements_granted);
            $('#date_of_total_amount_repaid').text(totalDate);
            $('#remarks').text(response.remarks);

            
            $('#advanceModal').modal('show');
        },
        error: function () {
            alert('Error loading Advance Amount details');
        }
    });
});

   </script>
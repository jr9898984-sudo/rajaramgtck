<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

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
                                <h4 class="card-title">Leave Policy List</h4>
                            </div>
                            <!-- Action Button -->
                            <a href="{{ route('leave-policies.create') }}" class="btn btn-primary">Add New Policy</a>
                        </div>
                        <div class="card-body">
                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>Group Name</th>
                                            <th>Leave Type</th>
                                            <th>Days Allowed</th>
                                            <th>Carry Over Days</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($leavePolicies) && $leavePolicies->isNotEmpty())
                                            @foreach($leavePolicies as $policy)
                                                <tr>
                                                    <td>
                                                        {{ $policy->company ? $policy->company->company_name : 'No Company' }}
                                                    </td>
                                                    <td>{{ $policy->leave_type ?? 'N/A' }}</td>
                                                    <td>{{ $policy->allowed_days_per_year ?? 'N/A' }}</td>
                                                    <td>{{ $policy->carry_over_days ?? 'N/A' }}</td>
                                                    <td>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('leave-policies.create', ['policy_id' => $policy->policy_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                         
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deletePolicy({{ $policy->policy_id }}, '{{ $policy->leave_type }}', '{{ $policy->company ? $policy->company->company_name : '' }}')">
                                                        Delete
                                                         </button>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No leave policies available.</td>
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

<!-- DataTables JS and CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<!-- DataTable Initialization -->
<script>
$(document).ready(function() {
    $('#user-list-table').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "lengthChange": false,
        "pageLength": 10, // Default number of rows per page
        "responsive": true // Enable responsive table
    });
});
</script>


<script>
    function deletePolicy(policyId, leaveType, companyName) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the leave policy for "<span style="color: red;">${leaveType}</span>" under the company "<span style="color: red;">${companyName}</span>"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `{{ url('/delete-leave-policies') }}/${policyId}`;


                
            }
        });
    }


</script>

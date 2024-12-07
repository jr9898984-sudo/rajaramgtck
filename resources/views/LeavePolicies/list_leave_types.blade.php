<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Leave Type List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form class="mr-3 position-relative">
                                            <div class="form-group mb-0">
                                                <input type="search" class="form-control" id="exampleInputSearch"
                                                    placeholder="Search" aria-controls="user-list-table">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">

                                        <a class="bg-primary" href="{{ route('leavetypes.create') }}">
                                            Add Leave Type
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Branch Name</th>
                                            <th scope="col">Leave Type</th>
                                            <th scope="col" class="text-center" >Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @if(isset($leavetypes) && $leavetypes->isNotEmpty())
                                            @foreach($leavetypes as $leave)
                                                <tr>
                                                    <td>{{$i++}}</td>
                                                    <td>
                                                    {{ optional($leave->branchEntity)->branch_name ?? 'No Branch' }}
                                                    </td>
                                                    <td>{{ $leave->leave_type_names }}</td>
                                                   
                                                    <td>
                                                    <a href="{{ route('leavetypes.create', ['leavetype_id' => $leave->leavetype_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Edit button -->
                                                        
                                                        <!-- Delete button -->
                                                         
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteType({{ $leave->leavetype_id }})">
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

<script>

$(document).ready(function() {
        $('#user-list-table').DataTable({
            // Optional: You can customize the DataTable options here
            "paging": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            "pageLength": 10,
        });
    });
    var deleteleavetypeUrl = "{{ url('/delete-leavetypes')}}";
    
$(document).ready(function() {
    // Add validation before form submission
    $('#leavetypeForm').on('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission

        // Flag to track if all required fields are filled
        let isValid = true;

        // List of field IDs to check for validation
        const requiredFields = ['companySelect',  'entitySelect','branchSelect','leave_type'];

        // Loop through each field to check if it's required and filled
        requiredFields.forEach(function(field) {
            const fieldElement = $(`#${field}`);
            const errorElement = $(`#${field}_error`); // Assuming error elements have '_error' suffix

            if (fieldElement.prop('required') && fieldElement.val().trim() === '') {
                // If the field is required and empty, add an error message below the field
                fieldElement.addClass('is-invalid');
                if (errorElement.length) {
                    errorElement.text('This field is required').show();
                } else {
                }
                isValid = false;
            } else {
                // Remove the error class and hide the error message if the field is valid
                fieldElement.removeClass('is-invalid');
                if (errorElement.length) {
                    errorElement.hide();
                }
            }
        });

        // If all fields are valid, submit the form
        if (isValid) {
            $('#leavetypeForm').off('submit').submit(); // Remove the event listener and submit the form
        }
    });
});

function deleteType(leaveTypeId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the leavetype ?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                 window.location.href = `${deleteleavetypeUrl}/${leaveTypeId}`;


                
            }
        });
    }
   </script>
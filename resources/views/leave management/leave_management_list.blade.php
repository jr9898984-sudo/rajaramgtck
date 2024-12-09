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
                                <h4 class="card-title">Leave management List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        

                                   
                                            <!-- Button container with flexbox to align buttons side by side -->
                                            <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ route('leavemanage.create') }}">Add leave management</a>
                                    </div>

                                        </div>
                                    
                                    </div>
                                </div>
                            </div><br>
                       

                        <div class="card-body">
                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>Employee id</th>
                                            <th>Leave Type</th>
                                            <th>start date</th>
                                            <th>End date</th>
                                            <th>Approval Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($leavemanagement) && $leavemanagement->isNotEmpty())
                                            @foreach($leavemanagement as $leave)
                                                <tr>
                                                <td>{{ $leave->employee_id ?? 'N/A' }}</td> 
                                                    <td>{{ $leave->leave_type ?? 'N/A' }}</td>
                                                    <td>{{ $leave->start_date ?? 'N/A' }}</td>
                                                    <td>{{ $leave->end_date ?? 'N/A' }}</td>
                                                    <td>{{ $leave->approval_status ?? 'N/A' }}</td>
                                                    <td>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('leavemanage.create', ['leave_id' => $leave->leave_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                         
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deletePolicy({{ $leave->leave_id }}, '{{ $leave->leave_type }}', '{{ $leave->company ? $leave->company->company_name : '' }}')">
                                                        Delete
                                                         </button>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No leave management available.</td>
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
    var deletePolicyUrl = "{{ url('/delete-leave-policies') }}";
   </script>
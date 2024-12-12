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
                                <h4 class="card-title">Attendence List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ route('attendence-record.create') }}">Add Attendence</a>
                                    </div>

                                    </div>
                                </div>
                            </div>
                       

                        <div class="card-body">
                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Employee ID</th>
                                            <th>Date</th>
                                            <th>Check In</th>
                                            <th>Check Out</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                            @foreach($attendance as $attendences)
                                                <tr>
                                                    <td>{{$i++}}</td>
                                                    <td>{{ $attendences->employee_id ?? 'N/A' }}</td>
                                                    <td>{{\Carbon\Carbon::parse($attendences->date)->format('d M, Y') }}</td>
                                                    <td>{{ $attendences->check_in ? \Carbon\Carbon::parse($attendences->check_in)->format('h:i A') : 'N/A' }}</td>
                                                    <td>{{ $attendences->check_out ? \Carbon\Carbon::parse($attendences->check_out)->format('h:i A') : 'N/A' }}</td>

                                                    <td>{{ $attendences->status ?? 'N/A' }}</td>
                                                    <td>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('attendence-record.create', ['emp_attendance_record_id' => $attendences->emp_attendance_record_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                         
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteAttendence({{ $attendences->emp_attendance_record_id }}, '{{ $attendences->employee_id }}')">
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
</div>


<script src="{{ asset('assets/js/attendence-record.js') }}"></script>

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
</script>
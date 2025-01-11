<!-- Wrapper Start -->
@include('suspension.suspension_view_all_pop_up')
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
                                <h4 class="card-title">Child Labour List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                                <a href="{{ route('child_labour.create') }}" class="btn btn-primary">Add Child Labour</a>
                            </div>
                            <form action="{{'/suspension'}}" method="GET">
                            <div class="row">
                            @include('PayRegister.common_ceb_files')
                            </div>
                            <div class="form-group mb-4">
                                <button class="btn btn-primary" type="submit">Search</button>
                                {!! request()->has('branchSelect') ? '<a href="'.route('suspension.index').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                            </div>
                            </form>

                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                    <tr>
                                        <th>SI No.</th>
                                        <th>Name of the Child</th>
                                        <th>Date of Joining in the Establishment</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @foreach($ChildLabour as $ChildLabourdetails)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $ChildLabourdetails->child_name ?? 'N/A' }}</td>
                                            <td>{{ $ChildLabourdetails->father_name ?? 'N/A' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($ChildLabourdetails->date_of_birth)->format('d M, Y') ?? 'N/A' }}</td>
                                            <td>{{ $ChildLabourdetails->permanent_address ?? 'N/A' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($ChildLabourdetails->date_of_joining)->format('d M, Y') ?? 'N/A' }}</td>
                                            <td>{{ $ChildLabourdetails->daily_hours_of_work ?? 'N/A' }}</td>
                                            <td>{{ $ChildLabourdetails->nature_of_work ?? 'N/A' }}</td>
                                            <td>{{ $ChildLabourdetails->intervals_of_rest ?? 'N/A' }}</td>
                                            <td>{{ $ChildLabourdetails->wages_paid ?? 'N/A' }}</td>
                                            <td>{{ $ChildLabourdetails->remarks ?? 'N/A' }}</td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm" id="ViewChildLabour" data-suspension_id="{{ $ChildLabourdetails->suspension_id }}">
                                                    View All
                                                </button>
                                                <!-- Edit button -->
                                                <a href="{{ route('child_labour.edit', ['child_labour_id' => $ChildLabourdetails->child_labour_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                <!-- Delete button -->
                                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteChildLabour({{ $ChildLabourdetails->child_labour_id }}, '{{ $ChildLabourdetails->child_name }}')">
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

<!-- Bootstrap JS & jQuery (if using Bootstrap 4 or below) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

<script>
var deleteChildLabourUrl = "{{ url('/delete-child-labour')}}";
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

// Add the deleteChildLabour function
function deleteChildLabour(id, name) {
    if (confirm('Are you sure you want to delete ' + name + ' from the child labour records?')) {
        window.location.href = deleteChildLabourUrl + '/' + id;
    }
}
</script>

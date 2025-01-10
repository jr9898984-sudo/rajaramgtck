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
                                <h4 class="card-title">Maternity Benefit List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form class="mr-3 position-relative">
                                            <div class="form-group mb-0">
                                                <input type="search" class="form-control" id="exampleInputSearch" placeholder="Search" aria-controls="user-list-table">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ route('maternity-form.create') }}">
                                            Add New Maternity 
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Branch Name</th>
                                            <th scope="col">Employee Id</th>
                                            <th scope="col">maternity Date Range</th>
                                            
                                            <th scope="col">Women Gives Notice  date</th>
                                            <th scope="col">Child Birth date</th>
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($maternity as $maternary)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $maternary->branch_name }}</td>
                                                <td>{{ $maternary->employee_id }}</td>
                                                <td>{{ $maternary->maternity_start_date }} - {{ $maternary->maternity_end_date }}</td>
                                                <td>{{ $maternary->women_notice_date }}</td>
                                                <td>{{ $maternary->child_birth_date }}</td>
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
</div>
<script>
$(document).ready(function() {
    $('#user-list-table').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "lengthChange": false,
        "pageLength": 10 // Default number of rows per page
    });
});
</script>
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
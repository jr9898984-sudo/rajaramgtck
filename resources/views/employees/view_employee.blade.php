<!-- Wrapper Start -->
<div class="wrapper">

    <div class="content-page">
        <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Employee</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/View Employee </li>
            </ol>
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">  View Employee</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form class="mr-3 position-relative">
                                            <div class="form-group mb-0">
                                               
                                            </div>
                                        </form>
                                    </div>
                                </div>
                               
                               
                                </div>
                            </div>
                            
                            <div class="card-body">
                        <div class="d-flex flex-wrap gap-3 mb-3">
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Group Name</h6>
                                <h5 class="fw-bold">{{ $emp_personal_details->first()->company_name ?? 'N/A' }}</h5>
                            </div>
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Entity Name</h6>
                                <h5 class="fw-bold">{{ $emp_personal_details->first()->entity_name ?? 'N/A' }}</h5>
                            </div>
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Branch Name</h6>
                                <h5 class="fw-bold">{{ $emp_personal_details->first()->branch_name ?? 'N/A' }}</h5>
                            </div>
                         
                            <div class="card shadow-sm p-3 flex-fill">
                                <h6 class="text-muted">Total Employees</h6>
                                <h5 class="fw-bold">{{ $employee_count ?? 'N/A' }}</h5>
                            </div>


                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-danger shadow-sm mt-2" onclick="window.location='{{ url('/company-wise-employee') }}'">
                                <i class="ri-arrow-left-line"></i> Back
                            </button>
                        </div>
                            <div class="card-body">
                                <div class="row justify-content-between">

                                    <div class="table-responsive">
                                        <table id="datatablesSimple" class="table table-striped table-bordered mt-4"
                                            role="grid" aria-describedby="user-list-page-info">
                                            <thead>
                                                <tr>
                                                <th scope="col">S.No</th>
                                                <th scope="col">Group name</th>
                                                <th scope="col">Employee ID</th>
                                                <th scope="col">Employee Name</th>
                                                <th scope="col">phone number</th>
                                                <th scope="col">Email id</th>
                                                <th scope="col">Date of Birth</th>
                                                <th scope="col">Position</th>
                                                <th scope="col">Experience</th>
                                                <th scope="col" class="text-center" >Action</th>

                                                </tr>
                                                <tbody> 
                                                @php $i = 1; @endphp
                                                @foreach($emp_personal_details as $emp_per_details)
                                                <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $emp_per_details->company_name }}</td> <!-- Display company name -->
                                                <td>{{ $emp_per_details->employee_id }}</td>
                                                <td>{{ $emp_per_details->title }} {{ $emp_per_details->first_name }} {{ $emp_per_details->middle_name }} {{ $emp_per_details->last_name }}</td>
                                                <td>{{ $emp_per_details->mobile_number }}</td>
                                                <td>{{ $emp_per_details->personal_email }}</td>
                                                <td>{{ $emp_per_details->date_of_birth ? \Carbon\Carbon::parse($emp_per_details->date_of_birth)->format('d M, Y') : '' }}</td>
                                                <td>{{ $emp_per_details->designation_name ?? 'N/A' }}</td>
                                                <td>{{ $emp_per_details->experience ?? 'N/A' }}</td>

                                                <td>
                                                    <div class="d-flex justify-content-around">
                                                        <a class="btn btn-primary btn-sm" href="{{ url('employee-all-details?employee_id=' . $emp_per_details->emp_per_id) }}">
                                                            View Details
                                                        </a>
                                                          <form id="deleteEmployeeForm-{{ $emp_per_details->emp_per_id }}" action="{{ route('employee.destroy', $emp_per_details->emp_per_id) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteEmployee({{ $emp_per_details->emp_per_id }}, ' {{ $emp_per_details->title }}{{ $emp_per_details->first_name }} {{ $emp_per_details->middle_name }} {{ $emp_per_details->last_name }}')" aria-label="Deactivate Employee">Delete</button>


                                                    </form>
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
</div>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
<script>
      function deleteEmployee(emp_per_id, first_name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `The employee"${first_name}" contains data. Do you really want to delete it?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX call to delete the company entity
                        $.ajax({
                            url: '/delete-viewEmployee/' + emp_per_id, // Assuming this matches your delete route
                            type: 'GET',
                            dataType: 'json', 
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include CSRF token if using Laravel
                            },
                            success: function () {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: 'The Employee has been successfully deleted.',
                                    icon: 'success'
                                }).then(() => {
                                    // Redirect to the list page
                                    window.location.href = '/view-employee'; // Redirect to CompanyController's index
                                });
                            },
                            error: function () {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'An error occurred while deleting the Employee.',
                                    icon: 'error'
                                });
                            }
                        });
                    }
                });
            }
    </script>

<!-- Include Modal for Suspension Details -->
@include('suspension.suspension_view_all_pop_up')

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
                                <h4 class="card-title">FORM 'B' L-W-F List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                          
                            <form action="{{ route('suspension.index') }}" method="GET">
                                <div class="row">
                                    @include('PayRegister.common_ceb_files')
                                </div>
                                <div class="form-group mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    @if (request()->has('branchSelect'))
                                        <a href="{{ route('suspension.index') }}" class="btn btn-dark ms-2">List All</a>
                                    @endif
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Branch Name</th>
                                            <th>Form Name</th>
                                            <th>Year</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php $i = 1; @endphp
                                    @foreach($payRegisterDetails as $payRegister)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $payRegister->branch_name ?? 'N/A' }}</td>
                                            <td>Form 'B' LWF Quarterly</td>
                                            <td>{{ $payRegister->year ?? 'N/A' }}</td>
                                            <td>
                                                <a class="btn btn-primary btn-sm" href="{{ route('formB.generate', ['name' => 'formB', 'branch_entity_id' => $payRegister->branch_entity_id, 'year' => $payRegister->year]) }}">
                                                    Download
                                                </a>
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

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
    var deleteSuspensionUrl = "{{ url('/delete-suspension')}}";

    $(document).ready(function() {
        $('#user-list-table').DataTable({
            "paging": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            "pageLength": 10,
        });
    });

    function deleteSuspension(suspensionId, employeeId) {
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
        var suspension_id = $(this).data('suspension_id');

        $.ajax({
            url: '/get-suspension-details',
            method: 'GET',
            data: { suspension_id: suspension_id },
            success: function (response) {
                var formattedDate = new Date(response.date_of_suspension).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
                var formattedStartDate = new Date(response.commencement_start_date).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
                var formattedEndDate = new Date(response.commencement_end_date).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });

                $('#branch_name_top').text(response.branch_entity.branch_name);
                $('#branch_name').text(response.branch_entity.branch_name);
                $('#employee_id').text(response.employee_id);
                $('#employee_name').text(response.first_name + ' ' + response.last_name);
                $('#nature_of_misconduct').text(response.nature_of_misconduct);
                $('#date_of_suspension').text(formattedDate);
                $('#suspension_remarks').text(response.suspension_remarks);
                $('#amount_of_subsistance_allowance_paid').text(response.amount_of_subsistance_allowance_paid);
                $('#percentage_subsistance_allowance').text(response.percentage_subsistance_allowance);
                $('#result_of_enquiry').text(response.result_of_enquiry);
                $('#commencement_start_date').text(formattedStartDate);
                $('#commencement_end_date').text(formattedEndDate);

                $('#suspensionModal').modal('show');
            },
            error: function (xhr, status, error) {
                console.error('Error:', error);
                alert('Unable to load suspension details. Please try again later.');
            }
        });
    });
</script>

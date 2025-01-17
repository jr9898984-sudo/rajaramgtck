@include('payrolls.payroll_uploadFile_pop_up')
<div class="wrapper ">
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
                                <h4 class="card-title">Maternity list</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">

                                    <form id="leaveForm"  action="{{url('/maternity-form')}}" method="GET" novalidate>
                        @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                               

                                <div class="row">
                                <x-company_hierarchy_dropdown
                                        label="Group Names"
                                        name="companySelect"
                                        :options="$companies"
                                        valueKey="company_id"
                                        displayKey="company_name"
                                        defaultOption="Select Group Name"
                                        colSize="4"
                                        :oldName="old('company_id')" 
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Entity Names"
                                        name="entitySelect"
                                        :options="[]" 
                                        valueKey="company_entity_id"
                                        displayKey="entity_name"
                                        defaultOption="Select Entity Name"
                                        :disabled="true"
                                        :oldName="old('company_entity_id')" 
                                    />

                                    <x-company_hierarchy_dropdown
                                        label="Branch Names"
                                        name="branchSelect"
                                        :options="[]"  
                                        valueKey="company_branch_id"
                                        displayKey="branch_name"
                                        defaultOption="Select Branch Name"
                                        :disabled="true"
                                        :oldName="old('branch_entity_id')" 
                                    />
                                </div>
                                    <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="employee_id">Employee ID:</label>
                                        <select id="employee_id" class="form-control" name="employee_id">
                                        <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) }}"
                                            {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) == (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) ? 'selected' : '' }}>
                                            {{ isset($maternity->employee_id) ? $maternity->employee_id : 'Select Employee' }}
                                        </option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="year_month">Maternity month<span class="requiredClass">*</span>:</label>
                                        <input type="month" class="form-control @error('year_month') is-invalid @enderror" id="year_month" name="year_month" value="{{ old('year_month', $payroll->year_month ?? '') }}" placeholder="Enter payroll month" required>
                                        @error('year_month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    </div>

                               
                            <!-- Action Buttons in a New Row -->
                            <div class="row mt-4">
                                <div class="col-md-12 d-flex justify-content-start">
                                    <button class="btn btn-primary me-3" type="submit">Search</button> <!-- Added margin-right -->
                                    @if (request()->has('branchSelect'))
                                        <a href="{{ url('maternity-form') }}" class="btn btn-dark ms-3">List All</a> <!-- Added margin-left -->
                                    @endif
                                </div>
                            </div>


                            </div>
                       

                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body bg-white">
         

                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form class="mr-3 position-relative">
                                            <div class="form-group mb-0">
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
                                    <br>
                                </div>

                            </div>
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Branch Name</th>
                                            <th scope="col">Employee Id</th>
                                            <th scope="col">Periodic Cycle</th>
                                            
                                            <th scope="col">Women Gives Notice  date</th>
                                            <th scope="col">Child Birth date</th>
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                  @if($maternity->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center text-danger">
                                                Maternity start date's month and year do not match any record in attendance details for Employee ID {{ request('employee_id') ?? 'N/A' }}.
                                            </td>
                                        </tr>
                                    @else

                                        <?php $i = 1; ?>
                                        @foreach($maternity as $maternary)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $maternary->branch_name }}</td>
                                                <td>{{ $maternary->employee_id }}</td>
                                                <td>
                                                    {{ $maternary->maternity_start_date ? \Carbon\Carbon::parse($maternary->maternity_start_date)->format('d, M Y') : 'N/A' }} 
                                                    - 
                                                    {{ $maternary->maternity_end_date ? \Carbon\Carbon::parse($maternary->maternity_end_date)->format('d, M Y') : 'N/A' }}
                                                </td>
                                                <td>
                                                    {{ $maternary->women_notice_date ? \Carbon\Carbon::parse($maternary->women_notice_date)->format('d, M Y') : 'N/A' }}
                                                </td>
                                                <td>
                                                    {{ $maternary->child_birth_date ? \Carbon\Carbon::parse($maternary->child_birth_date)->format('d, M Y') : 'N/A' }}
                                                </td>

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
                                        @endif
                                    </tbody>

                                </table>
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
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/payroll.js') }}"></script>


@include('payrolls.payroll_uploadFile_pop_up')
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
                                <h4 class="card-title">Payroll List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">



                                    <form action="{{ '/payroll' }}" method="GET">
                                        <div class="form-row">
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
                                                    :oldName="old('company_branch_id')"
                                                />

                                            <!-- Button container with flexbox to align buttons side by side -->
                                            <div class="d-flex justify-content-between w-100">
                                                <!-- Left-aligned buttons -->
                                                <div>
                                                    <button class="btn btn-primary" type="submit">Search</button>
                                                    {!! request()->has('branchSelect') ? '<a href="'.route('payroll.index').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                                    </div>
                                                <div>
                                                <!-- Right-aligned button -->
                                                <a href="{{ route('payroll.create') }}" class="btn btn-primary ms-auto">Add New Payroll</a>
                                            </div>

                                        </div>
                                    </form>
                                    </div>
                                </div>

                            </div><br>
                            <div class="d-flex justify-content-end w-100 mt-2">
                        <button class="btn bg-primary ms-2" id="uploadFileButton">
                            Upload File
                        </button>
                        &nbsp    &nbsp    &nbsp    &nbsp
                    </div>


                        <div class="card-body">
                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                        <th>SI No</th>
                                            <th>Employee ID</th>
                                            <th>Payroll Month</th>
                                            <th>Gross Salary</th>
                                            <th>Deductions</th>
                                            <th>Net Salary</th>
                                            <th>Pay Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                            @foreach($payroll as $payrolls)
                                                <tr>
                                                    <td>{{$i++}}</td>
                                                    <td>{{ $payrolls->employee_id ?? 'N/A' }}</td>
                                                    <td>{{\Carbon\Carbon::parse($payrolls->payroll_month)->format('Y M') }}</td>
                                                    <td>{{ $payrolls->gross_salary ?? 'N/A' }}</td>
                                                    <td>{{ $payrolls->deductions ?? 'N/A' }}</td>
                                                    <td>{{ $payrolls->net_salary ?? 'N/A' }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($payrolls->pay_date)->format('d M, Y')}}</td>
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

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


<script>
   var deletePayrollUrl = "{{ url('/delete-payroll')}}";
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

$(document).ready(function () {
    // When the "Upload File" button is clicked
    $(document).on('click', '#uploadFileButton', function () {
        // Create the modal instance using Bootstrap 5's native JavaScript
        var myModal = new bootstrap.Modal(document.getElementById('uploadModal'));

        // Show the modal
        myModal.show();
    });
});

</script>

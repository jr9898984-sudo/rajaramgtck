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
                                <h4 class="card-title">Payroll List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ route('payroll.create') }}">Add Payroll</a>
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
                                            <th>Payroll Month</th>
                                            <th>Gross Salary</th>
                                            <th>Deductions</th>
                                            <th>Net Salary</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                        @if(isset($payroll) && $payroll->isNotEmpty())
                                            @foreach($payroll as $payrolls)
                                                <tr>
                                                    <td>{{$i++}}</td>
                                                    <td>{{ $payrolls->employee_id ?? 'N/A' }}</td>
                                                    <td>{{\Carbon\Carbon::parse($payrolls->payroll_month)->format('Y M') }}</td>
                                                    <td>{{ $payrolls->gross_salary ?? 'N/A' }}</td>
                                                    <td>{{ $payrolls->deductions ?? 'N/A' }}</td>
                                                    <td>{{ $payrolls->net_salary ?? 'N/A' }}</td>
                                                    <td>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('payroll.create', ['payroll_id' => $payrolls->payroll_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                         
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deletePayroll({{ $payrolls->payroll_id }}, '{{ $payrolls->employee_id }}')">
                                                        Delete
                                                         </button>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No payroll available.</td>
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
   var deletePayrollUrl = "{{ url('/delete-payroll') }}";
</script>
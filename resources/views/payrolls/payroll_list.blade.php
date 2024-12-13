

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

                                                <!-- Right-aligned button -->
                                                <a href="{{ route('payroll.create') }}" class="btn btn-primary ms-auto">Add New Payroll</a>
                                            </div>

                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div><br>
                       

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
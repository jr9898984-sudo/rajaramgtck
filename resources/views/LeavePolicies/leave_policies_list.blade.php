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
                                <h4 class="card-title">Leave Policy List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        

                                    <form action="{{ '/leave-policies' }}" method="GET">
                                        <div class="form-row">
                                            <x-company_hierarchy_dropdown 
                                                    label="Group Names" 
                                                    name="companySelect" 
                                                    :options="$companies" 
                                                    valueKey="company_id" 
                                                    displayKey="company_name" 
                                                    defaultOption="Select Group Name" 
                                                    colSize="4" 
                                                    :oldName="old('company_id', $leavePolicy->company_id ?? '')" 
                                                    :preselect="old('company_id', $_GET['companySelect'] ?? $leavePolicy->company_id ?? '')" 
                                                />

                                                <x-company_hierarchy_dropdown 
                                                    label="Entity Names" 
                                                    name="entitySelect" 
                                                    :options="[]" 
                                                    valueKey="company_entity_id" 
                                                    displayKey="entity_name" 
                                                    defaultOption="Select Entity Name" 
                                                    :disabled="true" 
                                                    :oldName="old('company_entity_id', $leavePolicy->company_entity_id ?? '')" 
                                                    :preselect="old('company_entity_id', $_GET['entitySelect'] ?? $leavePolicy->company_entity_id ?? '')" 
                                                />

                                                <x-company_hierarchy_dropdown 
                                                    label="Branch Names" 
                                                    name="branchSelect" 
                                                    :options="[]" 
                                                    valueKey="company_branch_id" 
                                                    displayKey="branch_name" 
                                                    defaultOption="Select Branch Name" 
                                                    :disabled="true" 
                                                    :oldName="old('company_branch_id', $leavePolicy->branch_entity_id ?? '')" 
                                                    :preselect="old('company_branch_id', $_GET['branchSelect'] ?? $leavePolicy->branch_entity_id ?? '')" 
                                                />

                                            <!-- Button container with flexbox to align buttons side by side -->
                                            <div class="d-flex justify-content-between w-100">
                                                <!-- Left-aligned buttons -->
                                                <div>
                                                    <button class="btn btn-primary" type="submit">Search</button>
                                                    {!! request()->has('branchSelect') ? '<a href="'.route('leave-policies.index').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                                    </div>

                                                <!-- Right-aligned button -->
                                                <a href="{{ route('leave-policies.create') }}" class="btn btn-primary ms-auto">Add New Policy</a>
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
                                            <th>Branch Name</th>
                                            <th>Leave Type</th>
                                            <th>Days Allowed</th>
                                            <th>Carry Over Days</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($leavePolicies) && $leavePolicies->isNotEmpty())
                                            @foreach($leavePolicies as $policy)
                                                <tr>
                                                    <td>
                                                        {{ $policy->company ? $policy->branchEntity->branch_name : 'No Branch' }}
                                                    </td>
                                                    <td>{{ $policy->leave_type ?? 'N/A' }}</td>
                                                    <td>{{ $policy->allowed_days_per_year ?? 'N/A' }}</td>
                                                    <td>{{ $policy->carry_over_days ?? 'N/A' }}</td>
                                                    <td>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('leave-policies.create', ['policy_id' => $policy->policy_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                         
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deletePolicy({{ $policy->policy_id }}, '{{ $policy->leave_type }}', '{{ $policy->company ? $policy->company->company_name : '' }}')">
                                                        Delete
                                                         </button>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No leave policies available.</td>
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
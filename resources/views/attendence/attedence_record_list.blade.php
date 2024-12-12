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
                                        

                                    <form action="{{ '/attendence-record' }}" method="GET">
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
                                                    {!! request()->has('branchSelect') ? '<a href="'.route('attendence-record.index').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                                    </div>

                                                <!-- Right-aligned button -->
                                                <a href="{{ route('attendence-record.create') }}" class="btn btn-primary ms-auto">Add New Policy</a>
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
                                        @if(isset($attendance) && $attendance->isNotEmpty())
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
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No attendence available.</td>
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





<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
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

            <!-- Search Form -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Leave Register</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/leave-register-list') }}" method="get">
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
                                    <div class="form-group col-md-3">
                                        <button type="submit" class="btn btn-primary mt-2">Search</button>
                                        {!! request()->has('branchSelect') ? '<a href="leave-register-list" class="btn btn-dark ms-2">List All</a>' : '' !!}

                                    </div>
                                </div>
                            </form>
                        </div>
                
                        <div class="card-header">
                            <h4 class="card-title">Leave Register Data</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>Branch Name</th>
                                        <th>Employee Name</th>
                                        <th>Employee ID</th>
                                        <th>Year</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; ?>
                                    @foreach($detailsData as $detail)
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td>{{ $detail->branch_name }}</td>
                                            <td>{{ $detail->fullname }}</td>
                                            <td>{{ $detail->employee_id }}</td>
                                            <td>{{ \Carbon\Carbon::parse($detail->monthly_start_date)->format('Y') }}</td>
                                            <td>
                                            <a class="btn btn-primary btn-sm" href="{{ url('leave-register-formf-generate/leaveFormF/' . $detail->branch_entity_id . '/' . $detail->employee_id . '/' . \Carbon\Carbon::parse($detail->monthly_start_date)->format('Y')) }}">
                                                Download Form F
                                            </a>

                                            <a class="btn btn-secondary btn-sm" href="{{ url('leave-register-formh-generate/leaveFormH/' . ($detail->branch_entity_id ) . '/' . $detail->employee_id . '/' . \Carbon\Carbon::parse($detail->monthly_start_date)->format('Y')) }}">
                                                Download Form H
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

<!-- Include Flatpickr and Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- <script src="../assets/js/pdf-generate-datepicker.js"></script> -->



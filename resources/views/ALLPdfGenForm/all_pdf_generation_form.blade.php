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
            
            <!-- Success and Error Messages -->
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

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">PDF Generation forms</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">

                                    <form action="{{ url('/set-pdf-generation-forms') }}" method="POST">
                                    @csrf <!-- CSRF token for protection -->
                                        <div class="form-row">

                                            <div class="form-group col-md-3">
                                                <label class="required" for="generate_form_name"> Generate Form  Name <span class="requiredClass">*</span>:</label>
                                                <select class="form-control @error('generate_form_name') is-invalid @enderror" id="generate_form_name" name="generate_form_name">
                                                    <option value="">Select Name</option>
                                                    <option value="attendance-register">Attendance Register</option>
                                                    <option value="pay-register">Pay Register</option>


                                                </select>
                                                @error('generate_form_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <x-company_hierarchy_dropdown
                                                    label="Group Names"
                                                    name="companySelect"
                                                    :options="$companies"
                                                    valueKey="company_id"
                                                    displayKey="company_name"
                                                    defaultOption="Select Group Name"
                                                    colSize="3"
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
                                                    colSize="3"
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
                                                    colSize="3"
                                                    :oldName="old('company_branch_id')"
                                                />

                                            <!-- Date Range Input -->
                                            <div class="form-group col-md-3">
                                                <label for="date_range">Select Date Range <span class="requiredClass">*</span>:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-white border-right-0" id="date-icon">
                                                            <i class="fas fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" 
                                                           class="form-control flatpickr-input @error('date_range') is-invalid @enderror" 
                                                           id="date_range" 
                                                           name="date_range" 
                                                           placeholder="Select Date Range" 
                                                           value="{{ old('date_range', $attendance->date_range ?? '') }}" 
                                                           required>
                                                </div>
                                            </div>

                                        </div>
                                  
                                        <div class="form-row">
                                        <!-- Other form fields -->

                                        <div class="col-sm-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary mt-6">Generate table</button>
                                        </div>
                                    </div>
                                    @php
                                    print_r(isset($attendanceattendanceDetailsData));
                                    @endphp
                                    </form>
                                    </div>

                                </div>
                            </div>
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
<script src="../assets/js/pdf-generate-datepicker.js"></script>



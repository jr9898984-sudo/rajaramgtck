<div class="content-page">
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


    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <!-- Job Details Card -->
                <div class="card bg-secondary mt-4" id="jobDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Job Details</h4>
                    </div>
                    <div class="card-body bg-primary" id="jobDetailsForm">
                        <div class="job-info">
                            <form action="{{ url('/store-job-info') }}" method="post" id="detailsForm" novalidate>
                                @csrf
                                <div class="row">
                                    <!-- Job Information Section -->
                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Job Information</h5>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="company_entity_name">Entity / Company Name:</label>
<<<<<<<<< Temporary merge branch 1
                                        <input type="text" class="form-control  @error('company_entity_name') is-invalid @enderror" id="company_entity_name" name="company_entity_name" placeholder="Enter Entity / Company Name"
                                        value="{{ isset($companyData) ? $companyData->company_entity_name : old('company_entity_name')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="business_unit">Business Unit:</label>
                                        <input type="text" class="form-control  @error('business_unit') is-invalid @enderror" id="business_unit" name="business_unit" placeholder="Enter Business Unit"
                                        value="{{ isset($companyData) ? $companyData->business_unit : old('business_unit')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="department">Department:</label>
                                        <input type="text" class="form-control   @error('department') is-invalid @enderror" id="department" name="department" placeholder="Enter Department"
                                        value="{{ isset($companyData) ? $companyData->department : old('department')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="sub_department">Sub Department:</label>
<<<<<<<<< Temporary merge branch 1
                                        <input type="text" class="form-control  @error('sub_department') is-invalid @enderror" id="sub_department" name="sub_department" placeholder="Enter Sub Department"
                                        value="{{ isset($companyData) ? $companyData->sub_department : old('sub_department')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="function">Function:</label>
                                        <input type="text" class="form-control  @error('function') is-invalid @enderror" id="function" name="function" placeholder="Enter Function"
                                        value="{{ isset($companyData) ? $companyData->function : old('function')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="sub_function">Sub Function:</label>
                                        <input type="text" class="form-control  @error('sub_function') is-invalid @enderror" id="sub_function" name="sub_function" placeholder="Enter Sub Function"
                                        value="{{ isset($companyData) ? $companyData->sub_function : old('sub_function')}}" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="zone">Zone:</label>
                                        <input type="text" class="form-control  @error('zone') is-invalid @enderror" id="zone" name="zone" placeholder="Enter Zone"
                                        value="{{ isset($companyData) ? $companyData->zone : old('zone')}}" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="grade">Grade:</label>
                                        <input type="text" class="form-control  @error('grade') is-invalid @enderror" id="grade" name="grade" placeholder="Enter Grade"
                                        value="{{ isset($companyData) ? $companyData->grade : old('grade')}}" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="brand">Band:</label>
                                        <input type="text" class="form-control  @error('brand') is-invalid @enderror" id="brand" name="brand" placeholder="Enter Band"
                                        value="{{ isset($companyData) ? $companyData->brand : old('brand')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="designation">Designation:</label>
                                        <input type="text" class="form-control  @error('designation') is-invalid @enderror" id="designation" name="designation" placeholder="Enter Designation"
                                        value="{{ isset($companyData) ? $companyData->designation : old('designation')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="reporting_manager_name">Reporting Manager Name:</label>
<<<<<<<<< Temporary merge branch 1
                                        <input type="text" class="form-control @error('reporting_manager_name') is-invalid @enderror " id="reporting_manager_name" name="reporting_manager_name" placeholder="Enter Reporting Manager Name"
                                        value="{{ isset($companyData) ? $companyData->reporting_manager_name : old('reporting_manager_name')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="work_location">Work Location:</label>
                                        <input type="text" class="form-control  @error('work_location') is-invalid @enderror" id="work_location" name="work_location" placeholder="Enter Work Location"
                                        value="{{ isset($companyData) ? $companyData->work_location : old('work_location')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_state">Statutory State:</label>
                                        <input type="text" class="form-control  @error('statutory_state') is-invalid @enderror" id="statutory_state" name="statutory_state" placeholder="Enter Statutory State"
                                        value="{{ isset($companyData) ? $companyData->statutory_state : old('statutorylocation_code')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_city">Statutory City:</label>
                                        <input type="text" class="form-control  @error('statutory_city') is-invalid @enderror" id="statutory_city" name="statutory_city" placeholder="Enter Statutory City"
                                        value="{{ isset($companyData) ? $companyData->statutory_city : old('statutorylocation_code')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutorylocation_code">Statutory Location Code:</label>
                                        <input type="text" class="form-control  @error('statutorylocation_code') is-invalid @enderror" id="statutorylocation_code" name="statutorylocation_code" placeholder="Enter Statutory Location Code"
                                        value="{{ isset($companyData) ? $companyData->statutorylocation_code : old('statutorylocation_code')}}">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="employee_status">Employee Status:</label>
                                        <input type="text" class="form-control  @error('employee_status') is-invalid @enderror" id="employee_status" name="employee_status" placeholder="Enter Employee Status"
                                        value="{{ isset($companyData) ? $companyData->employee_status : old('statutorylocation_code')}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employment_type">Employment Type:</label>
                                        <input type="text" class="form-control  @error('employment_type') is-invalid @enderror" id="employment_type" name="employment_type" placeholder="Enter Employment Type"
                                        value="{{ isset($companyData) ? $companyData->employment_type : old('employment_type')}}" >
=========
                                        <input type="text" class="form-control" id="statutory_state" name="statutory_state" placeholder="Enter Statutory State">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_city">Statutory City:</label>
                                        <input type="text" class="form-control" id="statutory_city" name="statutory_city" placeholder="Enter Statutory City">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_location_code">Statutory Location Code:</label>
                                        <input type="text" class="form-control" id="statutory_location_code" name="statutory_location_code" placeholder="Enter Statutory Location Code">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_location_name">Statutory Location Name:</label>
                                        <input type="text" class="form-control" id="statutory_location_name" name="statutory_location_name" placeholder="Enter Statutory Location Name">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employment_type">Employment Type:</label>
                                        <select class="form-control" id="employment_type" name="employment_type" required>
                                            <option value="" disabled selected>Select Employment Type</option>
                                            <option value="fulltime">Full Time</option>
                                            <option value="FTC">FTC</option>
                                            <option value="offroll">Off Roll</option>
                                            <option value="consultant">Consultant</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employee_status">Employee Status:</label>
                                        <input type="text" class="form-control" id="employee_status" name="employee_status" placeholder="Enter Employee Status">
>>>>>>>>> Temporary merge branch 2
                                    </div>
                                </div>



                                <!-- Button Group for Job Details -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitJobDetailsBtn">Submit</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" id="jobBackBtn">Back</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

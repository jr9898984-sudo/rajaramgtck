<div class="content-page">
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
                                    <!-- Job Details Section -->
                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Job Information</h5>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_name">Entity / Company Name:</label>
                                        <input type="text" class="form-control  @error('entity_name') is-invalid @enderror" id="entity_name" name="entity_name" placeholder="Enter Entity / Company Name" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="business_unit">Business Unit:</label>
                                        <input type="text" class="form-control  @error('business_unit') is-invalid @enderror" id="business_unit" name="business_unit" placeholder="Enter Business Unit" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="department">Department:</label>
                                        <input type="text" class="form-control   @error('department') is-invalid @enderror" id="department" name="department" placeholder="Enter Department" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="sub_department">Sub Department:</label>
                                        <input type="text" class="form-control  @error('sub_department') is-invalid @enderror" id="sub_department" name="sub_department" placeholder="Enter Sub Department" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="function">Function:</label>
                                        <input type="text" class="form-control  @error('function') is-invalid @enderror" id="function" name="function" placeholder="Enter Function" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="sub_function">Sub Function:</label>
                                        <input type="text" class="form-control  @error('sub_function') is-invalid @enderror" id="sub_function" name="sub_function" placeholder="Enter Sub Function" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="zone">Zone:</label>
                                        <input type="text" class="form-control  @error('zone') is-invalid @enderror" id="zone" name="zone" placeholder="Enter Zone" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="grade">Grade:</label>
                                        <input type="text" class="form-control  @error('grade') is-invalid @enderror" id="grade" name="grade" placeholder="Enter Grade" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="band">Band:</label>
                                        <input type="text" class="form-control  @error('band') is-invalid @enderror" id="band" name="band" placeholder="Enter Band" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="designation">Designation:</label>
                                        <input type="text" class="form-control  @error('designation') is-invalid @enderror" id="designation" name="designation" placeholder="Enter Designation" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="reporting_manager">Reporting Manager Name:</label>
                                        <input type="text" class="form-control @error('reporting_manager') is-invalid @enderror " id="reporting_manager" name="reporting_manager" placeholder="Enter Reporting Manager Name" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="work_location">Work Location:</label>
                                        <input type="text" class="form-control  @error('work_location') is-invalid @enderror" id="work_location" name="work_location" placeholder="Enter Work Location" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_state">Statutory State:</label>
                                        <input type="text" class="form-control  @error('statutory_state') is-invalid @enderror" id="statutory_state" name="statutory_state" placeholder="Enter Statutory State">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_city">Statutory City:</label>
                                        <input type="text" class="form-control  @error('statutory_city') is-invalid @enderror" id="statutory_city" name="statutory_city" placeholder="Enter Statutory City" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_location_code">Statutory Location Code:</label>
                                        <input type="text" class="form-control  @error('statutory_location_code') is-invalid @enderror" id="statutory_location_code" name="statutory_location_code" placeholder="Enter Statutory Location Code">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_location_name">Statutory Location Name:</label>
                                        <input type="text" class="form-control  @error('statutory_location_name') is-invalid @enderror" id="statutory_location_name" name="statutory_location_name" placeholder="Enter Statutory Location Name" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employee_status">Employee Status:</label>
                                        <input type="text" class="form-control  @error('employee_status') is-invalid @enderror" id="employee_status" name="employee_status" placeholder="Enter Employee Status" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employment_type">Employment Type:</label>
                                        <input type="text" class="form-control  @error('employment_type') is-invalid @enderror" id="employment_type" name="employment_type" placeholder="Enter Employment Type" >
                                    </div>
                                </div>

                                <!-- Button Group for Job Details -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitJobDetailsBtn">Save & Next</button>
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

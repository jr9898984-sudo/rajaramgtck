<div class="content-page">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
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
                                        <input type="text" class="form-control" id="company_entity_name" name="company_entity_name" placeholder="Enter Entity / Company Name" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="business_unit">Business Unit:</label>
                                        <input type="text" class="form-control" id="business_unit" name="business_unit" placeholder="Enter Business Unit" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="department">Department:</label>
                                        <input type="text" class="form-control" id="department" name="department" placeholder="Enter Department" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="sub_department">Sub Department:</label>
                                        <input type="text" class="form-control" id="sub_department" name="sub_department" placeholder="Enter Sub Department">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="function">Function:</label>
                                        <input type="text" class="form-control" id="function" name="function" placeholder="Enter Function" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="sub_function">Sub Function:</label>
                                        <input type="text" class="form-control" id="sub_function" name="sub_function" placeholder="Enter Sub Function">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="zone">Zone:</label>
                                        <input type="text" class="form-control" id="zone" name="zone" placeholder="Enter Zone">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="grade">Grade:</label>
                                        <input type="text" class="form-control" id="grade" name="grade" placeholder="Enter Grade">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="brand">Brand:</label>
                                        <input type="text" class="form-control" id="brand" name="brand" placeholder="Enter Brand">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="designation">Designation:</label>
                                        <input type="text" class="form-control" id="designation" name="designation" placeholder="Enter Designation" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="reporting_manager_name">Reporting Manager Name:</label>
                                        <input type="text" class="form-control" id="reporting_manager_name" name="reporting_manager_name" placeholder="Enter Reporting Manager Name">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="work_location">Work Location:</label>
                                        <input type="text" class="form-control" id="work_location" name="work_location" placeholder="Enter Work Location" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_state">Statutory State:</label>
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

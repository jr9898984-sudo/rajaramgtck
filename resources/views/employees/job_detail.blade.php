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
                                    <!-- Job Details Section -->
                                    <div class="form-group col-md-12">
                                        <h5 class="text-white">Job Information</h5>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_name">Entity / Company Name:</label>
                                        <input type="text" class="form-control" id="entity_name" name="entity_name" placeholder="Enter Entity / Company Name" required>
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
                                        <input type="text" class="form-control" id="sub_department" name="sub_department" placeholder="Enter Sub Department" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="function">Function:</label>
                                        <input type="text" class="form-control" id="function" name="function" placeholder="Enter Function" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="sub_function">Sub Function:</label>
                                        <input type="text" class="form-control" id="sub_function" name="sub_function" placeholder="Enter Sub Function" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="zone">Zone:</label>
                                        <input type="text" class="form-control" id="zone" name="zone" placeholder="Enter Zone" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="grade">Grade:</label>
                                        <input type="text" class="form-control" id="grade" name="grade" placeholder="Enter Grade" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="band">Band:</label>
                                        <input type="text" class="form-control" id="band" name="band" placeholder="Enter Band" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="designation">Designation:</label>
                                        <input type="text" class="form-control" id="designation" name="designation" placeholder="Enter Designation" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="reporting_manager">Reporting Manager Name:</label>
                                        <input type="text" class="form-control" id="reporting_manager" name="reporting_manager" placeholder="Enter Reporting Manager Name" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="work_location">Work Location:</label>
                                        <input type="text" class="form-control" id="work_location" name="work_location" placeholder="Enter Work Location" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_state">Statutory State:</label>
                                        <input type="text" class="form-control" id="statutory_state" name="statutory_state" placeholder="Enter Statutory State" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_city">Statutory City:</label>
                                        <input type="text" class="form-control" id="statutory_city" name="statutory_city" placeholder="Enter Statutory City" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_location_code">Statutory Location Code:</label>
                                        <input type="text" class="form-control" id="statutory_location_code" name="statutory_location_code" placeholder="Enter Statutory Location Code" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="statutory_location_name">Statutory Location Name:</label>
                                        <input type="text" class="form-control" id="statutory_location_name" name="statutory_location_name" placeholder="Enter Statutory Location Name" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employee_status">Employee Status:</label>
                                        <input type="text" class="form-control" id="employee_status" name="employee_status" placeholder="Enter Employee Status" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employment_type">Employment Type:</label>
                                        <input type="text" class="form-control" id="employment_type" name="employment_type" placeholder="Enter Employment Type" required>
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

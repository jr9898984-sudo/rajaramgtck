<div class="wrapper">
<div class="content-page">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <!-- Primary Details Card -->
                <div class="card bg-secondary" id="primaryDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Personal Details</h4>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form action="{{ url('/employees/store') }}" method="post" id="detailsForm" novalidate>
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employee_id">Employee ID:</label>
                                        <input type="text" class="form-control" id="employee_id" name="employee_id" placeholder="Enter Employee ID" required>
                                    </div>

                                    <!-- Title -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="title">Title:</label>
                                        <input type="text" class="form-control" id="title" name="title" placeholder="Enter Title" required>
                                    </div>

                                    <!-- First Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="first_name">First Name:</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Enter First Name" required>
                                    </div>

                                    <!-- Middle Name -->
                                    <div class="form-group col-md-4">
                                        <label for="middle_name">Middle Name:</label>
                                        <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Enter Middle Name">
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="last_name">Last Name:</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter Last Name" required>
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group col-md-4">
                                        <label for="gender">Gender:</label>
                                        <select class="form-control @error('gender') is-invalid @enderror" id="gender"
                                            name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    <!-- Father Name -->
                                    <div class="form-group col-md-4">
                                        <label for="father_name">Father Name:</label>
                                        <input type="text" class="form-control" id="father_name" name="father_name" placeholder="Enter Father's Name">
                                    </div>

                                    <!-- Mother Name -->
                                    <div class="form-group col-md-4">
                                        <label for="mother_name">Mother Name:</label>
                                        <input type="text" class="form-control" id="mother_name" name="mother_name" placeholder="Enter Mother's Name">
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="dob">Date of Birth:</label>
                                        <input type="date" class="form-control" id="dob" name="dob">
                                    </div>

                                    <!-- Place of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="place_of_birth">Place of Birth:</label>
                                        <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" placeholder="Enter Place of Birth">
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group col-md-4">
                                        <label for="marital_status">Marital Status:</label>
                                        <select class="form-control @error('marital_status') is-invalid @enderror"
                                            id="marital_status" name="marital_status">
                                            <option value="">Select Status</option>
                                            <option value="single">Single</option>
                                            <option value="married">Married</option>
                                            <option value="divorced">Divorced</option>
                                            <option value="widowed">Widowed</option>
                                        </select>
                                    </div>

                                    <!-- Blood Group -->
                                    <div class="form-group col-md-4">
                                        <label for="blood_group">Blood Group:</label>
                                        <select class="form-control @error('blood_group') is-invalid @enderror"
                                            id="blood_group" name="blood_group">
                                            <option value="">Select Blood Group</option>
                                            <option value="A+">A+</option>
                                            <option value="A-">A-</option>
                                            <option value="B+">B+</option>
                                            <option value="B-">B-</option>
                                            <option value="AB+">AB+</option>
                                            <option value="AB-">AB-</option>
                                            <option value="O+">O+</option>
                                            <option value="O-">O-</option>
                                        </select>
                                    </div>

                                    <!-- Nationality -->
                                    <div class="form-group col-md-4">
                                        <label for="nationality">Nationality:</label>
                                        <input type="text" class="form-control" id="nationality" name="nationality" placeholder="Enter Nationality">
                                    </div>
                                </div>

                                <!-- Button Group for Primary Details -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-dark mt-2 mx-4" id="saveNextBtn">Save & Next</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4" onclick="window.location='{{ url('/employees') }}';">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Address Details Card (Initially Hidden) -->
                <div class="card bg-secondary mt-4" id="addressDetailsCard" style="display:none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <!-- Breadcrumb Navigation -->
                        <div class="navbar-breadcrumb">
                            <nav aria-label="breadcrumb">
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0)" class="text-white" id="primaryDetailsLink">
                                            <h4 class="card-title text-dark">Primary Details</h4>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active text-white" aria-current="page" id="addressDetailsLink">
                                        <h4 class="card-title text-white">Address Details</h4>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="card-body bg-primary" id="addressDetailsForm">
                        <div class="address-info">
                            <div class="row">
                                <!-- Current Address Section -->
                                <div class="form-group col-md-12">
                                    <h5 class="text-white">Current Address</h5>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="current_city">City:</label>
                                    <input type="text" class="form-control" id="current_city" name="current_city" placeholder="Enter City" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="current_state">State:</label>
                                    <input type="text" class="form-control" id="current_state" name="current_state" placeholder="Enter State" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="current_zip_code">Zip Code:</label>
                                    <input type="text" class="form-control" id="current_zip_code" name="current_zip_code" placeholder="Enter Zip Code" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="current_country">Country:</label>
                                    <input type="text" class="form-control" id="current_country" name="current_country" placeholder="Enter Country" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="current_address_line1">Address Line 1:</label>
                                    <textarea class="form-control" id="current_address_line1" name="current_address_line1" placeholder="Enter Address Line 1" required></textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <!-- Checkbox to Copy Current Address to Permanent Address -->
                                <input type="checkbox" id="copyAddress" name="copyAddress">
                                <label for="copyAddress" class="text-white">Same as Current Address</label>
                            </div>

                            <!-- Permanent Address Section -->
                            <div class="row" id="permanentAddressSection">
                                <div class="form-group col-md-12">
                                    <h5 class="text-white">Permanent Address</h5>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="permanent_city">City:</label>
                                    <input type="text" class="form-control" id="permanent_city" name="permanent_city" placeholder="Enter City" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="permanent_state">State:</label>
                                    <input type="text" class="form-control" id="permanent_state" name="permanent_state" placeholder="Enter State" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="permanent_zip_code">Zip Code:</label>
                                    <input type="text" class="form-control" id="permanent_zip_code" name="permanent_zip_code" placeholder="Enter Zip Code" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="permanent_country">Country:</label>
                                    <input type="text" class="form-control" id="permanent_country" name="permanent_country" placeholder="Enter Country" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="permanent_address_line1">Address Line 1:</label>
                                    <textarea class="form-control" id="permanent_address_line1" name="permanent_address_line1" placeholder="Enter Address Line 1" required></textarea>
                                </div>
                            </div>

                            <!-- Button Group for Address Details -->
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitAddressBtn">Save & Next</button>
                                <button type="button" class="btn btn-danger mt-2 mx-4" id="contactBackBtn">Back</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Details Card (Initially Hidden) -->
                <div class="card bg-secondary mt-4" id="contactDetailsCard" style="display:none;">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <!-- Breadcrumb Navigation -->
                    <div class="navbar-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="javascript:void(0)" class="text-white" id="personalDetailsLink" onclick="showPersonalDetails();">
                                        <h4 class="card-title text-dark">Personal Details</h4>
                                    </a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="javascript:void(0)" class="text-white" id="addressDetailsLink" onclick="showAddressDetails();">
                                        <h4 class="card-title text-dark">Address Details</h4>
                                    </a>
                                </li>
                                <li class="breadcrumb-item active text-white" aria-current="page" id="contactDetailsLink">
                                    <h4 class="card-title text-white">Contact Details</h4>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

                    <div class="card-body bg-primary" id="contactDetailsForm">
                        <div class="contact-info">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label class="required" for="mobile_number">Mobile Number:</label>
                                    <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                                    <input type="text" class="form-control" id="alternate_mobile_number" name="alternate_mobile_number" placeholder="Enter Alternate Mobile Number">
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="official_email">Official Email ID:</label>
                                    <input type="email" class="form-control" id="official_email" name="official_email" placeholder="Enter Official Email ID" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="required" for="personal_email">Personal Email ID:</label>
                                    <input type="email" class="form-control" id="personal_email" name="personal_email" placeholder="Enter Personal Email ID" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="work_phone_number">Work Phone Number:</label>
                                    <input type="text" class="form-control" id="work_phone_number" name="work_phone_number" placeholder="Enter Work Phone Number">
                                </div>
                            </div>

                            <!-- Button Group for Contact Details -->
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-dark mt-2 mx-4" id="submitContactBtn">Submit</button>
                                <button type="button" class="btn btn-danger mt-2 mx-4" id="addressBackBtn">Back</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Details Card (Initially Hidden) -->
<div class="card bg-secondary mt-4" id="jobDetailsCard" style="display:none;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <!-- Breadcrumb Navigation -->
        <div class="navbar-breadcrumb">
            <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0)" class="text-white" id="addressDetailsLink">
                            <h4 class="card-title text-dark">Address Details</h4>
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-white" aria-current="page" id="jobDetailsLink">
                        <h4 class="card-title text-white">Job Details</h4>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    <div class="card-body bg-primary" id="jobDetailsForm">
        <div class="job-info">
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
        </div>
    </div>
</div>

            </div>
        </div>
    </div>
</div>

<!-- JavaScript for handling form transitions -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#saveNextBtn').on('click', function(event) {
            event.preventDefault(); // Prevent the form from submitting

            // Optionally validate the form here if needed

            // Hide personal details form and show address details form
            $('#primaryDetailsCard').hide();
            $('#addressDetailsCard').show();
        });

        // Optional: Implement the "Back" button functionality for Address Details
        $('#contactBackBtn').on('click', function() {
            $('#addressDetailsCard').hide();
            $('#primaryDetailsCard').show();
        });

        // Show Contact Details form after Address Details
        $('#submitAddressBtn').on('click', function(event) {
            event.preventDefault(); // Prevent the form from submitting

            // Hide address details form and show contact details form
            $('#addressDetailsCard').hide();
            $('#contactDetailsCard').show();
        });

        // Optional: Implement the "Back" button functionality for Contact Details
        $('#addressBackBtn').on('click', function() {
            $('#contactDetailsCard').hide();
            $('#addressDetailsCard').show();
        });
        $('#jobBackBtn').on('click', function() {
            $('#jobDetailsCard').hide();
            $('#addressDetailsCard').show();
        });
        // Copy Current Address to Permanent Address
        $('#copyAddress').on('change', function() {
            if ($(this).is(':checked')) {
                $('#permanent_city').val($('#current_city').val());
                $('#permanent_state').val($('#current_state').val());
                $('#permanent_zip_code').val($('#current_zip_code').val());
                $('#permanent_country').val($('#current_country').val());
                $('#permanent_address_line1').val($('#current_address_line1').val());
            } else {
                $('#permanent_city, #permanent_state, #permanent_zip_code, #permanent_country, #permanent_address_line1').val('');
            }
        });
    });
</script>

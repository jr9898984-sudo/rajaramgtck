<div class="content-page">
    <div class="container-fluid">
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
                <!-- Primary Details Card -->
                <div class="card bg-secondary" id="primaryDetailsCard">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white">Primary Details</h4>
                    </div>

                    <div class="card-body bg-primary">
                        <div class="new-user-info">
                            <form id="primaryDetailsForm">
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                    <!-- Employee ID -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="employee_id">Employee ID:</label>
                                        <input type="text" class="form-control" id="employee_id" name="employee_id" placeholder="Employee ID" required>
                                    </div>

                                    <!-- First Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="first_name">First Name:</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" required>
                                    </div>

                                    <!-- Middle Name -->
                                    <div class="form-group col-md-4">
                                        <label for="middle_name">Middle Name:</label>
                                        <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Middle Name">
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="last_name">Last Name:</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" required>
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group col-md-4">
                                        <label for="gender">Gender:</label>
                                        <select class="form-control" id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-4">
                                        <label for="dob">Date of Birth:</label>
                                        <input type="date" class="form-control" id="dob" name="dob">
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group col-md-4">
                                        <label for="marital_status">Marital Status:</label>
                                        <select class="form-control" id="marital_status" name="marital_status">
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
                                        <select class="form-control" id="blood_group" name="blood_group">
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

                                    <!-- Physically Handicapped -->
                                    <div class="form-group col-md-4">
                                        <label for="handicapped">Physically Handicapped:</label>
                                        <select class="form-control" id="handicapped" name="handicapped">
                                            <option value="">Select Option</option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>

                                    <!-- Nationality -->
                                    <div class="form-group col-md-4">
                                        <label for="nationality">Nationality:</label>
                                        <input type="text" class="form-control" id="nationality" name="nationality" placeholder="Nationality">
                                    </div>
                                </div>

                                <!-- Button Group for Primary Details -->
                                <div class="form-group text-center">
                                    <button type="button" class="btn btn-dark mt-2 mx-4" id="saveNextBtn">Save & Next</button>
                                    <button type="submit" class="btn btn-success mt-2 mx-4">Save</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4">Cancel</button>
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
                                            <h4 class="card-title text-white">Primary Details</h4>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active text-white" aria-current="page">
                                        <h4 class="card-title text-white">Address Details</h4>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="card-body bg-primary">
                        <div class="address-info">
                            <form action="{{ url('/branch-entity/address') }}" method="post" id="addressDetailsForm">
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                    <!-- Current Address Section -->
                                    <div class="form-group col-md-12">
                                    <h5 class="text-white">Current Address</h5>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_city">City:</label>
                                        <input type="text" class="form-control" id="current_city" name="current_city" placeholder="City" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_state">State:</label>
                                        <input type="text" class="form-control" id="current_state" name="current_state" placeholder="State" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_zip_code">Zip Code:</label>
                                        <input type="text" class="form-control" id="current_zip_code" name="current_zip_code" placeholder="Zip Code" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_country">Country:</label>
                                        <input type="text" class="form-control" id="current_country" name="current_country" placeholder="Country" required>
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
                                        <input type="text" class="form-control" id="permanent_city" name="permanent_city" placeholder="City" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_state">State:</label>
                                        <input type="text" class="form-control" id="permanent_state" name="permanent_state" placeholder="State" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_zip_code">Zip Code:</label>
                                        <input type="text" class="form-control" id="permanent_zip_code" name="permanent_zip_code" placeholder="Zip Code" required>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_country">Country:</label>
                                        <input type="text" class="form-control" id="permanent_country" name="permanent_country" placeholder="Country" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_address_line1">Address Line 1:</label>
                                        <textarea class="form-control" id="permanent_address_line1" name="permanent_address_line1" placeholder="Enter Permanent Address Line 1" required></textarea>
                                    </div>

                                </div>

                                <!-- Button Group for Address Details -->
                                <div class="form-group text-center">
                                <button type="button" class="btn btn-dark mt-2 mx-4" id="contactBackBtn">Back</button>
                                    <button type="button" class="btn btn-dark mt-2 mx-4" id="addressSaveNextBtn">Save & Next</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4">Cancel</button>
                                </div>
                            </form>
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
                                        <a href="javascript:void(0)" class="text-white" id="primaryDetailsLinkContact">
                                            <h4 class="card-title text-white">Primary Details</h4>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active text-white" aria-current="page">
                                        <h4 class="card-title text-white">Contact Details</h4>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="card-body bg-primary">
                        <div class="contact-info">
                            <form action="{{ url('/branch-entity/contact') }} " method="post" id="contactDetailsForm">
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                    <!-- Phone Number -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="phone_number">Phone Number:</label>
                                        <input type="text" class="form-control  @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" placeholder="Phone Number" >
                                    </div>

                                    <!-- Email -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="email">Email:</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror " id="email" name="email" placeholder="Email" >
                                    </div>

                                    <!-- Emergency Contact Name -->
                                    <div class="form-group col-md-4">
                                        <label for="emergency_contact_name">Emergency Contact Name:</label>
                                        <input type="text" class="form-control @error('emergency_contact_name') is-invalid @enderror" id="emergency_contact_name" name="emergency_contact_name" placeholder="Emergency Contact Name">
                                    </div>

                                    <!-- Emergency Contact Phone -->
                                    <div class="form-group col-md-4">
                                        <label for="emergency_contact_phone">Emergency Contact Phone:</label>
                                        <input type="text" class="form-control @error('emergency_contact_phone') is-invalid @enderror" id="emergency_contact_phone" name="emergency_contact_phone" placeholder="Emergency Contact Phone">
                                    </div>

                                    <!-- Relationship -->
                                    <div class="form-group col-md-4">
                                        <label for="relationship">Relationship:</label>
                                        <input type="text" class="form-control @error('relationship') is-invalid @enderror" id="relationship" name="relationship" placeholder="Relationship">
                                    </div>
                                </div>

                                <!-- Button Group for Contact Details -->
                                <div class="form-group text-center">
                                    <button type="button" class="btn btn-dark mt-2 mx-4" id="contactBackBtn">Back</button>
                                    <button type="submit" class="btn btn-success mt-2 mx-4">Save Contact</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="card bg-secondary mt-4" id="identityinformation" style="display:none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <!-- Breadcrumb Navigation -->
                        <div class="navbar-breadcrumb">
                            <nav aria-label="breadcrumb">
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0)" class="text-white" id="primaryDetailsLinkContact">
                                            <h4 class="card-title text-white">Primary Details</h4>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0)" class="text-white" id="primaryDetailsLinkContact">
                                            <h4 class="card-title text-white">Primary Details</h4>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0)" class="text-white" id="primaryDetailsLinkContact">
                                            <h4 class="card-title text-white">Address Details</h4>
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item active text-white" aria-current="page">
                                        <h4 class="card-title text-white">Contact Details</h4>
                                    </li>

                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="card-body bg-primary">
                        <div class="contact-info">
                            <form action="{{ url('/branch-entity/Identity Information') }}" method="post" id="contactDetailsForm">
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                    <!-- Phone Number -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="aadhar_number">AADHAAR Number:</label>
                                        <input type="text" class="form-control @error('aadhar_number') is-invalid @enderror" id="aadhar_number" name="aadhar_number" placeholder="Aadhar Number" >
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="pan">PAN NUMBER:</label>
                                        <input type="text" class="form-control @error('pan') is-invalid @enderror" id="pan" name="pan" placeholder="Pan Number">
                                    </div>



                                <!-- Button Group for Contact Details -->
                                <div class="form-group text-center">
                                    <button type="button" class="btn btn-dark mt-2 mx-4" id="contactBackBtn">Back</button>
                                    <button type="submit" class="btn btn-success mt-2 mx-4">Save Contact</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="card bg-secondary mt-4" id="contactDetailsCard" style="display:none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <!-- Breadcrumb Navigation -->
                        <div class="navbar-breadcrumb">
                            <nav aria-label="breadcrumb">
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0)" class="text-white" id="primaryDetailsLinkContact">
                                            <h4 class="card-title text-white">Primary Details</h4>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active text-white" aria-current="page">
                                        <h4 class="card-title text-white">Contact Details</h4>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="card-body bg-primary">
                        <div class="contact-info">
                            <form action="{{ url('/branch-entity/contact') }}" method="post" id="contactDetailsForm">
                                <!-- CSRF Token -->
                                @csrf

                                <div class="row">
                                    <!-- Phone Number -->
                                    <div class="form-group col-md-4">
                                        <label class="required" for="entity_name">Entity/Company Name:</label>
                                        <input type="text" class="form-control @error('entity_name') is-invalid @enderror" id="entity_anme" name="entity_name" placeholder="Entity Name" >
                                    </div>

                                    <!-- Email -->
                                    <div class="form-group col-md-4">
                                        <label class="business_unit" for="business_unit">Bussiness Unit:</label>
                                        <input type="email" class="form-control  @error('business_unit') is-invalid @enderror" id="business_unit" name="business_unit" placeholder="Bussiness Unit" >
                                    </div>

                                    <!-- Emergency Contact Name -->
                                    <div class="form-group col-md-4">
                                        <label for="department">Department:</label>
                                        <input type="text" class="form-control @error('department') is-invalid @enderror" id="department" name="department" placeholder="Department">
                                    </div>

                                    <!-- Emergency Contact Phone -->
                                    <div class="form-group col-md-4">
                                        <label for="sub_department">Sub Department:</label>
                                        <input type="text" class="form-control @error('sub_department') is-invalid @enderror" id="sub_department" name="sub_department" placeholder="Sub Department">
                                    </div>

                                    <!-- Relationship -->
                                    <div class="form-group col-md-4">
                                        <label for="function">Function:</label>
                                        <input type="text" class="form-control @error('function') is-invalid @enderror" id="function" name="function" placeholder="Function">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="sub_function"> Sub Function:</label>
                                        <input type="text" class="form-control @error('sub_function') is-invalid @enderror" id="sub_function" name="relationship" placeholder="Relationship">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="zone">Zone:</label>
                                        <input type="text" class="form-control @error('zone') is-invalid @enderror" id="zone" name="zone" placeholder="Zone">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="grade">Grade:</label>
                                        <input type="text" class="form-control @error('grade') is-invalid @enderror" id="grade" name="grade" placeholder="Grade">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="band">Band:</label>
                                        <input type="text" class="form-control @error('band') is-invalid @enderror" id="band" name="band" placeholder="Band">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="designation">Designation:</label>
                                        <input type="text" class="form-control @error('designation') is-invalid @enderror" id="designation" name="designation" placeholder="designation">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="reporting_mngr">Reporting Manager:</label>
                                        <input type="text" class="form-control @error('reporting_mngr') is-invalid @enderror" id="reporting_mngr" name="reporting_mngr" placeholder="Reporting Manager">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="work_location">Work Location:</label>
                                        <input type="text" class="form-control @error('work_location') is-invalid @enderror" id="work_location" name="work_location" placeholder="Work Location">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="statutory_city">Statutory City:</label>
                                        <input type="text" class="form-control @error('statutory_city') is-invalid @enderror" id="statutory_city" name="statutory_city" placeholder="Statutory City">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="statutory_location_code">Statutory Location Code:</label>
                                        <input type="text" class="form-control @error('statutory_location_code') is-invalid @enderror" id="statutory_location_code" name="statutory_location_code" placeholder="Statutory Location Code">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="statutory_location_name">Statutory Location Name:</label>
                                        <input type="text" class="form-control @error('statutory_location_name') is-invalid @enderror" id="statutory_location_name" name="statutory_location_name" placeholder="Statutory Location Name">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="employee_status">Employee Status:</label>
                                        <input type="text" class="form-control @error('employee_status') is-invalid @enderror" id="employee_status" name="Employee_status" placeholder="employee Status">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="employee_type">Employee Type:</label>
                                        <input type="text" class="form-control @error('employee_type') is-invalid @enderror" id="employee_type" name="employee_type" placeholder="Employee Type">
                                    </div>

                                </div>

                                <!-- Button Group for Contact Details -->
                                <div class="form-group text-center">
                                    <button type="button" class="btn btn-dark mt-2 mx-4" id="contactBackBtn">Back</button>
                                    <button type="submit" class="btn btn-success mt-2 mx-4">Save Contact</button>
                                    <button type="button" class="btn btn-danger mt-2 mx-4">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>



<!-- JavaScript for section navigation -->
<script>
$(document).ready(function () {
    // When "Save & Next" is clicked, hide the Primary Details form and show the Address Details form
    $('#saveNextBtn').click(function () {
        $('#primaryDetailsCard').hide(); // Hide Primary Details card
        $('#addressDetailsCard').show();  // Show Address Details card
    });

    // When "Save & Next" is clicked on Address Details, hide Address Details and show Contact Details
    $('#addressSaveNextBtn').click(function () {
        $('#addressDetailsCard').hide(); // Hide Address Details card
        $('#contactDetailsCard').show();  // Show Contact Details card
    });

    // When "Back" is clicked on Contact Details, hide Contact Details and show Address Details
    $('#contactBackBtn').click(function () {
        $('#contactDetailsCard').hide(); // Hide Contact Details card
        $('#addressDetailsCard').show();  // Show Address Details card
    });

    // When "Back" is clicked, hide Address Details and show Primary Details
    $('#backBtn').click(function () {
        $('#addressDetailsCard').hide();  // Hide Address Details card
        $('#primaryDetailsCard').show();  // Show Primary Details card
    });

    // Clicking on Primary Details in the breadcrumb returns to the Primary Details form
    $('#primaryDetailsLink').click(function () {
        $('#addressDetailsCard').hide();  // Hide Address Details card
        $('#contactDetailsCard').hide();  // Hide Contact Details card
        $('#primaryDetailsCard').show();  // Show Primary Details card
    });

    // Clicking on Primary Details in the Contact breadcrumb returns to the Primary Details form
    $('#primaryDetailsLinkContact').click(function () {
        $('#addressDetailsCard').hide();  // Hide Address Details card
        $('#contactDetailsCard').hide();  // Hide Contact Details card
        $('#primaryDetailsCard').show();  // Show Primary Details card
    });
});
</script>

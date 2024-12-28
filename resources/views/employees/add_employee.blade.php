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
                                            <input type="text"
                                                class="form-control @error('employee_id') is-invalid @enderror"
                                                id="employee_id" name="employee_id" placeholder="Employee ID">
                                        </div>

                                        <!-- First Name -->
                                        <div class="form-group col-md-4">
                                            <label class="required" for="first_name">First Name:</label>

                                            <input type="text"
                                                class="form-control @error('first_name') is-invalid @enderror"
                                                id="first_name" name="first_name" placeholder="First Name">
                                        </div>

                                        <!-- Middle Name -->
                                        <div class="form-group col-md-4">
                                            <label for="middle_name">Middle Name:</label>
                                            <input type="text"
                                                class="form-control @error('middle_name') is-invalid @enderror"
                                                id="middle_name" name="middle_name" placeholder="Middle Name">
                                        </div>

                                        <!-- Last Name -->
                                        <div class="form-group col-md-4">
                                            <label class="required" for="last_name">Last Name:</label>
                                            <input type="text"
                                                class="form-control @error('last_name') is-invalid @enderror"
                                                id="last_name" name="last_name" placeholder="Last Name">
                                        </div>

                                        <!-- Gender -->
                                        <div class="form-group col-md-4">
                                            <label for="gender">Gender:</label>
                                            <select class="form-control @error('gender') is-invalid @enderror"
                                                id="gender" name="gender">
                                                <option value="">Select Gender</option>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>

                                        <!-- Father Name -->
                                        <div class="form-group col-md-4">
                                            <label for="father_name">Father Name:</label>
                                            <input type="text" class="form-control" id="father_name"
                                                name="father_name" placeholder="Enter Father's Name">
                                        </div>

                                        <!-- Mother Name -->
                                        <div class="form-group col-md-4">
                                            <label for="mother_name">Mother Name:</label>
                                            <input type="text" class="form-control" id="mother_name"
                                                name="mother_name" placeholder="Enter Mother's Name">
                                        </div>

                                        <!-- Date of Birth -->
                                        <div class="form-group col-md-4">
                                            <label for="dob">Date of Birth:</label>
                                            <input type="date" class="form-control" id="dob" name="dob">
                                        </div>

                                        <!-- Place of Birth -->
                                        <div class="form-group col-md-4">
                                            <label for="place_of_birth">Place of Birth:</label>
                                            <input type="text" class="form-control" id="place_of_birth"
                                                name="place_of_birth" placeholder="Enter Place of Birth">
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

                                        <!-- Physically Handicapped -->
                                        <div class="form-group col-md-4">
                                            <label for="handicapped">Physically Handicapped:</label>
                                            <select class="form-control @error('handicapped') is-invalid @enderror"
                                                id="handicapped" name="handicapped">
                                                <option value="">Select Option</option>
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>

                                        <!-- Nationality -->
                                        <div class="form-group col-md-4">
                                            <label for="nationality">Nationality:</label>
                                            <input type="text"
                                                class="form-control @error('nationality') is-invalid @enderror"
                                                id="nationality" name="nationality" placeholder="Nationality">
                                        </div>
                                    </div>

                                    <!-- Button Group for Primary Details -->
                                    <div class="form-group text-center">
                                        <button type="submit" class="btn btn-dark mt-2 mx-4" id="saveNextBtn">Save &
                                            Next</button>
                                        <button type="button" class="btn btn-danger mt-2 mx-4"
                                            onclick="window.location='{{ url('/employee') }}';">Cancel</button>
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
                                        <li class="breadcrumb-item active text-white" aria-current="page"
                                            id="addressDetailsLink">
                                        <li class="breadcrumb-item active text-white" aria-current="page"
                                            id="addressDetailsLink">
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
                                        <input type="text"
                                            class="form-control @error('current_city') is-invalid @enderror"
                                            id="current_city" name="current_city" placeholder="City">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_state">State:</label>
                                        <input type="text"
                                            class="form-control @error('current_state') is-invalid @enderror"
                                            id="current_state" name="current_state" placeholder="State">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_zip_code">Zip Code:</label>
                                        <input type="text"
                                            class="form-control @error('current_zip_code') is-invalid @enderror"
                                            id="current_zip_code" name="current_zip_code" placeholder="Zip Code">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_country">Country:</label>
                                        <input type="text"
                                            class="form-control @error('current_country') is-invalid @enderror"
                                            id="current_country" name="current_country" placeholder="Country">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="current_address_line1">Address Line 1:</label>
                                        <textarea class="form-control @error('current_address_line1') is-invalid @enderror" id="current_address_line1"
                                            name="current_address_line1" placeholder="Enter Address Line 1"></textarea>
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
                                        <input type="text"
                                            class="form-control @error('permanent_city') is-invalid @enderror"
                                            id="permanent_city" name="permanent_city" placeholder="City">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_state">State:</label>
                                        <input type="text"
                                            class="form-control @error('cpermanent_state') is-invalid @enderror"
                                            id="permanent_state" name="permanent_state" placeholder="State">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_zip_code">Zip Code:</label>
                                        <input type="text"
                                            class="form-control @error('permanent_zip_code') is-invalid @enderror"
                                            id="permanent_zip_code" name="permanent_zip_code" placeholder="Zip Code">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_country">Country:</label>
                                        <input type="text"
                                            class="form-control @error('permanent_country') is-invalid @enderror"
                                            id="permanent_country" name="permanent_country" placeholder="Country">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="permanent_address_line1">Address Line 1:</label>
                                        <textarea class="form-control @error('permanent_address_line1') is-invalid @enderror" id="permanent_address_line1"
                                            name="permanent_address_line1" placeholder="Enter Permanent Address Line 1"></textarea>
                                    </div>

                                </div>

                                <!-- Button Group for Address Details -->
                                <div class="form-group text-center">
                                    <button type="button" class="btn btn-dark mt-2 mx-4"
                                        id="contactBackBtn">Back</button>
                                    <button type="button" class="btn btn-success mt-2 mx-4"
                                        id="addressSaveNextBtn">Save & Next</button>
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
                                            <a href="javascript:void(0)" class="text-white"
                                                id="primaryDetailsLinkContact">
                                                <h4 class="card-title text-white">Primary Details</h4>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active text-white" aria-current="page">
                                            <a href="javascript:void(0)" class="text-white"
                                                id="addressDetailsLinkContact">
                                                <h4 class="card-title text-white">Address Details</h4>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active text-white" aria-current="page">
                                            <a href="javascript:void(0)" class="text-white"
                                                id="contactDetailsLinkContact">
                                                <h4 class="card-title text-white">Contact Details</h4>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="card-body bg-primary">
                            <div class="contact-info">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="required" for="mobile_number">Mobile Number:</label>
                                        <input type="text" class="form-control" id="mobile_number"
                                            name="mobile_number" placeholder="Enter Mobile Number" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="alternate_mobile_number">Alternate Mobile Number:</label>
                                        <input type="text" class="form-control" id="alternate_mobile_number"
                                            name="alternate_mobile_number"
                                            placeholder="Enter Alternate Mobile Number">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="required" for="official_email">Official Email ID:</label>
                                        <input type="email" class="form-control" id="official_email"
                                            name="official_email" placeholder="Enter Official Email ID" required>
                                    </div>

                                    <!-- Button Group for Contact Details -->
                                    <div class="form-group text-center">
                                        <button type="button" class="btn btn-dark mt-2 mx-4"
                                            id="contactBackBtn">Back</button>
                                        <button type="button" class="btn btn-success mt-2 mx-4"
                                            id="contactSaveNextBtn">Save & Next</button>
                                        <button type="button" class="btn btn-danger mt-2 mx-4">Cancel</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <div class="card bg-secondary mt-4" id="identityinformationCard" style="display:none;">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <!-- Breadcrumb Navigation -->
                                <div class="navbar-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a href="javascript:void(0)" class="text-white"
                                                    id="primaryDetailsLinkContact">
                                                    <h4 class="card-title text-white">Primary Details</h4>
                                                </a>
                                            </li>
                                            <li class="breadcrumb-item active text-white" aria-current="page">
                                                <a href="javascript:void(0)" class="text-white"
                                                    id="addressDetailsLinkContact">
                                                    <h4 class="card-title text-white">Address Details</h4>
                                                </a>
                                            </li>
                                            <li class="breadcrumb-item active text-white" aria-current="page">
                                                <a href="javascript:void(0)" class="text-white"
                                                    id="contactDetailsLinkContact">
                                                    <h4 class="card-title text-white">Contact Details</h4>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <div class="card-body bg-primary">
                                <div class="contact-info">
                                    <form action="{{ url('/branch-entity/identity-information') }}" method="post"
                                        id="identityDetailsForm">
                                        <!-- CSRF Token -->
                                        @csrf

                                        <div class="row">
                                            <!-- Phone Number -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="phone_number">AADHAAR Number:</label>
                                                <input type="text" class="form-control" id="aadhar_number"
                                                    name="aadhar_number" placeholder="Aadhar Number" required>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="emergency_contact_name">PAN NUMBER:</label>
                                                <input type="text" class="form-control" id="pan_number"
                                                    name="pan_number" placeholder="Pan Number">
                                            </div>



                                            <!-- Button Group for Contact Details -->
                                            <div class="form-group text-center">
                                                <button type="button" class="btn btn-dark mt-2 mx-4"
                                                    id="contactBackBtn">Back</button>
                                                <button type="submit" class="btn btn-success mt-2 mx-4"
                                                    id="identitySaveBtn">Save Contact</button>
                                                <button type="button"
                                                    class="btn btn-danger mt-2 mx-4">Cancel</button>
                                            </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <div class="card bg-secondary mt-4" id="jobDetailsCard" style="display:none;">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <!-- Breadcrumb Navigation -->
                                <div class="navbar-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a href="javascript:void(0)" class="text-white"
                                                    id="primaryDetailsLinkContact">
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
                                    <form action="{{ url('/branch-entity/contact') }}" method="post"
                                        id="contactDetailsForm">
                                        <!-- CSRF Token -->
                                        @csrf

                                        <div class="row">
                                            <!-- Phone Number -->
                                            <div class="form-group col-md-4">
                                                <label class="required" for="entity_name">Entity/Company Name:</label>
                                                <input type="text" class="form-control" id="entity_anme"
                                                    name="entity_name" placeholder="Entity Name" required>
                                            </div>

                                            <!-- Email -->
                                            <div class="form-group col-md-4">
                                                <label class="business_unit" for="email">Bussiness Unit:</label>
                                                <input type="email" class="form-control" id="business_unit"
                                                    name="business_unit" placeholder="Bussiness Unit" required>
                                            </div>

                                            <!-- Emergency Contact Name -->
                                            <div class="form-group col-md-4">
                                                <label for="department">Department:</label>
                                                <input type="text" class="form-control" id="department"
                                                    name="department" placeholder="Department">
                                            </div>

                                            <!-- Emergency Contact Phone -->
                                            <div class="form-group col-md-4">
                                                <label for="sub_department">Sub Department:</label>
                                                <input type="text" class="form-control" id="sub_department"
                                                    name="sub_department" placeholder="Sub Department">
                                            </div>

                                            <!-- Relationship -->
                                            <div class="form-group col-md-4">
                                                <label for="function">Function:</label>
                                                <input type="text" class="form-control" id="function"
                                                    name="function" placeholder="Function">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="sub_function"> Sub Function:</label>
                                                <input type="text" class="form-control" id="sub_function"
                                                    name="relationship" placeholder="Relationship">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="zone">Zone:</label>
                                                <input type="text" class="form-control" id="zone"
                                                    name="zone" placeholder="Zone">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="grade">Grade:</label>
                                                <input type="text" class="form-control" id="grade"
                                                    name="grade" placeholder="Grade">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="band">Band:</label>
                                                <input type="text" class="form-control" id="band"
                                                    name="band" placeholder="Band">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="designation">Designation:</label>
                                                <input type="text" class="form-control" id="designation"
                                                    name="designation" placeholder="designation">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="reporting_mngr">Reporting Manager:</label>
                                                <input type="text" class="form-control" id="reporting_mngr"
                                                    name="reporting_mngr" placeholder="Reporting Manager">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="work_location">Work Location:</label>
                                                <input type="text" class="form-control" id="work_location"
                                                    name="work_location" placeholder="Work Location">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="statutory_city">Statutory City:</label>
                                                <input type="text" class="form-control" id="statutory_city"
                                                    name="statutory_city" placeholder="Statutory City">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="statutory_location_code">Statutory Location Code:</label>
                                                <input type="text" class="form-control"
                                                    id="statutory_location_code" name="statutory_location_code"
                                                    placeholder="Statutory Location Code">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="statutory_location_name">Statutory Location Name:</label>
                                                <input type="text" class="form-control"
                                                    id="statutory_location_name" name="statutory_location_name"
                                                    placeholder="Statutory Location Name">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="Employee_status">Employee Status:</label>
                                                <input type="text" class="form-control" id="relationship"
                                                    name="Employee_status" placeholder="Employee Status">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="Employee_Type">Employee Type:</label>
                                                <input type="text" class="form-control" id="Employee_Type"
                                                    name="Employee_Type" placeholder="Employee Type">
                                            </div>

                                        </div>

                                        <!-- Button Group for Contact Details -->
                                        <div class="form-group text-center">
                                            <button type="button" class="btn btn-dark mt-2 mx-4"
                                                id="contactBackBtn">Back</button>
                                            <button type="submit" class="btn btn-success mt-2 mx-4">Save</button>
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

        <<
        << << << < Temporary merge branch 1
        // When "Save & Next" is clicked on Address Details, hide Address Details and show Contact Details
        $('#addressSaveNextBtn').click(function() {
            $('#addressDetailsCard').hide(); // Hide Address Details card
            $('#contactDetailsCard').show(); // Show Contact Details card
        });
        $('#contactSaveNextBtn').click(function() {
            $('#identityinformationCard').show();
            $('#contactDetailsCard').hide();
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
                $('#permanent_city, #permanent_state, #permanent_zip_code, #permanent_country, #permanent_address_line1')
                    .val('');
            }
        });
    });


    // Clicking on Primary Details in the Contact breadcrumb returns to the Primary Details form
    $('#primaryDetailsLinkContact').click(function() {
        $('#addressDetailsCard').hide(); // Hide Address Details card
        $('#contactDetailsCard').hide(); // Hide Contact Details card
        $('#primaryDetailsCard').show(); // Show Primary Details card
    });

    $('#addressDetailsLinkContact').click(function() {
        $('#addressDetailsCard').show(); // Hide Address Details card
        $('#contactDetailsCard').hide(); // Hide Contact Details card
        $('#primaryDetailsCard').hide(); // Show Primary Details card
    });

    $('#addressDetailsLinkContact').click(function() {
    $('#addressDetailsCard').show(); // Hide Address Details card
    $('#contactDetailsCard').hide(); // Hide Contact Details card
    $('#primaryDetailsCard').hide(); // Show Primary Details card
    $('#identityinformation').hide();
    });
    });
</script>

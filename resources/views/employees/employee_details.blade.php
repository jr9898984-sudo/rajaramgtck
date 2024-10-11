<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">Employee Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <div class="row">
                                    <div class="col-sm-12 col-lg-12"> <!-- Adjusted column size -->
                                        <ul class="nav nav-tabs w-100" id="myTab-three" role="tablist">
                                            <li class="nav-item flex-fill">
                                                <a class="nav-link active" id="home-tab-three" data-toggle="tab" href="#home-three" role="tab" aria-controls="home" aria-selected="true">Home</a>
                                            </li>
                                            <li class="nav-item flex-fill">
                                                <a class="nav-link" id="profile-tab-three" data-toggle="tab" href="#profile-three" role="tab" aria-controls="profile" aria-selected="false">Profile</a>
                                            </li>
                                            <li class="nav-item flex-fill">
                                                <a class="nav-link" id="contact-tab-three" data-toggle="tab" href="#contact-three" role="tab" aria-controls="contact" aria-selected="false">Contact</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent-4">
                                    <div class="tab-pane fade active show" id="home-three" role="tabpanel" aria-labelledby="home-tab-three">
                                    <p>1</p>
                                    </div>
                                    <div class="tab-pane fade" id="profile-three" role="tabpanel" aria-labelledby="profile-tab-three">
                                        <div class="col-md-16 col-sm-12"> <!-- Personal Details Card -->
                                            <div class="card">
                                                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title">Personal Details</h4>
                                                    <a href="#" class="card-link">Edit</a>
                                                </div>

                                                <div class="card-body">
                                            
                                            <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <blockquote class="blockquote">
                                                        <h5>Title</h5>
                                                    </blockquote>
                                                    <p class="text-muted">{{ isset($personal_data->title) ? $personal_data->title : 'Not set' }}</p>
                                                    </div>
                                                <div class="col-sm-6">
                                                    <blockquote class="blockquote">
                                                        <h5>First Name*</h5>
                                                    </blockquote>
                                                    <p class="text-muted">{{ isset($personal_data->first_name) ? $personal_data->first_name : 'Not set' }}</p>
                                                    </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <blockquote class="blockquote">
                                                        <h5>Middle Name</h5>
                                                    </blockquote>
                                                    <p class="text-muted">{{ isset($personal_data->middle_name) ? $personal_data->middle_name : 'Not set' }}</p>
                                                    </div>
                                                <div class="col-sm-6">
                                                    <blockquote class="blockquote">
                                                        <h5>Last Name*</h5>
                                                    </blockquote>
                                                    <p class="text-muted">{{ isset($personal_data->last_name) ? $personal_data->last_name : 'Not set' }}</p>
                                                    </div>
                                            </div>

                                            <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Gender*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ isset($personal_data->gender) ? $personal_data->gender : 'Not set' }}</p>
                                                            </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Father's Name*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ isset($personal_data->father_name) ? $personal_data->father_name : 'Not set' }}</p>
                                                            </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Mother's Name*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ isset($personal_data->mother_name) ? $personal_data->mother_name : 'Not set' }}</p>
                                                            </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Date of Birth*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ isset($personal_data->date_of_birth) ? $personal_data->date_of_birth : 'Not set' }}</p>
                                                            </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Place of Birth</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ isset($personal_data->place_of_birth) ? $personal_data->place_of_birth : 'Not set' }}</p>
                                                            </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Nationality*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ isset($personal_data->nationality) ? $personal_data->nationality : 'Not set' }}</p>
                                                            </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Blood Group*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ isset($personal_data->blood_group) ? $personal_data->blood_group : 'Not set' }}</p>
                                                            </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Marital Status*</h5>
                                                            </blockquote>
                                                            <p class="text-muted">{{ isset($personal_data->marital_status) ? $personal_data->marital_status : 'Not set' }}</p>
                                                            </div>
                                                    </div>
                                                

                                            </div>

                                        </div>

                                     
                                </div>
                                
                                <div class="row"> <!-- Parent Row for side by side cards -->
                                    <div class="col-md-6 col-sm-12"> <!-- Contact Details Card -->
                                        <div class="card">
                                            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                <h4 class="card-title">Contact Details</h4>
                                                <a href="#" class="card-link">Edit</a>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Mobile Number</h5>
                                                        </blockquote>
                                                        <p>{{ '123-456-7890' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Alternate Mobile Number</h5>
                                                        </blockquote>
                                                        <p>{{ '987-654-3210' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Official Email ID</h5>
                                                        </blockquote>
                                                        <p>{{ 'john.smith@company.com' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Personal Email ID</h5>
                                                        </blockquote>
                                                        <p>{{ 'johnsmith123@gmail.com' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Address</h5>
                                                        </blockquote>
                                                        <p>{{ '123 Main St, Apt 4B' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>City</h5>
                                                        </blockquote>
                                                        <p>{{ 'New York' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>State</h5>
                                                        </blockquote>
                                                        <p>{{ 'NY' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Postal Code</h5>
                                                        </blockquote>
                                                        <p>{{ '10001' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12"> <!-- Address Details Card -->
                                        <div class="card">
                                            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                <h4 class="card-title">Address Details</h4>
                                                <a href="#" class="card-link">Edit</a>
                                            </div>
                                            <div class="card-body">
                                                <!-- Present Address -->
                                                <h5>Present Address</h5>
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>Street Address</h6>
                                                        </blockquote>
                                                        <p>{{ '123 Main St, Apt 4B' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>City</h6>
                                                        </blockquote>
                                                        <p>{{ 'New York' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>State</h6>
                                                        </blockquote>
                                                        <p>{{ 'NY' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>Postal Code</h6>
                                                        </blockquote>
                                                        <p>{{ '10001' }}</p>
                                                    </div>
                                                </div>
                                                <!-- Permanent Address -->
                                                <h5 class="mt-4">Permanent Address</h5>
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>Street Address</h6>
                                                        </blockquote>
                                                        <p>{{ '456 Elm St' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>City</h6>
                                                        </blockquote>
                                                        <p>{{ 'Los Angeles' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>State</h6>
                                                        </blockquote>
                                                        <p>{{ 'CA' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h6>Postal Code</h6>
                                                        </blockquote>
                                                        <p>{{ '90001' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row"> <!-- Start of row for layout -->
                                        <div class="col-md-6 col-sm-12"> <!-- Payment Information Card -->
                                            <div class="card">
                                                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title">Payment Information</h4>
                                                    <a href="#" class="card-link">Edit</a>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Bank Name</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->bank_name : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'ABC Bank' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Account Holder Name </h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->account_holder_name : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'John Doe' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Bank Account Number </h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->account_number : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ '123456789012' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>IFSC Code </h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->ifsc_code : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'ABC1234567' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Payment Mode</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->payment_mode : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'Bank Transfer' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- End of Payment Information Card -->

                                        <div class="col-md-6 col-sm-12"> <!-- Identity Information Card -->
                                            <div class="card">
                                                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title">Identity Information</h4>
                                                    <a href="#" class="card-link">Edit</a>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Aadhaar Number</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->aadhaar_number : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ '1234-5678-9012' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>PAN Number</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->pan_number : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'ABCDE1234F' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Passport Number</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->passport_number : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'P1234567' }}</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <blockquote class="blockquote">
                                                                <h5>Driving License</h5>
                                                            </blockquote>
                                                            <!-- <p>{{ isset($employeeData) ? $employeeData->driving_license : 'N/A' }}</p> -->
                                                            <!-- Example Data -->
                                                            <p>{{ 'DL-123456789012' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- End of Identity Information Card -->
                                        </div> <!-- End of Identity Information Card -->

                                </div><!---main---->
                                    <div class="tab-pane fade" id="contact-three" role="tabpanel" aria-labelledby="contact-tab-three">
                                    <div class="col-md-6 col-sm-12"> <!-- Job Details Card -->
                                        <div class="card">
                                            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                <h4 class="card-title">Job Details</h4>
                                                <a href="#" class="card-link">Edit</a>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Entity / Company Name</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->company_entity_name : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Business Unit</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->business_unit : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Department</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->department : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Sub Department</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->sub_department : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Function</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->function : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Sub Function</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->sub_function : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Zone</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->zone : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Grade</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->grade : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Band</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->brand : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Designation</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->designation : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Reporting Manager Name</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->reporting_manager_name : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Work Location</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->work_location : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Statutory State</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->statutory_state : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Statutory City</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->statutory_city : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Statutory Location Code</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->statutorylocation_code : 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Employee Status</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->employee_status : 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Employment Type</h5>
                                                        </blockquote>
                                                        <p>{{ isset($companyData) ? $companyData->employment_type : 'N/A' }}</p>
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
                </div>
            </div>
        </div>
    </div>
</div>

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
                                                <a class="nav-link active" id="profile-tab-three" data-toggle="tab" href="#profile-three" role="tab" aria-controls="profile" aria-selected="true">Profile</a>
                                            </li>
                                            <li class="nav-item flex-fill">
                                                <a class="nav-link" id="contact-tab-three" data-toggle="tab" href="#contact-three" role="tab" aria-controls="contact" aria-selected="false">Contact</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent-4">
                                                <!-- Profile Tab Content -->
<!-- 
                                    <div class="tab-pane fade active show" id="home-three" role="tabpanel" aria-labelledby="home-tab-three">
                                    <p>1</p>
                                    </div> -->
                                    <div class="tab-pane fade active show" id="profile-three" role="tabpanel" aria-labelledby="profile-tab-three">
                                        <div class="col-md-16 col-sm-12"> <!-- Personal Details Card -->
                                            <div class="card">
                                                <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title">Personal Details</h4>
                                                    <a href="#" class="card-link" data-toggle="modal" data-target="#editPersonalDetailsModal">Edit</a>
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
                                            @if(isset($contact_data) && ($contact_data->mobile_number || $contact_data->alternate_mobile_number || 
                                                $contact_data->official_email || $contact_data->personal_email || 
                                                $contact_data->address || $contact_data->city || 
                                                $contact_data->state || $contact_data->postal_code))
                                                <a href="#" class="card-link" 
                                                data-toggle="modal" 
                                                data-target="#editContactModal" 
                                                onclick="setContactData({{ json_encode($contact_data) }})">
                                                Edit  
                                                </a>
                                            @else
                                            <form action="{{ route('contact-info') }}" method="POST">
                                            @csrf <!-- Include CSRF token for security -->

                                            <input type="hidden" name="con_id" value="{{ $contact_data->con_id }}">
                                            <button type="submit" class="btn btn-primary">Add</button>
                                            @endif
                                             </form>
                                        </div>
                                        <div class="card-body">
                                            @if(isset($contact_data->mobile_number) || isset($contact_data->alternate_mobile_number) || 
                                                isset($contact_data->official_email) || isset($contact_data->personal_email) || 
                                                isset($contact_data->address) || isset($contact_data->city) || 
                                                isset($contact_data->state) || isset($contact_data->postal_code))
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Mobile Number</h5>
                                                            <p>{{ $contact_data->mobile_number ?? 'N/A' }}</p>
                                                        </blockquote>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Alternate Mobile Number</h5>
                                                            <p>{{ $contact_data->alternate_mobile_number ?? 'N/A' }}</p>
                                                        </blockquote>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Official Email ID</h5>
                                                            <p>{{ $contact_data->official_email ?? 'N/A' }}</p>
                                                        </blockquote>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Personal Email ID</h5>
                                                            <p>{{ $contact_data->personal_email ?? 'N/A' }}</p>
                                                        </blockquote>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Address</h5>
                                                            <p>{{ $contact_data->address ?? 'N/A' }}</p>
                                                        </blockquote>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>City</h5>
                                                            <p>{{ $contact_data->city ?? 'N/A' }}</p>
                                                        </blockquote>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>State</h5>
                                                            <p>{{ $contact_data->state ?? 'N/A' }}</p>
                                                        </blockquote>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <blockquote class="blockquote">
                                                            <h5>Postal Code</h5>
                                                            <p>{{ $contact_data->postal_code ?? 'N/A' }}</p>
                                                        </blockquote>
                                                    </div>
                                                </div>
                                            @else
                                                <p>No contact details available.</p>
                                            @endif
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

<!-- Edit Modal -->
<div class="modal fade" id="editPersonalDetailsModal" tabindex="-1" aria-labelledby="editPersonalDetailsLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPersonalDetailsLabel">Edit Personal Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="height: 650px; overflow: hidden;"> <!-- Increased height here -->
                <form id="editPersonalDetailsForm" method="POST" action="{{ isset($personal_data) ? route('personal-detail', $personal_data->emp_per_id) : '#' }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Title -->
                        <div class="form-group col-md-6">
                                <label for="title">Title</label>
                                <select class="form-control" id="title" name="title" style="width: 100%; max-width: 400px;">
                                    <option value="" disabled {{ !isset($personal_data->title) ? 'selected' : '' }}>Select Title</option>
                                    <option value="Mr." {{ isset($personal_data->title) && $personal_data->title == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                                    <option value="Ms." {{ isset($personal_data->title) && $personal_data->title == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                                    <option value="Mrs." {{ isset($personal_data->title) && $personal_data->title == 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
                                    <option value="Dr." {{ isset($personal_data->title) && $personal_data->title == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                                    <option value="Prof." {{ isset($personal_data->title) && $personal_data->title == 'Prof.' ? 'selected' : '' }}>Prof.</option>
                                    <!-- Add more titles as needed -->
                                </select>
                            </div>


                        <!-- First Name -->
                        <div class="form-group col-md-6">
                            <label for="first_name">First Name*</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ isset($personal_data->first_name) ? $personal_data->first_name : '' }}" required style="width: 100%; max-width: 400px;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Middle Name -->
                        <div class="form-group col-md-6">
                            <label for="middle_name">Middle Name</label>
                            <input type="text" class="form-control" id="middle_name" name="middle_name" value="{{ isset($personal_data->middle_name) ? $personal_data->middle_name : '' }}" style="width: 100%; max-width: 400px;">
                        </div>

                        <!-- Last Name -->
                        <div class="form-group col-md-6">
                            <label for="last_name">Last Name*</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ isset($personal_data->last_name) ? $personal_data->last_name : '' }}" required style="width: 100%; max-width: 400px;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Gender -->
                        <div class="form-group col-md-6">
                            <label for="gender">Gender*</label>
                            <select class="form-control" id="gender" name="gender" style="width: 100%; max-width: 400px;">
                                <option value="male" {{ isset($personal_data->gender) && $personal_data->gender == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ isset($personal_data->gender) && $personal_data->gender == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ isset($personal_data->gender) && $personal_data->gender == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <!-- Father's Name -->
                        <div class="form-group col-md-6">
                            <label for="father_name">Father's Name*</label>
                            <input type="text" class="form-control" id="father_name" name="father_name" value="{{ isset($personal_data->father_name) ? $personal_data->father_name : '' }}" required style="width: 100%; max-width: 400px;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Mother's Name -->
                        <div class="form-group col-md-6">
                            <label for="mother_name">Mother's Name*</label>
                            <input type="text" class="form-control" id="mother_name" name="mother_name" value="{{ isset($personal_data->mother_name) ? $personal_data->mother_name : '' }}" required style="width: 100%; max-width: 400px;">
                        </div>

                        <!-- Date of Birth -->
                        <div class="form-group col-md-6">
                            <label for="date_of_birth">Date of Birth*</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ isset($personal_data->date_of_birth) ? $personal_data->date_of_birth : '' }}" required style="width: 100%; max-width: 400px;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Place of Birth -->
                        <div class="form-group col-md-6">
                            <label for="place_of_birth">Place of Birth</label>
                            <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" value="{{ isset($personal_data->place_of_birth) ? $personal_data->place_of_birth : '' }}" style="width: 100%; max-width: 400px;">
                        </div>

                        <!-- Nationality -->
                        <div class="form-group col-md-6">
                            <label for="nationality">Nationality*</label>
                            <input type="text" class="form-control" id="nationality" name="nationality" value="{{ isset($personal_data->nationality) ? $personal_data->nationality : '' }}" required style="width: 100%; max-width: 400px;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Blood Group -->
                        <div class="form-group col-md-6">
                            <label for="blood_group">Blood Group</label>
                            <input type="text" class="form-control" id="blood_group" name="blood_group" value="{{ isset($personal_data->blood_group) ? $personal_data->blood_group : '' }}" style="width: 100%; max-width: 400px;">
                        </div>

                        <!-- Marital Status -->
                        <div class="form-group col-md-6">
                            <label for="marital_status">Marital Status*</label>
                            <select class="form-control" id="marital_status" name="marital_status" style="width: 100%; max-width: 400px;">
                                <option value="single" {{ isset($personal_data->marital_status) && $personal_data->marital_status == 'single' ? 'selected' : '' }}>Single</option>
                                <option value="married" {{ isset($personal_data->marital_status) && $personal_data->marital_status == 'married' ? 'selected' : '' }}>Married</option>
                                <option value="divorced" {{ isset($personal_data->marital_status) && $personal_data->marital_status == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                <option value="widowed" {{ isset($personal_data->marital_status) && $personal_data->marital_status == 'widowed' ? 'selected' : '' }}>Widowed</option>
                            </select>
                        </div>
                    </div>

                    <!-- Buttons Container -->
                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="editContactModal" tabindex="-1" role="dialog" aria-labelledby="editContactModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editContactModalLabel">Edit Contact Information</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Form for editing contact information -->
        <form id="contactForm" method="POST" >
          @csrf
          @method('PUT')
          <div class="form-group">
            <label for="mobile_number">Mobile Number</label>
            <input type="text" class="form-control" id="mobile_number" name="mobile_number" required>
          </div>
          <!-- Add other fields as necessary -->
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function setContactData(contact) {
    // Set form fields with contact data
    document.getElementById('mobile_number').value = contact.mobile_number || '';
    document.getElementById('email').value = contact.email || ''; // Adjust as necessary
    // Update the form action URL with the actual contact ID
    document.getElementById('contactForm').action = "{{ url('contact') }}/" + contact.id;
}
</script>
